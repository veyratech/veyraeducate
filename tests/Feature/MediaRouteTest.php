<?php

namespace Tests\Feature;

use App\Models\HomepageSection;
use Tests\TestCase;

class MediaRouteTest extends TestCase
{
    public function test_media_route_streams_file_from_public_storage(): void
    {
        $dir = public_path('storage/homepage');
        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $file = $dir.'/test-hero.png';
        file_put_contents($file, 'PNG-BYTES-12345');

        $response = $this->get('/media/homepage/test-hero.png');
        $response->assertStatus(200);
        $this->assertSame('image/png', $response->headers->get('Content-Type'));
        // The response must serve the exact file we created (by basename).
        $this->assertSame('test-hero.png', $response->baseResponse->getFile()->getFilename());

        @unlink($file);
    }

    public function test_media_route_returns_404_for_missing_file(): void
    {
        if (! is_dir(public_path('storage/homepage'))) {
            mkdir(public_path('storage/homepage'), 0777, true);
        }

        $this->get('/media/homepage/does-not-exist.png')
            ->assertStatus(404);
    }

    public function test_resolve_image_url_maps_legacy_storage_to_media(): void
    {
        // Legacy /storage/... records are rerouted to the /media/ front-controller.
        $this->assertStringEndsWith('/media/homepage/x.png', HomepageSection::resolveImageUrl('/storage/homepage/x.png'));
        // New /media/... records pass through as-is.
        $this->assertStringEndsWith('/media/homepage/x.png', HomepageSection::resolveImageUrl('/media/homepage/x.png'));
        // Absolute URLs are returned unchanged.
        $this->assertSame('https://cdn.example.com/a.png', HomepageSection::resolveImageUrl('https://cdn.example.com/a.png'));
    }
}
