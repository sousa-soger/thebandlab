<form wire:submit="submit" class="editorial-form">
    @if ($submitted)<div class="form-success" role="status"><i class="ph ph-check-circle" aria-hidden="true"></i><div><strong>Donation record received.</strong><p>The team will verify your details before issuing any requested receipt.</p></div></div>@endif
    <div class="form-honeypot" aria-hidden="true"><label>Website<input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="form-grid">
        <label class="field"><span>First name *</span><input wire:model="firstName" type="text" autocomplete="given-name">@error('firstName')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Last name *</span><input wire:model="lastName" type="text" autocomplete="family-name">@error('lastName')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Email *</span><input wire:model="email" type="email" autocomplete="email">@error('email')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Phone *</span><input wire:model="phone" type="tel" autocomplete="tel">@error('phone')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Organisation</span><input wire:model="organisation" type="text">@error('organisation')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Address *</span><textarea wire:model="address" rows="3"></textarea>@error('address')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Postcode *</span><input wire:model="postcode" type="text" autocomplete="postal-code">@error('postcode')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>City *</span><input wire:model="city" type="text" autocomplete="address-level2">@error('city')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>State *</span><input wire:model="state" type="text" autocomplete="address-level1">@error('state')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Country *</span><input wire:model="country" type="text" autocomplete="country-name">@error('country')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Amount (RM) *</span><input wire:model="amount" type="number" min="1" step="0.01">@error('amount')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Transfer method *</span><select wire:model="transferMethod"><option value="bank_transfer">Bank transfer</option><option value="cash">Cash</option><option value="other">Other</option></select>@error('transferMethod')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Transfer proof (JPG, PNG, PDF up to 5 MB)</span><input wire:model="proof" type="file" accept=".jpg,.jpeg,.png,.pdf">@error('proof')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Remarks</span><textarea wire:model="remarks" rows="4"></textarea>@error('remarks')<small>{{ $message }}</small>@enderror</label>
    </div>
    <div class="check-stack"><label class="check-field"><input wire:model="isAnonymous" type="checkbox"><span>Keep my name anonymous in public acknowledgements.</span></label><label class="check-field"><input wire:model="receiptRequested" type="checkbox"><span>I would like a receipt, subject to verification.</span></label><label class="check-field"><input wire:model="consent" type="checkbox"><span>I consent to these details being used to verify this donation. *</span></label></div>
    @error('consent')<small class="field-error">{{ $message }}</small>@enderror
    <button class="button button-light" type="submit" wire:loading.attr="disabled"><span wire:loading.remove>Submit donation record</span><span wire:loading>Sending...</span></button>
</form>
