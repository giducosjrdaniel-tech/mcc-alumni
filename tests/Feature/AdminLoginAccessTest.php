<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * The admin sign-in screen has to stay reachable, and an admin who is already
 * signed in belongs on the dashboard rather than the public landing page.
 */
class AdminLoginAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // BlockBannedIps reads this through the cache; seeding it keeps these
        // tests off the database.
        Cache::put('blocked-ips', [], now()->addMinutes(5));
    }

    private function admin(): Admin
    {
        $admin = new Admin;
        $admin->forceFill(['user' => 'tester', 'password' => 'irrelevant']);
        $admin->id = 1;
        $admin->exists = true;

        return $admin;
    }

    public function test_guest_can_open_the_admin_sign_in_screen(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('Administrator Console', false);
    }

    public function test_signed_in_admin_is_sent_to_the_dashboard_not_the_public_home(): void
    {
        $response = $this->actingAs($this->admin(), 'admin')->get('/admin/login');

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertNotSame(route('home'), $response->headers->get('Location'));
    }

    public function test_unauthenticated_admin_area_redirects_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }
}
