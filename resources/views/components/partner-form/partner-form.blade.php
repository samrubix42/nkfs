<div id="partner-form" class="scroll-mt-32">
    <div class="border-b border-line pb-6">
        <h2 class="text-[1.5rem] leading-tight font-bold text-navy-900">Become a partner</h2>
        <p class="mt-1.5 text-[0.95rem] text-muted">Tell us about yourself and our partnerships team will get in touch.</p>
    </div>

    @if ($sent)
        <div class="py-12 text-center" role="status">
            <span class="mx-auto grid size-14 place-items-center rounded-[16px] bg-teal-500 text-white"><x-ri name="lucide-check" class="size-7" /></span>
            <h3 class="mt-5 text-[1.5rem] font-bold text-navy-900">Request received</h3>
            <p class="mx-auto mt-2 max-w-sm text-[0.95rem] text-muted">Thanks for your interest in partnering with us. We will be in touch soon.</p>
            <button type="button" wire:click="startOver" class="btn-outline mt-7">Send another request</button>
        </div>
    @else
        <form wire:submit="submit" novalidate>
            @if ($errors->any())
                <div class="mt-6 flex items-start gap-3 rounded-[16px] border border-red-200 bg-red-50 p-4 text-[0.95rem] text-red-700" role="alert"><x-ri name="lucide-triangle-alert" class="mt-0.5 size-5 shrink-0" /> Please check the highlighted fields and try again.</div>
            @endif

            <div class="mt-7 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="pf-name" class="label">Full name <span class="text-red-500">*</span></label>
                    <input id="pf-name" wire:model.blur="name" autocomplete="name" placeholder="Your full name" @class(['field', 'field-error' => $errors->has('name')])>
                    @error('name')<p class="field-msg">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="pf-email" class="label">Email address <span class="font-normal text-muted">(optional)</span></label>
                    <div class="relative"><x-ri name="lucide-mail" class="field-icon" /><input id="pf-email" type="email" wire:model.blur="email" autocomplete="email" placeholder="you@example.com" @class(['field pl-11', 'field-error' => $errors->has('email')])></div>
                    @error('email')<p class="field-msg">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="pf-phone" class="label">Mobile number <span class="text-red-500">*</span></label>
                    <div @class(['field-group', 'field-error' => $errors->has('phone')])>
                        <span class="flex items-center border-r border-line bg-paper px-3.5 text-[0.95rem] font-semibold text-navy-900">+91</span>
                        <input id="pf-phone" type="tel" wire:model.blur="phone" inputmode="numeric" autocomplete="tel-national" placeholder="98XXX XXXXX" class="min-w-0 flex-1 bg-transparent px-4 text-[0.95rem] text-ink placeholder:text-muted/60 focus:outline-none">
                    </div>
                    @error('phone')<p class="field-msg">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="pf-company" class="label">Company / brand name</label>
                    <div class="relative"><x-ri name="lucide-building-2" class="field-icon" /><input id="pf-company" wire:model.blur="company" autocomplete="organization" placeholder="Optional" class="field pl-11"></div>
                </div>
                <div class="sm:col-span-2">
                    <label for="pf-message" class="label">Message</label>
                    <textarea id="pf-message" wire:model.blur="message" rows="4" maxlength="2000" placeholder="How would you like to work with us?" class="field h-auto resize-none py-3.5 leading-relaxed"></textarea>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-4 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="flex items-center gap-2 text-sm text-muted"><x-ri name="lucide-shield-check" class="size-4 shrink-0 text-teal-600" /> Your details stay confidential.</p>
                <button type="submit" wire:loading.attr="disabled" wire:target="submit" class="btn-primary shrink-0 px-8 py-3.5 disabled:opacity-70">
                    <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">Send Request <x-ri name="lucide-arrow-right" class="size-4" /></span>
                    <span wire:loading wire:target="submit">Sending...</span>
                </button>
            </div>
        </form>
    @endif
</div>
