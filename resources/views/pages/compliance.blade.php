<div>
    <x-page-hero eyebrow="Compliance" title="Transparent by design" crumb="Compliance">
        Our registrations, grievance redressal process and the disclosures every investor should know.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            <aside class="lg:col-span-4">
                <div class="reveal sticky top-28 rounded-[var(--radius-card)] bg-navy-900 p-8 text-white">
                    <h2 class="t-h3 font-bold">Registrations</h2>
                    <ul class="mt-5 divide-y divide-white/15 text-[0.95rem] text-white/85">
                        @foreach (config('site.registrations') as $registration)
                            <li class="flex gap-3 py-3"><x-ri name="lucide-award" class="size-5 shrink-0 text-teal-400" />{{ $registration }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-4 border-t border-white/15 pt-5 text-sm text-white/60">Category: {{ config('site.categories') }}</p>
                </div>
            </aside>
            <div class="space-y-14 lg:col-span-8">
                <article class="reveal">
                    <h2 class="text-[1.75rem] font-bold text-navy-900">Grievance mechanism</h2>
                    <p class="mt-3 leading-relaxed text-muted">If you have a complaint about any of our services, we want to hear about it so we can put it right.</p>
                    <ol class="mt-8 grid gap-4">
                        @foreach ([
                            ['Contact us first', 'Write to '.config('site.contact.email').' or call '.config('site.contact.phone').' with your name, folio or policy details and a description of the issue.'],
                            ['Escalate to the Principal Officer', 'If the matter is not resolved, escalate it to '.config('site.founder.name').', '.config('site.founder.role').'.'],
                            ['Approach the regulator', 'If you remain unsatisfied, you may approach SEBI (SCORES), AMFI or IRDAI through their official grievance portals.'],
                        ] as [$heading, $body])
                            <li class="tile flex gap-5">
                                <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-navy-900 font-display t-h3 font-semibold text-white">{{ $loop->iteration }}</span>
                                <div><h3 class="t-h3 font-semibold text-navy-900">{{ $heading }}</h3><p class="mt-1 text-[0.95rem] leading-relaxed text-muted">{{ $body }}</p></div>
                            </li>
                        @endforeach
                    </ol>
                </article>
                <article class="reveal rounded-[var(--radius-card)] border border-amber-300 bg-amber-50 p-6 sm:p-8">
                    <h2 class="text-[1.5rem] font-bold text-navy-900">Investor disclosures</h2>
                    <ul class="mt-5 space-y-3 text-[0.95rem] leading-relaxed text-navy-900/80">
                        @foreach (config('site.advisory.disclosures') as $item)
                            <li class="flex gap-3"><x-ri name="lucide-triangle-alert" class="mt-0.5 size-5 shrink-0 text-amber-600" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>
</div>
