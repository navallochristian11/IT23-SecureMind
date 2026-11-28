<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves images uploaded by trainers (stored outside public/, in storage/app/private/training-images).
 * Only logged-in users can load them, only random file names with an image extension are accepted
 * (no path traversal), and a strict CSP header stops the file from ever running as a page.
 * This also means no "php artisan storage:link" is needed on the server.
 */
class MediaController extends Controller
{
    public function training(string $filename): Response
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{16,64}\.(jpe?g|png|webp|gif)$/', $filename) === 1, 404);

        $path = 'training-images/'.$filename;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, max-age=86400',
            'Content-Security-Policy' => "default-src 'none'",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
