<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Certificate;
use App\Models\ExamAttempt;
use App\Models\Topic;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Issues certificates and renders them as PDF.
 *  - Topic certificate: issued automatically the moment a learner finishes every lesson of a topic AND passes its quiz.
 *  - Program certificate: issued when the learner passes the final assessment exam.
 * Each certificate gets a random verification code + QR code that anyone can check on /verify.
 */
class CertificateService
{
    /** Issue the topic certificate if it is earned and not issued yet. Returns the certificate or null. */
    public function issueTopicIfEarned(User $user, Topic $topic): ?Certificate
    {
        $existing = $user->certificates()->where('type', 'topic')->where('topic_id', $topic->id)->first();
        if ($existing) {
            return $existing;
        }

        if (! $topic->quiz || ! $user->hasCompletedTopic($topic)) {
            return null;
        }

        $certificate = $user->certificates()->create([
            'type' => 'topic',
            'topic_id' => $topic->id,
            'code' => Certificate::generateCode(),
            'score' => (int) $user->quizAttempts()->where('quiz_id', $topic->quiz->id)->max('score'),
            'issued_at' => now(),
        ]);

        ActivityLog::record('learning', 'certificate.issued', "Earned the {$topic->name} certificate ({$certificate->code})", $user);

        return $certificate;
    }

    /** Issue (or keep the best score on) the program certificate after a passed final exam. */
    public function issueProgram(User $user, ExamAttempt $attempt): Certificate
    {
        $existing = $user->certificates()->where('type', 'program')->first();

        if ($existing) {
            if ($attempt->score > $existing->score) {
                $existing->update(['score' => $attempt->score, 'exam_attempt_id' => $attempt->id]);
            }

            return $existing;
        }

        $certificate = $user->certificates()->create([
            'type' => 'program',
            'exam_attempt_id' => $attempt->id,
            'code' => Certificate::generateCode(),
            'score' => $attempt->score,
            'issued_at' => now(),
        ]);

        ActivityLog::record('learning', 'certificate.issued', "Earned the Security Awareness Program certificate ({$certificate->code})", $user);

        return $certificate;
    }

    /** Stream the certificate PDF (A4 landscape). */
    public function stream(Certificate $certificate): Response
    {
        $certificate->loadMissing(['user.department', 'topic']);

        // A topic certificate always shows the learner's best quiz score so far.
        if (! $certificate->isProgram() && $certificate->topic?->quiz) {
            $best = (int) $certificate->user->quizAttempts()->where('quiz_id', $certificate->topic->quiz->id)->max('score');
            if ($best > $certificate->score) {
                $certificate->update(['score' => $best]);
            }
        }

        $pdf = Pdf::loadView('certificates.certificate', [
            'certificate' => $certificate,
            'user' => $certificate->user,
            'topics' => $certificate->isProgram() ? Topic::has('quiz')->orderBy('id')->pluck('name') : collect(),
            'qr' => $this->qrDataUri($certificate->verifyUrl()),
        ])->setPaper('a4', 'landscape')
            ->setOption('isFontSubsettingEnabled', true); // embed only the letters used (keeps the PDF small)

        $name = $certificate->isProgram() ? 'Security-Awareness-Program' : Str::slug($certificate->title());

        return $pdf->stream("SecureMind-Certificate-{$name}.pdf");
    }

    /** PNG QR code as a data: URI (dompdf can embed it without any network access). */
    public function qrDataUri(string $url): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'scale' => 6,
            'quietzoneSize' => 1,
            'outputBase64' => true,
        ]);

        return (new QRCode($options))->render($url);
    }
}
