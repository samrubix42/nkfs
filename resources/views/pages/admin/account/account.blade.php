<div class="max-w-3xl space-y-6">
    <div>
        <h2 class="font-display text-[1.5rem] font-bold text-navy-900">Account</h2>
        <p class="mt-1 text-sm text-muted">Manage your admin profile and password.</p>
    </div>

    <form wire:submit="saveProfile" class="a-card">
        <div class="border-b border-line px-6 py-4">
            <h3 class="font-display font-semibold text-navy-900">Profile</h3>
        </div>
        <div class="grid gap-5 p-6 sm:grid-cols-2">
            <div>
                <label for="name" class="a-label">Name</label>
                <input id="name" wire:model="name" autocomplete="name" @class(['a-input', 'field-error' => $errors->has('name')])>
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="a-label">Email</label>
                <input id="email" type="email" wire:model="email" autocomplete="email" @class(['a-input', 'field-error' => $errors->has('email')])>
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="flex justify-end border-t border-line bg-[#fafbfc] px-6 py-3">
            <button type="submit" class="a-btn-primary" wire:loading.attr="disabled" wire:target="saveProfile">Save profile</button>
        </div>
    </form>

    <form wire:submit="savePassword" class="a-card">
        <div class="border-b border-line px-6 py-4">
            <h3 class="font-display font-semibold text-navy-900">Change password</h3>
        </div>
        <div class="grid gap-5 p-6 sm:grid-cols-2">
            <div class="sm:col-span-2 sm:max-w-[calc(50%-0.625rem)]">
                <label for="current_password" class="a-label">Current password</label>
                <input id="current_password" type="password" wire:model="current_password" autocomplete="current-password" @class(['a-input', 'field-error' => $errors->has('current_password')])>
                @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="a-label">New password</label>
                <input id="password" type="password" wire:model="password" autocomplete="new-password" @class(['a-input', 'field-error' => $errors->has('password')])>
                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="a-label">Confirm new password</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" class="a-input">
            </div>
        </div>
        <div class="flex justify-end border-t border-line bg-[#fafbfc] px-6 py-3">
            <button type="submit" class="a-btn-primary" wire:loading.attr="disabled" wire:target="savePassword">Update password</button>
        </div>
    </form>
</div>
