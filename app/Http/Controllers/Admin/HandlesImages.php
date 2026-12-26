<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\UploadedFile;

trait HandlesImages
{
    protected function uploadImages(array $files, string $folder = 'uploads/products'): array
    {
        $paths = [];
        $dest = public_path($folder);
        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }
            $name = time() . '-' . \Illuminate\Support\Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($dest, $name);
            $paths[] = $folder . '/' . $name;
        }

        return $paths;
    }

    protected function deleteImageFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http')) {
            return;
        }
        $full = public_path(ltrim($path, '/'));
        if (is_file($full) && ! str_starts_with($path, 'images/catalog/')) {
            @unlink($full);
        }
    }
}
