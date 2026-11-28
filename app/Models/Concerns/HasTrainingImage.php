<?php

namespace App\Models\Concerns;

/**
 * Questions and scenarios can show an image (a mock screenshot).
 *  - Bundled images live in public/images/training/... (image_path starts with "images/").
 *  - Images uploaded by trainers are stored privately in storage/app/private/training-images
 *    and served only to logged-in users through the media.training route.
 */
trait HasTrainingImage
{
    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return route('media.training', basename($this->image_path));
    }

    public function isUploadedImage(): bool
    {
        return $this->image_path && ! str_starts_with($this->image_path, 'images/');
    }
}
