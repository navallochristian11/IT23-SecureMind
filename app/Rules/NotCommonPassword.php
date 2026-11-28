<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

/**
 * Password protection: rejects passwords that attackers try first.
 *  1. Common / leaked passwords ("Password123", "qwerty123", "iloveyou2026").
 *  2. Keyboard and number sequences ("12345678", "qwertyui", "aaaaaaaa").
 *  3. Passwords that contain the user's own name or email username ("JuanDC2004" for Juan Dela Cruz).
 * Works offline (no internet lookup), so it is safe for the Laragon demo.
 */
class NotCommonPassword implements DataAwareRule, ValidationRule
{
    /** Base words of the most common passwords (checked after removing digits and symbols). */
    private const COMMON_WORDS = [
        'password', 'passw', 'pass', 'qwerty', 'qwertyuiop', 'asdf', 'asdfgh', 'asdfghjkl', 'zxcvbn', 'letmein', 'welcome',
        'admin', 'administrator', 'iloveyou', 'loveyou', 'monkey', 'dragon', 'sunshine', 'princess', 'football', 'baseball',
        'basketball', 'master', 'shadow', 'superman', 'batman', 'trustno', 'login', 'abc', 'abcd', 'abcdef', 'secret',
        'changeme', 'default', 'student', 'teacher', 'school', 'university', 'securemind', 'summer', 'winter', 'spring',
        'autumn', 'january', 'december', 'qazwsx', 'starwars', 'pokemon', 'charlie', 'michael', 'jesus', 'angel', 'mahal',
        'mahalkita', 'iloveu', 'babe', 'baby', 'pinoy', 'pilipinas', 'philippines', 'manila', 'davao', 'cebu', 'user', 'guest',
        'test', 'hello', 'freedom', 'whatever', 'computer', 'internet', 'google', 'facebook',
    ];

    private const SEQUENCES = ['0123456789', '9876543210', 'abcdefghijklmnopqrstuvwxyz', 'qwertyuiop', 'asdfghjkl', 'zxcvbnm', '1qaz2wsx3edc'];

    private array $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $lower = Str::lower($value);
        $letters = preg_replace('/[^a-z]/', '', $lower);

        if (in_array($letters, self::COMMON_WORDS, true) || $letters === '') {
            $fail('This password is too common. Attackers try passwords like this first. Try a long passphrase instead.');

            return;
        }

        // "12345678a", "a1111111b": almost all digits in an obvious run.
        $digits = preg_replace('/\D/', '', $lower);
        $digitRun = strlen($digits) >= 4 && (str_contains('01234567890', $digits) || str_contains('09876543210', $digits) || preg_match('/^(\d)\1+$/', $digits));
        if (strlen($letters) <= 2 && $digitRun) {
            $fail('This password is mostly a number pattern that is easy to guess. Try a long passphrase instead.');

            return;
        }

        if (preg_match('/(.)\1{3,}/', $lower) || $this->isSequence($lower)) {
            $fail('This password uses a keyboard or number pattern that is easy to guess.');

            return;
        }

        foreach ($this->personalWords() as $word) {
            if (str_contains($letters, $word)) {
                $fail('Do not use your own name or email in your password. It is one of the first things attackers guess.');

                return;
            }
        }
    }

    /** True when the whole password (ignoring a trailing "!") is a run of an obvious sequence. */
    private function isSequence(string $lower): bool
    {
        $core = rtrim($lower, '!@#$%^&*.?');
        if (strlen($core) < 6) {
            return false;
        }

        foreach (self::SEQUENCES as $sequence) {
            if (str_contains($sequence, $core) || str_contains(strrev($sequence), $core)) {
                return true;
            }
        }

        return false;
    }

    /** Name parts and email-username parts of 4+ letters (from the form, or the logged-in user). */
    private function personalWords(): array
    {
        $user = auth()->user();
        $name = (string) ($this->data['name'] ?? $user?->name ?? '');
        $email = (string) ($this->data['email'] ?? $user?->email ?? '');

        $parts = preg_split('/[^a-z]+/', Str::lower($name.' '.Str::before($email, '@')), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique(array_filter($parts, fn ($p) => strlen($p) >= 4)));
    }
}
