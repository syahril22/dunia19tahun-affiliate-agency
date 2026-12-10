<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Helper upload gambar.
 *
 * File disimpan langsung ke folder public/uploads/{folder} sehingga
 * tidak memerlukan perintah "php artisan storage:link" (lebih aman
 * untuk Windows/XAMPP maupun hosting seperti Wasmer).
 */
class ImageUpload
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $directory = public_path('uploads/' . $folder);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $name = now()->format('YmdHis') . '_' . Str::random(8) . '.'
            . strtolower($file->getClientOriginalExtension() ?: $file->extension());

        $file->move($directory, $name);

        return 'uploads/' . $folder . '/' . $name;
    }

    /**
     * Hanya menghapus file hasil upload (folder uploads/),
     * gambar bawaan di folder images/ tidak akan ikut terhapus.
     */
    public static function delete(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    public static function url(?string $path, string $fallback = 'images/placeholder.jpg'): string
    {
        if (! $path) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['uploads/', 'images/'])) {
            return asset($path);
        }

        // Data lama (UTS) hanya menyimpan nama file di folder public/images
        return asset('images/' . $path);
    }
}
