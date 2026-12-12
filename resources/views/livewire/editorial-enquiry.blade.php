<form wire:submit="submit" class="editorial-compact-form">
    @if ($submitted && $variant !== 'editorial')
        <p role="status">{{ $confirmationMessage ?: 'Message received. The Band Lab will follow up with you.' }}</p>
    @else
        <div class="form-honeypot" aria-hidden="true"><label>Website <input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
        @if ($variant === 'booking')
            <div class="flex flex-wrap gap-2">
                <button type="button" class="editorial-filter" wire:click="$set('bookingStep', 1)" aria-pressed="{{ $bookingStep === 1 ? 'true' : 'false' }}">01 · Your event</button>
                <button type="button" class="editorial-filter" wire:click="nextBookingStep" aria-pressed="{{ $bookingStep === 2 ? 'true' : 'false' }}">02 · The details</button>
            </div>
        @endif
        @if ($variant === 'gift')
            <h2 class="editorial-small editorial-gold">■ Need an invoice?</h2>
            <fieldset class="editorial-sizes">
                <legend class="sr-only">Frequency</legend>
                <label><input type="radio" wire:model="giftFrequency" value="once"><span>One-off</span></label>
                <label><input type="radio" wire:model="giftFrequency" value="monthly"><span>Monthly</span></label>
            </fieldset>
            <fieldset class="editorial-sizes editorial-gift-amounts">
                <legend class="sr-only">Gift amount</legend>
                @foreach ([50, 100, 250, 500] as $amount)
                    <label><input type="radio" wire:model="giftAmount" value="{{ $amount }}"><span>RM{{ $amount }}</span></label>
                @endforeach
            </fieldset>
            <label>Or another amount (RM) <input wire:model="customAmount" type="number" min="1" max="1000000" step=".01"></label>
            <p>RM100 can cover a service for one well-used instrument.</p>
            <label class="check-field"><input wire:model.live="needsInvoice" type="checkbox"><span>I need an invoice</span></label>
            @if ($needsInvoice)
                <label>Organisation name * <input wire:model="organisationName" autocomplete="organization" required></label>
                <label>Billing address * <textarea wire:model="billingAddress" rows="3" required></textarea></label>
            @endif
        @elseif ($variant === 'editorial')
            <label>What’s it about?
                <select wire:model="subject" required>
                    <option value="">Choose a topic</option>
                    <option>Joining a programme</option><option>Concerts and tickets</option>@if(config('editorial.shop_enabled'))<option>Shop</option>@endif<option>Volunteering or support</option><option>Sponsorship</option><option>Other enquiry</option>
                </select>
            </label>
        @endif
        @if ($variant !== 'booking' || $bookingStep === 1)
        <div class="form-grid">
            <label>{{ $variant === 'festival' ? 'School or group' : 'Your name' }} * <input wire:model="name" autocomplete="{{ $variant === 'festival' ? 'organization' : 'name' }}" required></label>
            @if ($variant === 'gift')
                <label>Email * <input wire:model="email" type="email" autocomplete="email" required></label>
            @else
                <label>Email or WhatsApp * <input wire:model="replyTo" required></label>
            @endif
            @if ($variant === 'booking')
                <label>Event date * <input wire:model="eventDate" type="date" min="{{ now()->toDateString() }}" required></label>
                <label>Event type
                    <select wire:model="eventType" required>
                        <option value="">Choose an event type</option>
                        <option>Gala or corporate dinner</option><option>State function</option><option>Launch</option><option>Wedding</option><option>Other</option>
                    </select>
                </label>
                <label class="md:col-span-2">Package
                    <select wire:model="package" data-booking-package>
                        <option value="">Not sure yet</option>
                        <option>The Reception</option>
                        <option>The Live Band</option>
                        <option>The Quartet</option>
                        <option>The Orchestra</option>
                    </select>
                </label>
            @elseif ($variant === 'festival')
                <label>Ensemble
                    <select wire:model="ensemble" required><option value="">Choose an ensemble</option><option>Band</option><option>Orchestra</option><option>Choir</option><option>Other</option></select>
                </label>
                <label>Country <input wire:model="country" autocomplete="country-name" required></label>
            @endif
        </div>
        @endif
        @if ($variant === 'editorial' || ($variant === 'booking' && $bookingStep === 2))
            <label>{{ $variant === 'booking' ? 'Tell us about your event' : 'Message' }} <textarea wire:model="message" rows="6" required></textarea></label>
        @endif
        @if ($errors->any())<ul class="field-error" role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        @if ($variant === 'booking' && $bookingStep === 1)
            <button class="editorial-button editorial-primary" type="button" wire:click="nextBookingStep" wire:loading.attr="disabled">[ Next: the details ]</button>
        @else
            <label class="check-field"><input wire:model="consent" type="checkbox" required><span>I agree to be contacted about this enquiry.</span></label>
            <button class="editorial-button editorial-primary" type="submit" wire:loading.attr="disabled">{{ match ($variant) { 'gift' => '[ Send gift details ]', 'festival' => '[ Register interest ]', 'booking' => '[ Send enquiry ]', default => '[ Send message ]' } }}</button>
        @endif
        @if ($variant === 'gift')<p>The Band Lab does not hold tax-exempt status.</p>@endif
    @endif
</form>
