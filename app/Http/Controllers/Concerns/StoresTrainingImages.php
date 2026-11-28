<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Safe image uploads for questions and scenarios.
 *  - Only real JPG, PNG, WEBP or GIF images up to 2 MB (SVG is refused: it can contain scripts).
 *  - JPG/PNG/WEBP are re-encoded with GD, which removes hidden data (e.g. phone GPS/EXIF metadata
 *    or code appended to the file) before the image is stored.
 *  - Files get a random name and are stored outside the public folder (served by MediaController).
 */
trait StoresTrainingImages
{
    protected function imageRules(): array
    {
        return [
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /** Returns the image_path to save: a new upload, null (removed) or the current path. */
    protected function handleImageUpload(Request $request, ?string $currentPath): ?string
    {
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($currentPath);

            return $this->storeCleanImage($request->file('image'));
        }

        if ($request->boolean('remove_image')) {
            $this->deleteUploadedImage($currentPath);

            return null;
        }

        return $currentPath;
    }

    protected function deleteUploadedImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('local')->delete($path);
        }
    }

    private function storeCleanImage(UploadedFile $file): string
    {
        $path = $file->store('training-images', 'local');
        $absolute = Storage::disk('local')->path($path);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $image = in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) ? @imagecreatefromstring((string) file_get_contents($absolute)) : false;

        if ($image !== false) {
            match ($extension) {
                'png' => (function () use ($image, $absolute) {
                    imagesavealpha($image, true);
                    imagepng($image, $absolute, 6);
                })(),
                'webp' => imagewebp($image, $absolute, 90),
                default => imagejpeg($image, $absolute, 90),
            };
        }

        return $path;
    }
}
