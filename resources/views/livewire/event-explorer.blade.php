<div class="event-explorer">
    <div class="filter-bar" aria-label="Event filters">
        <div class="filter-group"><span>Lab</span><select wire:model.live="lab"><option value="all">All Labs</option>@foreach ($labs as $lab)<option value="{{ $lab->slug }}">{{ strtoupper($lab->code->value) }}</option>@endforeach</select></div>
        <div class="filter-group"><span>When</span><select wire:model.live="period"><option value="upcoming">Upcoming</option><option value="past">Past</option></select></div>
    </div>
    <div class="event-list" wire:loading.class="is-loading">
        @forelse ($events as $event)
            <a class="event-list-item" href="{{ route('events.show', $event) }}">
                <div class="event-list-date"><strong>{{ $event->starts_at->format('d') }}</strong><span>{{ strtoupper($event->starts_at->format('M')) }}</span></div>
                <div class="event-list-image media-frame"><img src="{{ $event->mediaUrl() }}" alt="{{ $event->title }} placeholder" loading="lazy"></div>
                <div class="event-list-copy"><span>{{ strtoupper($event->lab?->code?->value ?? 'TBL') }}</span><h2>{{ $event->title }}</h2><p>{{ $event->excerpt }}</p></div>
                <i class="ph ph-arrow-up-right" aria-hidden="true"></i>
            </a>
        @empty
            <div class="empty-state"><h2>Nothing scheduled here yet.</h2><p>Try another Lab or check the past programme archive.</p></div>
        @endforelse
    </div>
</div>
