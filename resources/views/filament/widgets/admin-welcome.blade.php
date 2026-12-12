<x-filament-widgets::widget>
    <section class="tbl-welcome" aria-label="Studio overview">
        <div class="tbl-welcome-copy">
            <p class="tbl-welcome-eyebrow">The Band Lab Studio</p>
            <h2 class="tbl-welcome-title">{{ $greeting }}, <em>{{ $firstName }}.</em></h2>
            <p class="tbl-welcome-summary">
                @if ($awaitingReview > 0)
                    <strong>{{ $awaitingReview }}</strong> {{ \Illuminate\Support\Str::plural('item', $awaitingReview) }} awaiting review
                @else
                    All inbox queues are caught up
                @endif
                &middot;
                @if ($draftsCount > 0)
                    <strong>{{ $draftsCount }}</strong> unpublished {{ \Illuminate\Support\Str::plural('draft', $draftsCount) }} in the Content workspace.
                @else
                    All Content workspace items are synced and published.
                @endif
            </p>
        </div>

        <div class="tbl-welcome-actions">
            <a href="{{ $workspaceUrl }}" class="tbl-welcome-btn tbl-welcome-btn--primary">
                <x-heroicon-m-photo width="16" height="16" aria-hidden="true" />
                <span>Open Content Workspace</span>
            </a>
            <a href="{{ $enquiriesUrl }}" class="tbl-welcome-btn tbl-welcome-btn--secondary">
                <x-heroicon-m-inbox width="16" height="16" aria-hidden="true" />
                <span>Review Enquiries</span>
            </a>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="tbl-welcome-btn tbl-welcome-btn--secondary">
                <span>View Live Website</span>
                <x-heroicon-m-arrow-up-right width="15" height="15" aria-hidden="true" />
            </a>
        </div>
    </section>
</x-filament-widgets::widget>
