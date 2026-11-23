<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_public_routes_render_the_seeded_platform(): void
    {
        foreach ([
            '/',
            '/home',
            '/performances/acg-concert',
            '/our-services',
            '/events',
            '/our-milestones',
            '/our-partners',
            '/faqs',
            '/our-story',
            '/our-objectives',
            '/contact',
            '/join-us',
            '/donate',
            '/donation-form',
            '/in-kind-donation',
            '/book-us',
            '/programmes',
            '/concerts',
            '/sibocfest',
            '/shop',
            '/shop/products/enchanted-christmas-tee',
            '/shop/cart',
            '/about',
            '/the-band-lab-japan',
            '/support-us',
            '/policies',
        ] as $path) {
            $response = $this->get($path)->assertOk()->assertDontSee('v2-directory');
            $this->assertSame(1, substr_count($response->getContent(), 'data-section="Footer"'), $path);
        }
    }

    public function test_demo_cart_validates_edits_and_calculates_checkout_totals(): void
    {
        $product = '/shop/products/enchanted-christmas-tee';
        $this->get('/shop/checkout')->assertRedirect('/shop/cart');
        $this->from($product)->post($product, ['size' => 'invalid', 'quantity' => 0])
            ->assertSessionHasErrors(['size', 'quantity']);
        $this->post($product, ['size' => 'M', 'quantity' => 1])->assertRedirect($product);
        $this->post('/shop/cart', ['item' => 'enchanted-christmas-tee-m', 'quantity' => 2])
            ->assertRedirect('/shop/cart');
        $this->post('/shop/products/enamel-pin', ['quantity' => 1]);
        $this->get('/shop/cart')->assertOk()->assertSee('RM125.00');
        $this->post('/shop/cart?remove=1', ['item' => 'enamel-pin'])->assertRedirect('/shop/cart');
        $this->get('/shop/checkout')->assertOk()->assertSee('RM110.00')->assertSee('data-section="Footer"', false);
        $this->from('/shop/checkout')->post('/shop/checkout', ['email' => 'invalid'])
            ->assertSessionHasErrors(['name', 'phone', 'email', 'delivery', 'payment']);
        $this->post('/shop/checkout', [
            'name' => 'Demo Buyer',
            'email' => 'buyer@example.com',
            'phone' => '+60123456789',
            'delivery' => 'delivery',
            'payment' => 'fpx',
        ])->assertRedirect('/shop/order-confirmed');
        $this->get('/shop/order-confirmed')->assertOk()->assertSee('RM120.00')->assertSee('Demo Buyer')
            ->assertSee('data-section="Footer"', false);
        $this->get('/shop/cart')->assertSee('Your cart is empty.');
    }

    public function test_unknown_route_returns_the_custom_not_found_page(): void
    {
        $this->get('/not-a-real-page')
            ->assertNotFound()
            ->assertSee('This page is not in the score.')
            ->assertSee('data-section="Footer"', false)
            ->assertDontSee('v2-directory');
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_seeded_administrator_can_access_the_content_workspace(): void
    {
        $admin = User::query()->firstOrFail();
        $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('The Band Lab');
    }

    public function test_administrator_must_use_a_the_band_lab_email_address(): void
    {
        $admin = User::query()->firstOrFail();
        $admin->forceFill(['email' => 'admin@example.com'])->save();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertForbidden();

        $admin->forceFill(['email' => 'admin@thebandlab.com.attacker.test'])->save();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_administrator_must_set_up_google_authenticator_before_entering_admin(): void
    {
        $this->actingAs(User::query()->firstOrFail())
            ->get('/admin')
            ->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    public function test_admin_profile_and_authenticator_routes_are_available(): void
    {
        $this->get('/admin/profile')->assertRedirect('/admin/login');
        $this->get('/admin/multi-factor-authentication/set-up')->assertRedirect('/admin/login');
    }
}
