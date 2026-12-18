<section class="py-14 sm:py-20 lg:py-24">
    <div class="container-x">
        <div class="grid items-center gap-8 rounded-[32px] bg-navy-900 px-6 py-12 text-white sm:px-12 sm:py-14 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <h2 class="t-h2 font-bold">Questions about your insurance, loans or portfolio?</h2>
                <p class="mt-3 t-lead text-white/75">Book a free one-hour consultation. No obligation, just clear and honest advice.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:justify-end">
                <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary">Book Free Counselling <x-ri name="lucide-arrow-right" class="size-4" /></a>
                <a href="tel:{{ config('site.contact.phone_raw') }}" class="btn-line-light"><x-ri name="lucide-phone" class="size-4" /> {{ config('site.contact.phone') }}</a>
            </div>
        </div>
    </div>
</section>
