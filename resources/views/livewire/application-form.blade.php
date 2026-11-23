<form wire:submit="submit" class="editorial-form">
    @if ($submitted)<div class="form-success" role="status"><i class="ph ph-check-circle" aria-hidden="true"></i><div><strong>Application received.</strong><p>We will review it and contact you with the next step.</p></div></div>@endif
    <div class="form-honeypot" aria-hidden="true"><label>Website<input wire:model="website" tabindex="-1" autocomplete="off"></label></div>
    <div class="choice-strip" role="group" aria-label="Application type">
        <label><input wire:model.live="applicationType" type="radio" value="band_member"><span>Band member</span></label>
        <label><input wire:model.live="applicationType" type="radio" value="music_instructor"><span>Music instructor</span></label>
        <label><input wire:model.live="applicationType" type="radio" value="event_volunteer"><span>Event volunteer</span></label>
    </div>
    <div class="form-grid">
        <label class="field"><span>First name *</span><input wire:model="firstName" type="text" autocomplete="given-name">@error('firstName')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Last name *</span><input wire:model="lastName" type="text" autocomplete="family-name">@error('lastName')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Email *</span><input wire:model="email" type="email" autocomplete="email">@error('email')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Phone *</span><input wire:model="phone" type="tel" autocomplete="tel">@error('phone')<small>{{ $message }}</small>@enderror</label>
        <label class="field"><span>Date of birth</span><input wire:model="dateOfBirth" type="date">@error('dateOfBirth')<small>{{ $message }}</small>@enderror</label>
        <label class="field">
            <span>Preferred Lab</span>
            <select wire:model="labId" data-preferred-lab>
                <option value="">Open to any Lab</option>
                @foreach ($labs as $lab)
                    <option value="{{ $lab->id }}" data-lab-code="{{ $lab->code->value }}">{{ $lab->name }}</option>
                @endforeach
            </select>
            @error('labId')<small>{{ $message }}</small>@enderror
        </label>
        <label class="field field-wide"><span>Instrument, voice, or role</span><input wire:model="instrumentOrRole" type="text">@error('instrumentOrRole')<small>{{ $message }}</small>@enderror</label>
        <label class="field field-wide"><span>Relevant experience</span><textarea wire:model="experience" rows="5"></textarea>@error('experience')<small>{{ $message }}</small>@enderror</label>
    </div>
    <label class="check-field"><input wire:model="consent" type="checkbox"><span>I consent to these details being used to process my application. *</span></label>@error('consent')<small class="field-error">{{ $message }}</small>@enderror
    <button class="button button-light" type="submit" wire:loading.attr="disabled"><span wire:loading.remove>Submit application</span><span wire:loading>Sending...</span></button>
</form>
