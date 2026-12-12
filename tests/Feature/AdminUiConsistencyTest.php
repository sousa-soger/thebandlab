<?php

namespace Tests\Feature;

use App\Models\SitePage;
use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUiConsistencyTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function signIn(): User
    {
        $admin = User::firstOrFail();
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
        $this->actingAs($admin)->withoutVite();

        return $admin;
    }

    public function test_authenticated_admin_pages_share_unified_studio_theme(): void
    {
        $this->signIn();

        $this->get('/admin')
            ->assertOk()
            ->assertSee('assets/workspace/admin.css')
            ->assertSee('The Band Lab')
            ->assertSee('Open Content Workspace')
            ->assertSee('New applications')
            ->assertSee('Recent enquiries');

        foreach ([
            '/admin/applications',
            '/admin/contact-submissions',
            '/admin/donations',
            '/admin/in-kind-donations',
            '/admin/labs',
            '/admin/newsletter-subscribers',
            '/admin/redirects',
            '/admin/profile',
        ] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('assets/workspace/admin.css')
                ->assertSee('Content workspace')
                ->assertSee('View website');
        }
    }

    public function test_admin_login_keeps_its_dedicated_stylesheet_without_admin_override(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('assets/workspace/login.css')
            ->assertDontSee('assets/workspace/admin.css');
    }

    public function test_content_workspace_pages_load_unified_chrome_and_navigation(): void
    {
        $this->signIn();

        $this->get('/admin/site-images')
            ->assertOk()
            ->assertSee('assets/workspace/workspace.css')
            ->assertSee('Content Studio')
            ->assertSee('Dashboard')
            ->assertSee('Applications')
            ->assertSee('Enquiries')
            ->assertSee('Donations')
            ->assertSee('Labs')
            ->assertSee('Redirects');

        $page = SitePage::firstOrFail();
        $this->get('/admin/site-images/page/'.$page->id.'/edit?collection=pages')
            ->assertOk()
            ->assertSee('assets/workspace/workspace.css')
            ->assertSee('Back to Content workspace');
    }
}
