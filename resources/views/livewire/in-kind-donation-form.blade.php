<form wire:submit="submit" class="editorial-form">
    @if ($submitted)<div class="form-success" role="status"><i class="ph ph-check-circle" aria-hidden="true"></i><div><strong>Offer received.</strong><p>The team will contact you to discuss suitability and arrangements.</p></div></div>@endif
    <div class="form-honeypot" aria-hidden="true"><label>Website<input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="form-grid">
        <label class="field"><span>First name *</span><input wire:model="firstName" type="text" autocomplete="given-name">@error('firstName')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Last name *</span><input wire:model="lastName" type="text" autocomplete="family-name">@error('lastName')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Email *</span><input wire:model="email" type="email" autocomplete="email">@error('email')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Phone *</span><input wire:model="phone" type="tel" autocomplete="tel">@error('phone')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Organisation</span><input wire:model="organisation" type="text">@error('organisation')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Type *</span><select wire:model="donationType"><option value="instrument">Instrument</option><option value="equipment">Equipment</option><option value="service">Professional service</option><option value="venue">Venue</option><option value="other">Other</option></select>@error('donationType')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>What would you like to offer? *</span><textarea wire:model="description" rows="6"></textarea>@error('description')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Remarks</span><textarea wire:model="remarks" rows="4"></textarea>@error('remarks')<small>{{ $message }}</small>@enderror</label>
    </div>
    <label class="check-field"><input wire:model="consent" type="checkbox"><span>I consent to these details being used to assess and arrange this offer. *</span></label>@error('consent')<small class="field-error">{{ $message }}</small>@enderror
    <button class="button button-light" type="submit" wire:loading.attr="disabled"><span wire:loading.remove>Submit offer</span><span wire:loading>Sending...</span></button>
</form>
