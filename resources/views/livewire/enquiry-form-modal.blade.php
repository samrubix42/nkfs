<div>
    @if ($sent)
        <div class="py-6 text-center" role="status">
            <span class="mx-auto grid size-14 place-items-center rounded-[16px] bg-teal-500 text-white"><x-ri name="lucide-check" class="size-7" /></span>
            <h2 class="mt-5 text-[1.5rem] font-bold text-navy-900">Enquiry received</h2>
            <p class="mx-auto mt-2 max-w-xs text-[0.95rem] text-muted">Thank you! An advisor will call you back within one working day.</p>
            <button type="button" x-on:click="$dispatch('close-enquiry')" wire:click="startOver" class="btn-dark mt-7">Done</button>
        </div>
    @else
        <div class="flex items-center gap-3 pr-12">
            <img src="{{ asset('images/logo-mark.png') }}" alt="" width="240" height="256" class="h-11 w-auto">
            <div>
                <h2 id="enquiry-modal-title" class="text-[1.35rem] leading-tight font-bold text-navy-900">Book your free counselling</h2>
                <p class="text-sm text-muted">A one-hour call with an advisor, free of charge.</p>
            </div>
        </div>

        <form wire:submit="submit" class="mt-6 grid gap-4" novalidate>
            <div>
                <label for="mf-first_name" class="label">Full name <span class="text-red-500">*</span></label>
                <input id="mf-first_name" wire:model.blur="first_name" autocomplete="name" placeholder="Your name" @class(['field', 'field-error' => $errors->has('first_name')])>
                @error('first_name')<p class="field-msg">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="mf-phone" class="label">Mobile <span class="text-red-500">*</span></label>
                    <div @class(['field-group', 'field-error' => $errors->has('phone')])>
                        <span class="flex items-center border-r border-line bg-paper px-3 text-[0.95rem] font-semibold text-navy-900">+91</span>
                        <input id="mf-phone" type="tel" wire:model.blur="phone" inputmode="numeric" autocomplete="tel-national" placeholder="98XXX XXXXX" class="min-w-0 flex-1 bg-transparent px-3 text-[0.95rem] text-ink placeholder:text-muted/60 focus:outline-none">
                    </div>
                    @error('phone')<p class="field-msg">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="mf-email" class="label">Email <span class="text-red-500">*</span></label>
                    <input id="mf-email" type="email" wire:model.blur="email" autocomplete="email" placeholder="you@example.com" @class(['field', 'field-error' => $errors->has('email')])>
                    @error('email')<p class="field-msg">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="mf-profile" class="label">I am</label>
                <select id="mf-profile" wire:model="profile" class="field">
                    <option value="">Select your profile</option>
                    @foreach (config('site.profiles') as $option)
                        <option value="{{ $option }}">{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="mf-message" class="label">How can we help?</label>
                <textarea id="mf-message" wire:model="message" rows="3" maxlength="2000" placeholder="SIP, insurance review, business loan..." class="field h-auto resize-none py-3 leading-relaxed"></textarea>
            </div>
            <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="btn-primary mt-1 w-full py-3.5 disabled:opacity-70">
                <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">Request a Call Back <x-ri name="lucide-arrow-right" class="size-4" /></span>
                <span wire:loading wire:target="submit">Sending...</span>
            </button>
            <p class="flex items-center justify-center gap-2 text-xs text-muted"><x-ri name="lucide-shield-check" class="size-3.5 text-teal-600" /> Your details stay confidential.</p>
        </form>
    @endif
</div>
