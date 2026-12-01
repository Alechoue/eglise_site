<?php

use App\Services\PhotoStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('stores a WebP image no wider than 1600 pixels and creates a WebP thumbnail', function () {
    Storage::fake('uploads');
    $generatedImage = UploadedFile::fake()->image('source.jpg', 2400, 1600);
    $sourceContents = file_get_contents($generatedImage->getRealPath());
    $file = UploadedFile::fake()->createWithContent(
        'source.jpg',
        str_pad($sourceContents, 5 * 1024 * 1024, "\0"),
    );

    $result = app(PhotoStorage::class)->store($file);
    $disk = Storage::disk('uploads');
    $image = getimagesizefromstring($disk->get($result['path']));
    $thumbnail = getimagesizefromstring($disk->get($result['thumbnail_path']));

    $disk->assertExists($result['path']);
    $disk->assertExists($result['thumbnail_path']);

    expect($image['mime'])->toBe('image/webp')
        ->and($image[0])->toBeLessThanOrEqual(1600)
        ->and($thumbnail['mime'])->toBe('image/webp')
        ->and($thumbnail[0])->toBeLessThanOrEqual(480)
        ->and(strlen($disk->get($result['path'])))->toBeLessThan(512 * 1024);
});

test('stores JPEG images and a JPEG thumbnail when WebP is unavailable', function () {
    Storage::fake('uploads');
    $file = UploadedFile::fake()->image('source.jpg', 2400, 1600);
    $photoStorage = new class extends PhotoStorage
    {
        protected function supportsWebp(): bool
        {
            return false;
        }
    };

    $result = $photoStorage->store($file);
    $disk = Storage::disk('uploads');
    $image = getimagesizefromstring($disk->get($result['path']));
    $thumbnail = getimagesizefromstring($disk->get($result['thumbnail_path']));

    $disk->assertExists($result['path']);
    $disk->assertExists($result['thumbnail_path']);

    expect(pathinfo($result['path'], PATHINFO_EXTENSION))->toBe('jpg')
        ->and(pathinfo($result['thumbnail_path'], PATHINFO_EXTENSION))->toBe('jpg')
        ->and($image['mime'])->toBe('image/jpeg')
        ->and($image[0])->toBeLessThanOrEqual(1600)
        ->and($thumbnail['mime'])->toBe('image/jpeg')
        ->and($thumbnail[0])->toBeLessThanOrEqual(480);
});

test('rejects uploads larger than five megabytes', function () {
    $file = UploadedFile::fake()->create('oversized.jpg', 5121, 'image/jpeg');

    $this->expectException(InvalidArgumentException::class);

    app(PhotoStorage::class)->store($file);
});

test('rejects files that are not valid supported images', function () {
    $file = UploadedFile::fake()->createWithContent('invalid.jpg', 'not an image');

    $this->expectException(InvalidArgumentException::class);

    app(PhotoStorage::class)->store($file);
});
