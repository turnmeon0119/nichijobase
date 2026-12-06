<?php

namespace Tests\Unit;

use App\Services\CloudinaryImageService;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CloudinaryImageServiceTest extends TestCase
{
    public function test_it_requests_jpeg_conversion_for_heic_uploads(): void
    {
        config()->set('services.cloudinary.cloud_name', 'demo');
        config()->set('services.cloudinary.api_key', 'key');
        config()->set('services.cloudinary.api_secret', 'secret');

        Http::fake([
            'https://api.cloudinary.com/*' => Http::response([
                'secure_url' => 'https://res.cloudinary.com/demo/image/upload/photo.jpg',
                'public_id' => 'nichijobase/articles/photo',
            ]),
        ]);

        $result = app(CloudinaryImageService::class)->upload(
            UploadedFile::fake()->createWithContent('iphone-photo.heic', 'fake-heic-contents'),
            'nichijobase/articles',
        );

        Http::assertSent(fn (Request $request): bool => str_contains($request->body(), 'name="format"')
            && str_contains($request->body(), 'jpg'));
        $this->assertSame('https://res.cloudinary.com/demo/image/upload/photo.jpg', $result['image_url']);
    }
}
