<form wire:submit="submit" class="newsletter-form">
    @if ($submitted)<p class="newsletter-success" role="status">You are on the list. Thank you.</p>@else
        <div class="form-honeypot" aria-hidden="true"><label>Website<input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
        <label><span>Name</span><input wire:model="name" type="text" autocomplete="name" placeholder="Your name"></label>
        <label><span>Email</span><input wire:model="email" type="email" autocomplete="email" placeholder="you@example.com"></label>
        <label class="newsletter-consent"><input wire:model="consent" type="checkbox"><span>I agree to receive programme updates.</span></label>
        @if ($editorial)
            <button type="submit" class="editorial-button editorial-primary">Get email alerts</button>
        @else
            <button type="submit" aria-label="Subscribe"><i class="ph ph-arrow-right" aria-hidden="true"></i></button>
        @endif
        @error('name')<small>{{ $message }}</small>@enderror @error('email')<small>{{ $message }}</small>@enderror @error('consent')<small>{{ $message }}</small>@enderror
    @endif
</form>
