<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public certificate verification (no login needed): anyone, e.g. an employer, can check that a
 * SecureMind certificate is genuine by scanning its QR code or typing its code.
 * Codes are random (32^12 combinations) and the route is rate limited, so codes cannot be guessed.
 * Only the holder's name, department, certificate title and date are shown (no email or scores history).
 */
class CertificateVerificationController extends Controller
{
    public function form(Request $request): View|RedirectResponse
    {
        if ($request->filled('code')) {
            $code = Certificate::normalizeCode((string) $request->input('code'));

            return redirect()->route('certificates.verify', $code !== '' ? $code : 'invalid');
        }

        return view('certificates.verify', ['certificate' => null, 'code' => null]);
    }

    public function show(string $code): View
    {
        $normalized = Certificate::normalizeCode($code);

        $certificate = $normalized !== ''
            ? Certificate::with(['user.department', 'topic'])->where('code', $normalized)->first()
            : null;

        return view('certificates.verify', ['certificate' => $certificate, 'code' => $normalized ?: $code]);
    }
}
