<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class PremiumQrisImage
{
    public function path(): ?string
    {
        $path = config('premium.qris_image_path');

        if (! is_string($path) || ! preg_match('~\Apremium/qris/[a-z0-9_-]+\.(?:jpg|jpeg|png|webp)\z~i', $path)) {
            return null;
        }

        $disk = Storage::disk('local');

        return $disk->fileExists($path)
            && in_array($disk->mimeType($path), ['image/jpeg', 'image/png', 'image/webp'], true)
            ? $path
            : null;
    }
}
