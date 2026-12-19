<div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-navy-900 lg:flex lg:flex-col lg:justify-between lg:p-12">
        <div class="flex items-center gap-3">
            <span class="grid size-11 place-items-center rounded-[12px] bg-white"><img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-7 w-auto"></span>
            <span class="font-display text-lg font-semibold text-white">{{ config('site.name') }}</span>
        </div>
        <div class="max-w-md">
            <p class="font-mono text-sm tracking-[0.08em] text-teal-400 uppercase">Admin panel</p>
            <h1 class="mt-4 font-display text-[2.4rem] leading-tight font-bold text-white">Every enquiry, in one calm place.</h1>
            <p class="mt-4 text-white/65">Track counselling requests and partner applications, update their status and keep notes, all from a single dashboard.</p>
        </div>
        <p class="text-sm text-white/40">&copy; {{ date('Y') }} {{ config('site.legal_name') }}</p>
        <div class="pointer-events-none absolute -right-24 -bottom-24 size-96 rounded-full border border-white/5"></div>
        <div class="pointer-events-none absolute -right-8 -bottom-8 size-64 rounded-full border border-white/10"></div>
    </div>

    <div class="flex items-center justify-center px-4 py-12 sm:px-8">
        <div class="w-full max-w-sm">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('site.name') }}" class="h-12 w-auto lg:hidden">
            <h2 class="mt-8 font-display text-[1.6rem] font-bold text-navy-900 lg:mt-0">Sign in</h2>
            <p class="mt-1.5 text-sm text-muted">Use your admin account to continue.</p>

            <form wire:submit="login" class="mt-8 space-y-5" novalidate>
                <div>
                    <label for="email" class="a-label">Email</label>
                    <input id="email" type="email" wire:model="email" autocomplete="username" autofocus @class(['a-input h-11', 'field-error' => $errors->has('email')])>
                    @error('email')<p class="mt-1.5 text-[0.8rem] text-red-600">{{ $message }}</p>@enderror
                </div>
                <div x-data="{ show: false }">
                    <label for="password" class="a-label">Password</label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" type="password" wire:model="password" autocomplete="current-password" @class(['a-input h-11 pr-11', 'field-error' => $errors->has('password')])>
                        <button type="button" x-on:click="show = ! show" class="absolute top-1/2 right-2 grid size-8 -translate-y-1/2 place-items-center rounded-[8px] text-slate-brand hover:text-navy-900" :aria-label="show ? 'Hide password' : 'Show password'"><i :class="show ? 'ri-eye-off-line' : 'ri-eye-line'" class="ri-eye-line"></i></button>
                    </div>
                    @error('password')<p class="mt-1.5 text-[0.8rem] text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2.5 text-sm text-navy-900">
                    <input type="checkbox" wire:model="remember" class="size-4 rounded accent-teal-500"> Keep me signed in
                </label>
                <button type="submit" class="a-btn-primary h-11 w-full" wire:loading.attr="disabled" wire:target="login">
                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login">Signing in...</span>
                </button>
            </form>

            <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-1.5 text-sm font-semibold text-muted hover:text-navy-900"><i class="ri-arrow-left-line"></i> Back to website</a>
        </div>
    </div>
</div>
