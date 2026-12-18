{{--
    Pop-up enquiry form (Alpine + Livewire).
    Open it from anywhere with:  x-on:click.prevent="$dispatch('open-enquiry')"
    It also opens once per visitor session after 20 seconds (not on the contact page).
--}}
<div x-data="enquiryModal({ autoOpen: {{ request()->routeIs('contact') ? 'false' : 'true' }} })"
     x-on:open-enquiry.window="show()"
     x-on:close-enquiry.window="hide()"
     x-on:keydown.escape.window="hide()">
    <div x-show="open" x-cloak class="fixed inset-0 z-[90] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="enquiry-modal-title">
        <div x-show="open" x-transition.opacity.duration.200ms x-on:click="hide()" class="absolute inset-0 bg-navy-950/70"></div>

        <div x-show="open" x-trap.noscroll="open"
             x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-3 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="relative max-h-[calc(100dvh-2rem)] w-full max-w-lg overflow-y-auto rounded-[28px] bg-white p-6 shadow-[var(--shadow-soft)] sm:p-8">
            <button type="button" x-on:click="hide()" aria-label="Close" class="absolute top-4 right-4 grid size-10 place-items-center rounded-[12px] border border-line text-navy-900 transition-colors hover:border-navy-900">
                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
            <livewire:enquiry-form variant="modal" />
        </div>
    </div>
</div>
