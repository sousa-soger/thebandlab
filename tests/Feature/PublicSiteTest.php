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
            '/our-partners',
            '/contact',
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
            $footerCount = str_starts_with($path, '/shop/') ? 0 : 1;
            $this->assertSame($footerCount, substr_count($response->getContent(), 'data-section="Footer"'), $path);
        }
    }

    public function test_retired_urls_return_the_custom_not_found_page(): void
    {
        foreach ([
            '/our-story', '/our-objectives', '/our-milestones', '/our-services', '/join-us',
            '/faqs', '/newsletter', '/media', '/donate', '/donation-form', '/events',
            '/performances/tapang-club', '/performances/tiny-fest', '/performances/gembiria',
            '/performances/christmas-for-good', '/performances/sspca', '/performances/sifma-6',
            '/performances/sibocfest-2026', '/v2', '/v2/about',
            '/v2/performances/acg-concert',
        ] as $path) {
            $this->get($path)->assertNotFound()->assertSee('This page is not in the score.');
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
        $this->get('/shop/checkout')->assertOk()->assertSee('RM110.00')->assertDontSee('data-section="Footer"', false);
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
            ->assertDontSee('data-section="Footer"', false);
        $this->get('/shop/cart')->assertSee('Your cart is empty.');
    }

    public function test_programmes_only_offer_the_three_active_labs(): void
    {
        $this->get('/programmes')->assertOk()
            ->assertSee('The Band Lab')->assertSee('The Strings Lab')->assertSee('The Voice Lab')
            ->assertDontSee('The Event Lab');
        $this->assertDatabaseMissing('labs', ['code' => 'tel']);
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

    public function test_retired_admin_resources_and_tables_are_removed(): void
    {
        foreach (['services', 'events', 'faqs', 'impact-metrics', 'milestones', 'pages', 'partners'] as $resource) {
            $this->get('/admin/'.$resource)->assertNotFound();
        }

        foreach (['services', 'events', 'faqs', 'impact_metrics', 'milestones', 'pages', 'partners', 'lab_partner'] as $table) {
            $this->assertFalse(\Illuminate\Support\Facades\Schema::hasTable($table), $table);
        }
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

    public function test_p1_home_is_indexable_and_omits_shop_and_christmas_promo(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-10 12:00:00'));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('noindex')
            ->assertDontSee('[Year]')
            ->assertSee('2025')
            ->assertSeeInOrder(['[ Book a Performance ]', '[ Join a Programme ]', '[ Upcoming Concerts ]'])
            ->assertDontSee('hero-christmas')
            ->assertDontSee('Featured upcoming concert')
            ->assertDontSee('/shop', false);
    }

    public function test_p1_hidden_shop_is_noindexed_and_christmas_ticket_buttons_are_prominent(): void
    {
        $this->get('/shop')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/shop/cart')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get('/policies')->assertOk()->assertDontSee('Shipping &amp; returns', false);

        $this->get('/performances/enchanted-christmas')
            ->assertOk()
            ->assertSee('https://t2u.asia/e/50852')
            ->assertSee('https://t2u.asia/e/52940')
            ->assertSeeInOrder(['<h1>', '<div class="item-price">'], false)
            ->assertSeeText('From RM98')
            ->assertSeeText('View prices')
            ->assertSeeText('CAT C');

        $this->get('/concerts')
            ->assertOk()
            ->assertSee('Buy tickets')
            ->assertSee('https://t2u.asia/e/50852')
            ->assertDontSee('Concert merch');
    }

    public function test_p1_six_homepage_stub_urls_redirect_with_301(): void
    {
        foreach ([
            '/performances/waterfront-spectacular' => '/performances/waterfront-spectacular-2025',
            '/performances/corporate-gala' => '/performances/besarawak-20th-anniversary-gala-2026',
            '/performances/string-quartet' => '/performances/bridgerton-string-quartet-recital-2025',
            '/performances/weekly-rehearsal' => '/programmes',
            '/performances/sarawak-japan-exchange' => '/performances/sarawak-japan-exchange-2025',
            '/performances/christmas-concert' => '/performances/a-wicked-christmas-2025',
        ] as $source => $destination) {
            $this->get($source)->assertStatus(301)->assertRedirect($destination);
        }
    }

    public function test_p2_seo_meta_canonical_og_and_json_ld_on_pages_and_performances(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>The Band Lab | Live Orchestra &amp; Band for Events, Kuching</title>', false)
            ->assertSee('<link rel="canonical" href="https://thebandlab.com/">', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('Persatuan Wind Orkestra Kuching')
            ->assertSee('The Band Lab Kuching')
            ->assertSee('BreadcrumbList')
            ->assertSee('[ Contact ]')
            ->assertDontSee('<span class="orbit-surface"><img', false);

        $this->get('/home')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://thebandlab.com/">', false);

        $this->get('/performances/enchanted-christmas')
            ->assertOk()
            ->assertSee('TheaterEvent')
            ->assertSee('Interhill Place No. 1A')
            ->assertSee('"price":"238"', false);

        $this->get('/performances/sifma-7')
            ->assertOk()
            ->assertSee('MusicEvent')
            ->assertSee('2026-12-05')
            ->assertSee('2026-12-06')
            ->assertSee('https://sifma.com.my')
            ->assertDontSee('"offers"', false)
            ->assertDontSee('isAccessibleForFree');

        $this->get('/performances/waterfront-spectacular-2025')
            ->assertOk()
            ->assertSee('MusicEvent')
            ->assertSee('Kuching Waterfront')
            ->assertSee('isAccessibleForFree');
    }

    public function test_p2_sitemap_robots_llms_and_legacy_redirects(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('https://thebandlab.com/')
            ->assertSee('https://thebandlab.com/sibocfest')
            ->assertSee('https://thebandlab.com/performances/enchanted-christmas')
            ->assertDontSee('https://thebandlab.com/shop')
            ->assertDontSee('/performances/sibocfest-2026');

        $this->get('/join-our-band')->assertStatus(301)->assertRedirect('/programmes');
        $this->assertStringContainsString('Sitemap: https://thebandlab.com/sitemap.xml', file_get_contents(public_path('robots.txt')));
        $this->assertFileExists(public_path('llms.txt'));
    }

    public function test_p2_ux_fixes_header_concerts_footer_and_acg_headings(): void
    {
        $this->get('/performances/acg-concert')->assertOk()->assertSee('<h2', false);
        $this->get('/concerts')->assertOk()->assertSee('data-filter="Client events"', false);
        $this->get('/book-us')
            ->assertOk()
            ->assertSee('data-book-package="The Orchestra"', false)
            ->assertSee('Email me the planner');
        $this->get('/programmes')
            ->assertOk()
            ->assertSee('Paid performer')
            ->assertSee('data-application-type="paid_performer"', false);
        $this->get('/contact')
            ->assertOk()
            ->assertSeeInOrder(['href="/book-us"', 'Book Us', 'data-section="Actions"', 'href="/contact"', '[ Contact ]'], false)
            ->assertDontSee('[ Book us ]')
            ->assertSeeInOrder(['Column/Follow & reach us', 'WhatsApp', 'href="/contact"', 'Email'], false)
            ->assertSee('Message us on WhatsApp for alerts')
            ->assertDontSee('data-whatsapp-number', false);
    }
}
