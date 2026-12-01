<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class PhotoStorage
{
    private const MAX_FILE_SIZE = 5 * 1024 * 1024;

    private const MAX_IMAGE_PIXELS = 25_000_000;

    private const MAX_IMAGE_DIMENSION = 1600;

    private const THUMBNAIL_DIMENSION = 480;

    private const MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * @return array{path: string, thumbnail_path: string}
     */
    public function store(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            throw new InvalidArgumentException('Le fichier image envoyé est invalide.');
        }

        $fileSize = $file->getSize();

        if ($fileSize < 1 || $fileSize > self::MAX_FILE_SIZE) {
            throw new InvalidArgumentException('Le fichier image ne doit pas dépasser 5 Mo.');
        }

        $sourcePath = $file->getRealPath();
        $imageInfo = $sourcePath === false ? false : @getimagesize($sourcePath);

        if ($imageInfo === false || ! in_array($imageInfo['mime'] ?? null, self::MIME_TYPES, true)) {
            throw new InvalidArgumentException('Le fichier doit être une image JPEG, PNG ou WebP valide.');
        }

        $width = (int) $imageInfo[0];
        $height = (int) $imageInfo[1];

        if ($width < 1 || $height < 1 || $width * $height > self::MAX_IMAGE_PIXELS) {
            throw new InvalidArgumentException('Les dimensions de cette image ne sont pas prises en charge.');
        }

        $contents = file_get_contents($sourcePath);

        if ($contents === false) {
            throw new RuntimeException('Impossible de lire le fichier image envoyé.');
        }

        $source = @imagecreatefromstring($contents);

        if (! ($source instanceof GdImage)) {
            throw new InvalidArgumentException('Le fichier image n’a pas pu être décodé.');
        }

        $image = null;
        $thumbnail = null;

        try {
            $image = $this->resize($source, self::MAX_IMAGE_DIMENSION);
            $thumbnail = $this->resize($source, self::THUMBNAIL_DIMENSION);

            $webpSupported = $this->supportsWebp();
            $extension = $webpSupported ? 'webp' : 'jpg';
            $filename = (string) Str::uuid();
            $path = "photos/{$filename}.{$extension}";
            $thumbnailPath = "photos/{$filename}-thumb.{$extension}";
            $disk = Storage::disk('uploads');

            $disk->put($path, $this->encode($image, 82, $webpSupported));
            $disk->put($thumbnailPath, $this->encode($thumbnail, $webpSupported ? 78 : 82, $webpSupported));

            return [
                'path' => $path,
                'thumbnail_path' => $thumbnailPath,
            ];
        } finally {
            imagedestroy($source);

            if ($image instanceof GdImage) {
                imagedestroy($image);
            }

            if ($thumbnail instanceof GdImage) {
                imagedestroy($thumbnail);
            }
        }
    }

    protected function supportsWebp(): bool
    {
        if (! function_exists('gd_info')) {
            return false;
        }

        $gdInfo = gd_info();

        return function_exists('imagewebp') && ! empty($gdInfo['WebP Support']);
    }

    private function resize(GdImage $source, int $maxDimension): GdImage
    {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $scale = min(1, $maxDimension / max($sourceWidth, $sourceHeight));
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));
        $resized = imagecreatetruecolor($width, $height);

        if (! ($resized instanceof GdImage)) {
            throw new RuntimeException('Impossible de créer une version redimensionnée de l’image.');
        }

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $width, $height, $transparent);

        if (! imagecopyresampled($resized, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight)) {
            imagedestroy($resized);

            throw new RuntimeException('Impossible de redimensionner l’image.');
        }

        return $resized;
    }

    private function encode(GdImage $image, int $quality, bool $webpSupported): string
    {
        return $webpSupported
            ? $this->encodeWebp($image, $quality)
            : $this->encodeJpeg($image, $quality);
    }

    private function encodeWebp(GdImage $image, int $quality): string
    {
        ob_start();

        try {
            $encoded = imagewebp($image, null, $quality);
            $contents = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        if (! $encoded || $contents === false || $contents === '') {
            throw new RuntimeException('Impossible de convertir l’image au format WebP.');
        }

        return $contents;
    }

    private function encodeJpeg(GdImage $image, int $quality): string
    {
        if (! function_exists('imagejpeg')) {
            throw new RuntimeException('Le traitement JPEG nécessite GD avec le support JPEG activé.');
        }

        $flattened = imagecreatetruecolor(imagesx($image), imagesy($image));

        if (! ($flattened instanceof GdImage)) {
            throw new RuntimeException('Impossible de préparer l’image pour la conversion JPEG.');
        }

        $background = imagecolorallocate($flattened, 255, 255, 255);
        imagefilledrectangle($flattened, 0, 0, imagesx($flattened), imagesy($flattened), $background);

        if (! imagecopy($flattened, $image, 0, 0, 0, 0, imagesx($image), imagesy($image))) {
            imagedestroy($flattened);

            throw new RuntimeException('Impossible de préparer l’image pour la conversion JPEG.');
        }

        ob_start();

        try {
            $encoded = imagejpeg($flattened, null, $quality);
            $contents = ob_get_contents();
        } finally {
            ob_end_clean();
            imagedestroy($flattened);
        }

        if (! $encoded || $contents === false || $contents === '') {
            throw new RuntimeException('Impossible de convertir l’image au format JPEG.');
        }

        return $contents;
    }
}
