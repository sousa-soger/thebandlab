<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\Applications\ApplicationResource;
use App\Filament\Resources\ContactSubmissions\ContactSubmissionResource;
use App\Filament\Resources\Donations\DonationResource;
use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\Donation;
use App\Models\EditorialItem;
use App\Models\InKindDonation;
use App\Models\NewsletterSubscriber;
use App\Models\ShopProduct;
use App\Models\SiteImage;
use App\Models\SitePage;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StudioStatsWidget extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    protected function getColumns(): int|array|null
    {
        return [
            'default' => 1,
            'sm' => 2,
            'xl' => 4,
        ];
    }

    protected function getStats(): array
    {
        $newApplications = Application::where('status', SubmissionStatus::New)->count();
        $totalApplications = Application::count();

        $newEnquiries = ContactSubmission::where('status', SubmissionStatus::New)->count();
        $totalEnquiries = ContactSubmission::count();

        $donationTotal = (float) Donation::sum('amount');
        $pendingDonations = Donation::where('status', 'pending')->count();
        $inKindCount = InKindDonation::count();

        $publishedItems = EditorialItem::where('published', true)->count();
        $draftCount =
            EditorialItem::whereNotNull('draft')->count()
            + ShopProduct::whereNotNull('draft')->count()
            + SiteImage::whereNotNull('draft')->count()
            + SitePage::whereNotNull('draft')->count();
        $subscriberCount = NewsletterSubscriber::where('status', 'subscribed')->count();

        return [
            Stat::make('New applications', (string) $newApplications)
                ->description("{$totalApplications} total recorded")
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color($newApplications > 0 ? 'warning' : 'gray')
                ->url(ApplicationResource::getUrl()),

            Stat::make('Open enquiries', (string) $newEnquiries)
                ->description("{$totalEnquiries} total received")
                ->descriptionIcon('heroicon-m-inbox')
                ->color($newEnquiries > 0 ? 'warning' : 'gray')
                ->url(ContactSubmissionResource::getUrl()),

            Stat::make('Donations', 'RM '.number_format($donationTotal, 2))
                ->description("{$pendingDonations} pending · {$inKindCount} in-kind offers")
                ->descriptionIcon('heroicon-m-heart')
                ->color('primary')
                ->url(DonationResource::getUrl()),

            Stat::make('Content & drafts', "{$publishedItems} live")
                ->description("{$draftCount} workspace drafts · {$subscriberCount} subscribers")
                ->descriptionIcon('heroicon-m-photo')
                ->color('info')
                ->url(route('filament.admin.workspace.index')),
        ];
    }
}
