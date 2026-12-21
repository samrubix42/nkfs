<div>
@if ($variant === 'modal')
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
                    <label for="mf-email" class="label">Email <span class="font-normal text-muted">(optional)</span></label>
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
@else
@php $profileIcons = ['lucide-wallet', 'lucide-building-2', 'lucide-award', 'lucide-users']; @endphp
<div id="enquiry" class="scroll-mt-32">
    <div class="flex items-start justify-between gap-6 border-b border-line pb-6">
        <div>
            <h2 class="text-[1.5rem] leading-tight font-bold text-navy-900">{{ $title }}</h2>
            <p class="mt-1.5 text-[0.95rem] text-muted">{{ $subtitle }}</p>
        </div>
        <span class="hidden shrink-0 items-center gap-1.5 rounded-[10px] bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-700 sm:inline-flex"><x-ri name="lucide-clock" class="size-3.5" /> 1 min</span>
    </div>

    @if ($sent)
        <div class="py-12 text-center" role="status">
            <span class="mx-auto grid size-14 place-items-center rounded-[16px] bg-teal-500 text-white"><x-ri name="lucide-check" class="size-7" /></span>
            <h3 class="mt-5 text-[1.5rem] font-bold text-navy-900">Enquiry received</h3>
            <p class="mx-auto mt-2 max-w-sm text-[0.95rem] text-muted">Thank you! An advisor will call you back within one working day.</p>
            <button type="button" wire:click="startOver" class="btn-outline mt-7">Send another enquiry</button>
        </div>
    @else
        <form wire:submit="submit" novalidate>
            @if ($errors->any())
                <div class="mt-6 flex items-start gap-3 rounded-[16px] border border-red-200 bg-red-50 p-4 text-[0.95rem] text-red-700" role="alert">
                    <x-ri name="lucide-triangle-alert" class="mt-0.5 size-5 shrink-0" /> Please check the highlighted fields and try again.
                </div>
            @endif

            <fieldset class="mt-7">
                <legend class="form-step"><span>1</span> Your details</legend>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="ef-first_name" class="label">First name <span class="text-red-500">*</span></label>
                        <input id="ef-first_name" wire:model.blur="first_name" autocomplete="given-name" placeholder="Rahul" @class(['field', 'field-error' => $errors->has('first_name')]) @error('first_name') aria-invalid="true" @enderror>
                        @error('first_name')<p class="field-msg">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="ef-last_name" class="label">Last name</label>
                        <input id="ef-last_name" wire:model.blur="last_name" autocomplete="family-name" placeholder="Sharma" class="field">
                    </div>
                    <div>
                        <label for="ef-email" class="label">Email address <span class="font-normal text-muted">(optional)</span></label>
                        <div class="relative">
                            <x-ri name="lucide-mail" class="field-icon" />
                            <input id="ef-email" type="email" wire:model.blur="email" autocomplete="email" placeholder="you@example.com" @class(['field pl-11', 'field-error' => $errors->has('email')]) @error('email') aria-invalid="true" @enderror>
                        </div>
                        @error('email')<p class="field-msg">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="ef-phone" class="label">Mobile number <span class="text-red-500">*</span></label>
                        <div @class(['field-group', 'field-error' => $errors->has('phone')])>
                            <span class="flex items-center border-r border-line bg-paper px-3.5 text-[0.95rem] font-semibold text-navy-900">+91</span>
                            <input id="ef-phone" type="tel" wire:model.blur="phone" inputmode="numeric" autocomplete="tel-national" placeholder="98XXX XXXXX" class="min-w-0 flex-1 bg-transparent px-4 text-[0.95rem] text-ink placeholder:text-muted/60 focus:outline-none" @error('phone') aria-invalid="true" @enderror>
                        </div>
                        @error('phone')<p class="field-msg">{{ $message }}</p>@enderror
                    </div>
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="form-step"><span>2</span> Your current profile</legend>
                <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
                    @foreach (config('site.profiles') as $option)
                        <label class="choice" wire:key="profile-{{ $loop->index }}">
                            <input type="radio" wire:model.live="profile" value="{{ $option }}" class="sr-only">
                            <x-ri :name="$profileIcons[$loop->index] ?? 'lucide-users'" class="size-5 text-teal-600" />
                            <span class="text-sm leading-snug font-semibold text-navy-900">{{ \Illuminate\Support\Str::before($option, ' (') }}</span>
                        </label>
                    @endforeach
                </div>
                @error('profile')<p class="field-msg">{{ $message }}</p>@enderror
                <div class="mt-5">
                    <label for="ef-location" class="label">Current location</label>
                    <div class="relative">
                        <x-ri name="lucide-map-pin" class="field-icon" />
                        <input id="ef-location" wire:model.blur="location" autocomplete="address-level2" placeholder="City, e.g. Kolkata" class="field pl-11">
                    </div>
                </div>
            </fieldset>

            <fieldset class="mt-8">
                <legend class="form-step"><span>3</span> How can we help?</legend>
                <div class="mt-5">
                    <label for="ef-message" class="sr-only">A brief query</label>
                    <textarea id="ef-message" wire:model.blur="message" rows="4" maxlength="2000" placeholder="For example: I want to start a SIP, review my insurance, or need a working capital loan for my business." class="field h-auto resize-none py-3.5 leading-relaxed"></textarea>
                </div>
            </fieldset>

            <div class="mt-8 flex flex-col gap-4 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="flex items-center gap-2 text-sm text-muted"><x-ri name="lucide-shield-check" class="size-4 shrink-0 text-teal-600" /> Your details stay confidential and are never shared.</p>
                <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="btn-primary shrink-0 px-8 py-3.5 disabled:opacity-70">
                    <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">Submit Enquiry <x-ri name="lucide-arrow-right" class="size-4" /></span>
                    <span wire:loading wire:target="submit">Sending...</span>
                </button>
            </div>
        </form>
    @endif
</div>
@endif
</div>
