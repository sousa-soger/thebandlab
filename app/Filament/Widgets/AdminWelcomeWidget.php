<?php

namespace App\Filament\Widgets;

use App\Enums\SubmissionStatus;
use App\Filament\Resources\ContactSubmissions\ContactSubmissionResource;
use App\Models\Application;
use App\Models\ContactSubmission;
use App\Models\Donation;
use App\Models\EditorialItem;
use App\Models\InKindDonation;
use App\Models\ShopProduct;
use App\Models\SiteImage;
use App\Models\SitePage;
use Filament\Widgets\Widget;

class AdminWelcomeWidget extends Widget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.admin-welcome';

    protected function getViewData(): array
    {
        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };

        $user = auth()->user();
        $firstName = $user?->name ? explode(' ', trim($user->name))[0] : 'Studio team';

        $awaitingReview =
            Application::where('status', SubmissionStatus::New)->count()
            + ContactSubmission::where('status', SubmissionStatus::New)->count()
            + Donation::where('status', 'pending')->count()
            + InKindDonation::where('status', 'pending')->count();

        $draftsCount =
            EditorialItem::whereNotNull('draft')->count()
            + ShopProduct::whereNotNull('draft')->count()
            + SiteImage::whereNotNull('draft')->count()
            + SitePage::whereNotNull('draft')->count();

        return [
            'greeting' => $greeting,
            'firstName' => $firstName,
            'awaitingReview' => $awaitingReview,
            'draftsCount' => $draftsCount,
            'workspaceUrl' => route('filament.admin.workspace.index'),
            'enquiriesUrl' => ContactSubmissionResource::getUrl(),
        ];
    }
}
