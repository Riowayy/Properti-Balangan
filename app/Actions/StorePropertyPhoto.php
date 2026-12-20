<?php

namespace App\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class StorePropertyPhoto
{
    public function __invoke(UploadedFile $file): string
    {
        $source = $file->getRealPath();
        $dimensions = @getimagesize($source);
        if (! $dimensions || $dimensions[0] * $dimensions[1] > 24_000_000) {
            throw ValidationException::withMessages(['photos' => 'Foto tidak dapat dibaca atau melebihi 24 megapiksel.']);
        }

        $image = @imagecreatefromstring(file_get_contents($source));
        if (! $image) {
            throw ValidationException::withMessages(['photos' => 'Foto rusak. Pilih berkas gambar yang dapat dibuka.']);
        }

        if ($dimensions[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($source, 'IFD0')['Orientation'] ?? 1;
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, IMG_FLIP_HORIZONTAL);
            }
            $angle = match ($orientation) {
                3, 4 => 180,
                5, 8 => 90,
                6, 7 => -90,
                default => 0,
            };
            if ($angle !== 0) {
                $image = imagerotate($image, $angle, 0);
            }
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, 1600 / max($width, $height));
        $output = imagecreatetruecolor(max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));
        imagealphablending($output, false);
        imagesavealpha($output, true);
        imagecopyresampled($output, $image, 0, 0, 0, 0, imagesx($output), imagesy($output), $width, $height);

        $stream = tmpfile();
        if (! $stream) {
            throw new RuntimeException('Tidak dapat menyiapkan foto properti.');
        }

        try {
            imagewebp($output, $stream, 82);
            $size = ftell($stream);
            rewind($stream);
            $path = 'properties/'.Str::uuid().'.webp';
            if (! $size || ! Storage::disk('local')->put($path, $stream)) {
                Storage::disk('local')->delete($path);
                throw new RuntimeException('Tidak dapat menyimpan foto properti.');
            }

            return $path;
        } finally {
            fclose($stream);
        }
    }
}
