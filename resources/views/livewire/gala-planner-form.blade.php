<form wire:submit="submit" class="editorial-compact-form">
    @if ($submitted)
        <div class="grid gap-3" role="status">
            <p>We’ve emailed The Gala Music Planner PDF to you.</p>
            <a class="editorial-button editorial-primary" href="{{ asset('assets/v2/gala-music-planner.pdf') }}" target="_blank" rel="noopener">[ Download the PDF now ]</a>
        </div>
    @else
        <div class="form-honeypot" aria-hidden="true"><label>Website <input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
            <label>Your name * <input wire:model="name" autocomplete="name" required></label>
            <label>Work email * <input wire:model="email" type="email" autocomplete="email" required></label>
            <label>Event date <input wire:model="eventDate" type="date" min="{{ now()->toDateString() }}"></label>
        </div>
        @if ($errors->any())<ul class="field-error" role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <label class="check-field"><input wire:model="consent" type="checkbox" required><span>Email me the planner PDF and occasional event updates from The Band Lab.</span></label>
        <button class="editorial-button editorial-primary" type="submit" wire:loading.attr="disabled">[ Email me the planner ]</button>
    @endif
</form>
