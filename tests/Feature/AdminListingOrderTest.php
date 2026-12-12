<?php

namespace Tests\Feature;

use App\Filament\Resources\Applications\Pages\ManageApplications;
use App\Filament\Resources\ContactSubmissions\Pages\ManageContactSubmissions;
use App\Filament\Resources\Donations\Pages\ManageDonations;
use App\Filament\Resources\InKindDonations\Pages\ManageInKindDonations;
use App\Filament\Resources\Labs\Pages\ManageLabs;
use App\Filament\Resources\NewsletterSubscribers\Pages\ManageNewsletterSubscribers;
use App\Filament\Resources\Redirects\Pages\ManageRedirects;
use App\Models\Lab;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminListingOrderTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Filament::setCurrentPanel('admin');
        $this->actingAs(User::firstOrFail());
    }

    public function test_admin_lists_show_newest_records_first_with_the_highest_id_breaking_ties(): void
    {
        $contact = ['name' => 'Jules Tan', 'consent_at' => now()];
        $person = ['first_name' => 'Jules', 'last_name' => 'Tan', 'phone' => '0123456789', 'consent_at' => now()];
        $recent = now()->subDay();
        $old = now()->subWeek();

        foreach ([
            ManageApplications::class => $person + ['application_type' => 'band_member'],
            ManageContactSubmissions::class => $contact + ['subject' => 'Concerts', 'message' => 'When is the next concert?'],
            ManageDonations::class => $person + [
                'address' => '1 Main Street', 'postcode' => '93000', 'city' => 'Kuching', 'state' => 'Sarawak',
                'country' => 'Malaysia', 'amount' => 100, 'transfer_method' => 'bank',
            ],
            ManageInKindDonations::class => $person + ['donation_type' => 'instrument', 'description' => 'Clarinet'],
            ManageNewsletterSubscribers::class => $contact,
            ManageRedirects::class => ['destination_path' => '/concerts'],
        ] as $page => $fields) {
            $model = $page::getResource()::getModel();
            $records = [];
            foreach ([$recent, $recent, $old] as $index => $createdAt) {
                $unique = $page === ManageRedirects::class
                    ? ['source_path' => "/test-redirect-{$index}"]
                    : ['email' => "jules-{$index}@example.test"];
                if ($page === ManageNewsletterSubscribers::class) {
                    $unique['unsubscribe_token'] = "test-token-{$index}";
                }

                $records[] = $model::create($fields + $unique + ['created_at' => $createdAt]);
            }

            Livewire::test($page)
                ->assertCanSeeTableRecords([$records[1], $records[0], $records[2]], inOrder: true);
        }
    }

    public function test_labs_follow_display_order_and_admins_can_reverse_it(): void
    {
        Lab::where('slug', 'tbl')->update(['display_order' => 10]);
        $labs = Lab::orderBy('display_order')->get();

        Livewire::test(ManageLabs::class)
            ->assertCanSeeTableRecords($labs, inOrder: true)
            ->sortTable('display_order', 'desc')
            ->assertCanSeeTableRecords($labs->reverse(), inOrder: true);
    }
}
