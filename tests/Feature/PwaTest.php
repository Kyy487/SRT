<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_manifest_is_valid_and_installable(): void
    {
        $path = public_path('manifest.webmanifest');

        $this->assertFileExists($path);

        $manifest = json_decode(File::get($path), true);

        $this->assertIsArray($manifest);
        $this->assertSame('SRT Digital', $manifest['name']);
        $this->assertSame('SRT', $manifest['short_name']);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('#065f46', $manifest['theme_color']);
        $this->assertSame('#f1f5f9', $manifest['background_color']);

        $sizes = collect($manifest['icons'] ?? [])->pluck('sizes')->all();
        $this->assertContains('192x192', $sizes);
        $this->assertContains('512x512', $sizes);

        $this->assertTrue(
            collect($manifest['icons'] ?? [])->contains(fn (array $icon): bool => ($icon['purpose'] ?? '') === 'maskable')
        );

        foreach ($manifest['icons'] ?? [] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }
    }

    public function test_service_worker_offline_page_and_icons_exist(): void
    {
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));
        $this->assertFileExists(public_path('icons/icon-192.png'));
        $this->assertFileExists(public_path('icons/icon-512.png'));
        $this->assertFileExists(public_path('icons/icon-maskable-512.png'));
        $this->assertFileExists(public_path('icons/apple-touch-icon.png'));

        $serviceWorker = File::get(public_path('sw.js'));

        $this->assertStringContainsString('OFFLINE_URL', $serviceWorker);
        $this->assertStringContainsString('/offline.html', $serviceWorker);
        $this->assertStringContainsString('request.mode === "navigate"', $serviceWorker);
        $this->assertStringContainsString('if (request.method !== "GET")', $serviceWorker);
        $this->assertStringContainsString('caches.match(OFFLINE_URL)', $serviceWorker);

        $offlinePage = File::get(public_path('offline.html'));
        $this->assertStringContainsString('Koneksi internet tidak tersedia', $offlinePage);
        $this->assertStringContainsString('window.location.reload()', $offlinePage);
        $this->assertStringContainsString('#065f46', $offlinePage);
    }

    public function test_guest_and_authenticated_layouts_include_pwa_metadata(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('rel="manifest"', false)
            ->assertSee('manifest.webmanifest', false)
            ->assertSee('name="theme-color"', false)
            ->assertSee('content="#065f46"', false)
            ->assertSee('apple-touch-icon', false);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('rel="manifest"', false)
            ->assertSee('manifest.webmanifest', false)
            ->assertSee('name="theme-color"', false);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('rel="manifest"', false)
            ->assertSee('name="theme-color"', false);
    }

    public function test_htaccess_contains_pwa_cache_and_mime_rules(): void
    {
        $htaccess = File::get(public_path('.htaccess'));

        $this->assertStringContainsString('application/manifest+json .webmanifest', $htaccess);
        $this->assertStringContainsString('Cache-Control "no-cache, no-store, must-revalidate"', $htaccess);
        $this->assertStringContainsString('sw\.js$', $htaccess);
    }
}
