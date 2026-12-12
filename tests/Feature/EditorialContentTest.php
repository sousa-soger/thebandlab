<?php

namespace Tests\Feature;

use App\Models\EditorialItem;
use App\Models\SiteImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\WithEnvironmentVariable;
use Tests\TestCase;

class EditorialContentTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_admin_can_create_and_edit_builder_content(): void
    {
        $this->withoutVite();
        $admin = \App\Models\User::firstOrFail();
        $admin->saveAppAuthenticationSecret(\Filament\Auth\MultiFactor\App\AppAuthentication::make()->generateSecret());
        $this->actingAs($admin);
        $base = '/admin/site-images';
        $this->get('/admin/editorial-items')->assertRedirect($base);
        $this->get($base)->assertOk()->assertSee('Home Gallery');
        $this->get($base.'/performance/new/edit')->assertOk()->assertSee('Listing card');
        $payload = [
            'revision'=>0, 'action'=>'draft', 'title'=>'Festival night','slug'=>'festival-night','template'=>'festival',
            'listing'=>'upcoming','position'=>1,'gallery_position'=>1,'gallery'=>true,'price'=>'Free',
            'sections'=>[['type'=>'story','heading'=>'Our ensemble','body'=>'Meet the musicians.']],
        ];
        $draft = $this->postJson($base.'/performance/new/save',$payload)->assertOk()->json();
        $edit = $base.'/performance/'.$draft['id'];
        $this->get('/performances/festival-night')->assertNotFound();
        $this->get('/concerts')->assertDontSee('Festival night');
        $this->get($edit.'/preview')->assertOk()->assertSee('Meet the musicians.');
        $this->get($edit.'/preview?surface=listing&collection=gallery')->assertSee('Festival night');
        $payload['revision'] = $draft['revision'];
        $payload['action'] = 'publish';
        $this->postJson($edit.'/save',$payload)->assertOk();
        $this->get('/performances/festival-night')->assertOk()->assertSee('Meet the musicians.');
        $this->get('/concerts')->assertSee('Festival night');
        $this->postJson($edit.'/save',$payload)->assertConflict();
        $payload['revision']++;
        $payload['slug'] = 'acg-concert';
        $this->postJson($edit.'/save',$payload)->assertUnprocessable();
        $payload['slug'] = 'night-music';
        $this->postJson($edit.'/save',$payload)->assertOk();
        $this->get('/performances/festival-night')->assertRedirect('/performances/night-music');
        $this->get('/performances/acg-concert')->assertSee('Borneo’s largest full-orchestra production');
    }

    #[WithEnvironmentVariable('SIGN_IN', 'false')]
    #[WithEnvironmentVariable('2FA', 'false')]
    #[WithEnvironmentVariable('PASSWORD_LOGIN', '(null)')]
    public function test_password_only_login_uses_the_configured_password(): void
    {
        config(['editorial.admin_password' => 'example-test-secret',
            'editorial.admin_email' => 'admin@thebandlab.com']);
        $this->get('/admin/login')->assertOk()->assertDontSee('Email address')->assertSee('Password');
        \Filament\Facades\Filament::setCurrentPanel('admin');
        $login = \Livewire\Livewire::test(\App\Auth\PasswordLogin::class)
            ->assertDontSee('Email address')->assertSee('Password')
            ->fillForm(['password' => 'incorrect'])->call('authenticate')->assertHasErrors(['data.password']);
        $this->assertGuest();
        $login->fillForm(['password' => 'example-test-secret'])->call('authenticate')->assertHasNoErrors();
        $this->assertAuthenticatedAs(\App\Models\User::where('email', 'admin@thebandlab.com')->firstOrFail());
    }

    public function test_admin_switch_gates_login_and_resources(): void
    {
        $this->assertTrue(config('editorial.admin_enabled'), var_export(env('ADMIN_BACKDOOR'), true));
        $this->get('/admin')->assertRedirect('/admin/login');
        config(['editorial.admin_enabled' => false]);
        foreach (['/admin', '/admin/login', '/admin/site-images', '/admin/editorial-items', '/admin/auth/google', '/admin/auth/google/callback'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_an_uploaded_placement_reaches_the_public_page(): void
    {
        $this->withoutVite();
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::fake('public');
        $admin = \App\Models\User::firstOrFail();
        $admin->saveAppAuthenticationSecret(\Filament\Auth\MultiFactor\App\AppAuthentication::make()->generateSecret());
        $this->actingAs($admin);
        $slot = SiteImage::where('slot', 'about-ensemble')->firstOrFail();
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('ensemble.png', file_get_contents(public_path('assets/v2/orbit-tile.png')));
        $base = '/admin/site-images';
        $path = $this->postJson($base.'/upload', ['photo'=>$file])->assertOk()->json('path');
        $payload = ['image'=>$path, 'alt'=>'Festival ensemble', 'revision'=>0, 'action'=>'draft'];
        $this->postJson($base.'/image/'.$slot->id.'/save', $payload)->assertOk();
        $this->get('/about')->assertDontSee($path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($path);
        $this->get($base.'/image/'.$slot->id.'/preview')->assertSee('/admin/site-images/media/'.basename($path));
        $this->get($base.'/media/'.basename($path))->assertOk();
        $payload['revision'] = 1;
        $payload['action'] = 'publish';
        $this->postJson($base.'/image/'.$slot->id.'/save', $payload)->assertOk();
        $slot->refresh();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($slot->image);
        $this->get('/about')->assertOk()->assertSee($slot->image)->assertSee('Festival ensemble');
    }

    public function test_content_appears_on_listings_and_detail_page(): void
    {
        $this->withoutVite();
        $item = EditorialItem::create([
            'title' => 'Evening strings', 'slug' => 'evening-strings', 'listing' => 'upcoming',
            'gallery' => true, 'price' => 'RM 45', 'image' => 'editorial/items/strings.jpg',
            'sections' => [['type' => 'facts', 'heading' => 'Programme', 'facts' => [['label' => 'Doors', 'value' => '7 PM']]]],
        ]);
        SiteImage::where('slot', 'orbit-1')->firstOrFail()->update(['image' => 'editorial/placements/orbit.jpg']);
        $this->get('/')->assertOk()->assertSee($item->publicUrl())->assertSee('editorial/placements/orbit.jpg');
        $this->get('/concerts')->assertOk()->assertSee($item->title)->assertSee($item->image);
        $this->get($item->publicUrl())->assertOk()->assertSee('Programme')->assertSee('7 PM')->assertSeeText('RM 45');
        $item->update(['listing' => 'past', 'category' => 'Community']);
        $this->get('/concerts')->assertSee('data-category="Community"', false);
        $this->get('/sibocfest')->assertOk()->assertSee('Bring your ensemble in 2028.');
        $this->get('/performances/acg-concert')->assertOk()->assertSee('Borneo’s largest full-orchestra production');
    }

    public function test_ticket_bar_order_and_pricing_survive_draft_and_publish(): void
    {
        $this->withoutVite();
        $admin = \App\Models\User::firstOrFail();
        $admin->saveAppAuthenticationSecret(\Filament\Auth\MultiFactor\App\AppAuthentication::make()->generateSecret());
        $this->actingAs($admin);

        $item = EditorialItem::where('slug', 'enchanted-christmas')->firstOrFail();
        $item->update(['sections' => [
            ['type'=>'hero', 'heading'=>'Christmas hero'],
            ['type'=>'story', 'heading'=>'Concert overview'],
            ['type'=>'story', 'heading'=>'Meet the cast'],
        ]]);
        $bar = '<div class="item-price">';
        $this->get($item->publicUrl())->assertSeeInOrder(['Christmas hero</h1>', $bar, 'Concert overview</h2>'], false);

        $payload = $item->only($item->getFillable());
        $payload['sections'] = $item->detailSections();
        [$payload['sections'][1], $payload['sections'][2]] = [$payload['sections'][2], $payload['sections'][1]];
        $payload['ticket_offers'][3]['price'] = '72.50';
        $payload['primary_cta_label'] = 'Reserve a seat';
        $payload['primary_cta_url'] = 'https://example.com/reserve';
        $payload['secondary_cta_label'] = 'Ask about tickets';
        $payload['secondary_cta_url'] = '/book-us#enquiry';
        $payload['revision'] = $item->revision;
        $payload['action'] = 'draft';
        $editor = '/admin/site-images/performance/'.$item->id;

        $draft = $this->postJson($editor.'/save', $payload)->assertOk();
        $this->get($editor.'/edit')->assertOk()->assertSee('72.50');
        $this->assertSame($payload['sections'], $item->fresh()->draft['sections']);
        $this->get($editor.'/preview')->assertOk()
            ->assertSeeInOrder(['Concert overview</h2>', $bar, 'Meet the cast</h2>'], false)
            ->assertSeeText('From RM72.50')
            ->assertSeeTextInOrder(['CAT A', 'CAT B', 'CAT C']);
        $this->get($item->publicUrl())->assertSeeText('From RM98')->assertDontSeeText('Reserve a seat');

        $payload['revision'] = $draft->json('revision');
        $payload['action'] = 'publish';
        $published = $this->postJson($editor.'/save', $payload)->assertOk();
        $response = $this->get($item->publicUrl())
            ->assertSeeInOrder(['Concert overview</h2>', $bar, 'Meet the cast</h2>'], false)
            ->assertSeeText(['From RM72.50', 'Reserve a seat', 'Ask about tickets'])
            ->assertSee('href="https://example.com/reserve"', false)
            ->assertSee('href="/book-us#enquiry"', false)
            ->assertSee('"price":"72.50"', false);
        $this->assertSame(1, substr_count($response->getContent(), $bar));
        $this->assertSame($payload['ticket_offers'], $item->fresh()->ticket_offers);

        $payload['revision'] = $published->json('revision');
        $payload['sections'][2]['price_mode'] = 'single';
        $payload['price'] = 'RM1,200.50';
        $payload['primary_cta_url'] = null;
        $payload['secondary_cta_url'] = null;
        $single = $this->postJson($editor.'/save', $payload)->assertOk();
        $this->get($item->publicUrl())->assertSeeText('RM1,200.50')->assertDontSeeText(['View prices', 'Reserve a seat', 'Ask about tickets']);

        $payload['revision'] = $single->json('revision');
        $payload['sections'][2]['price_mode'] = 'none';
        $payload['secondary_cta_url'] = '/book-us#enquiry';
        $buttons = $this->postJson($editor.'/save', $payload)->assertOk();
        $this->get($item->publicUrl())->assertSee($bar, false)->assertSeeText('Ask about tickets')->assertDontSeeText('RM1,200.50');

        $payload['revision'] = $buttons->json('revision');
        $payload['secondary_cta_url'] = null;
        $this->postJson($editor.'/save', $payload)->assertOk();
        $this->get($item->publicUrl())->assertDontSee($bar, false);
    }

    public function test_admin_can_edit_pages_and_save_client_events_category(): void
    {
        $this->withoutVite();
        $admin = \App\Models\User::firstOrFail();
        $admin->saveAppAuthenticationSecret(\Filament\Auth\MultiFactor\App\AppAuthentication::make()->generateSecret());
        $this->actingAs($admin);
        $base = '/admin/site-images';

        $this->get($base.'?collection=pages')->assertOk()->assertSee('Home')->assertSee('Policies');
        $policies = \App\Models\SitePage::where('slug', 'policies')->firstOrFail();
        $this->get($base.'/page/'.$policies->id.'/edit?collection=pages')->assertOk()->assertSee('Page & SEO');

        $payload = $policies->only($policies->getFillable());
        $payload['meta_title'] = 'Updated Terms | The Band Lab Kuching';
        $payload['revision'] = 0;
        $payload['action'] = 'publish';
        $this->postJson($base.'/page/'.$policies->id.'/save', $payload)->assertOk();
        $this->get('/policies')->assertOk()->assertSee('<title>Updated Terms | The Band Lab Kuching</title>', false);

        $item = EditorialItem::where('slug', 'acg-concert')->firstOrFail();
        $itemPayload = $item->only($item->getFillable());
        $itemPayload['category'] = 'Client events';
        $itemPayload['revision'] = (int) $item->revision;
        $itemPayload['action'] = 'publish';
        $this->postJson($base.'/performance/'.$item->id.'/save', $itemPayload)->assertOk();
        $this->assertSame('Client events', $item->fresh()->category);
    }
}
