<form wire:submit="submit" class="editorial-form">
    @if ($submitted)<div class="form-success" role="status"><i class="ph ph-check-circle" aria-hidden="true"></i><div><strong>Message received.</strong><p>We have sent a confirmation to your email address.</p></div></div>@endif
    <div class="form-honeypot" aria-hidden="true"><label>Website<input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="form-grid">
        <label class="field"><span>Name *</span><input wire:model="name" type="text" autocomplete="name">@error('name')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Email *</span><input wire:model="email" type="email" autocomplete="email">@error('email')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Phone</span><input wire:model="phone" type="tel" autocomplete="tel">@error('phone')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Lab</span><select wire:model="labId"><option value="">General enquiry</option>@foreach ($labs as $lab)<option value="{{ $lab->id }}">{{ $lab->code->value }} / {{ $lab->name }}</option>@endforeach</select>@error('labId')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Subject *</span><input wire:model="subject" type="text">@error('subject')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Message *</span><textarea wire:model="message" rows="6"></textarea>@error('message')<small>{{ $message }}</small>@enderror</label>
    </div>
    <label class="check-field"><input wire:model="consent" type="checkbox"><span>I consent to The Band Lab storing these details to respond to my enquiry. *</span></label>@error('consent')<small class="field-error">{{ $message }}</small>@enderror
    <button class="button button-light" type="submit" wire:loading.attr="disabled"><span wire:loading.remove>Send enquiry</span><span wire:loading>Sending...</span></button>
</form>
