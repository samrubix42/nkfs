@php
    $contact = config('site.contact');
    $terms = [
        ['Advisory agreement', 'Our terms of service, including the refund and cancellation policy, are governed by the Advisory Agreement signed with each client before any engagement begins.'],
        ['Market risk', 'Investments in securities markets are subject to market risks. Read all related documents carefully before investing. Registration granted by SEBI, membership of BSE and certification from NISM in no way guarantee performance of the intermediary or provide any assurance of returns to investors.'],
        ['Keep your details updated', 'Clients must keep their registered email address and mobile number up to date. We are not responsible for missed communication caused by outdated contact details.'],
        ['Intellectual property', 'All content on this website, including text, graphics and logos, is the intellectual property of NKFS FinVision and may not be reproduced without written permission.'],
        ['Use of information', 'Information submitted by visitors through this website may be used to respond to enquiries and provide services, in line with applicable privacy and data protection laws.'],
        ['Acceptable use & external links', 'Users must not misuse the website or attempt unauthorised access. Links to external websites are provided for information only; we are not responsible for the content or practices of third-party sites.'],
    ];
@endphp

<div>
    <x-page-hero eyebrow="Compliance" title="Transparent by design" crumb="Compliance">
        Our registrations, grievance redressal process and the terms every client should know.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div class="container-x grid gap-12 lg:grid-cols-12">
            {{-- Side --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-28 space-y-5">
                    <nav class="reveal panel p-2" aria-label="On this page">
                        @foreach ([['grievance', 'Grievance mechanism'], ['escalation', 'Escalation matrix'], ['sebi', 'SEBI SCORES & ODR'], ['terms', 'Terms & conditions']] as [$id, $label])
                            <a href="#{{ $id }}" class="flex items-center justify-between rounded-[12px] px-4 py-2.5 text-[0.95rem] font-semibold text-navy-900 hover:bg-paper">{{ $label }} <x-ri name="lucide-arrow-right" class="size-4 text-slate-brand" /></a>
                        @endforeach
                    </nav>
                    <div class="reveal rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                        <h2 class="t-h3 font-bold">Registrations</h2>
                        <ul class="mt-4 divide-y divide-white/15 text-[0.95rem] text-white/85">
                            @foreach (config('site.registrations') as $registration)
                                <li class="flex gap-3 py-3"><x-ri name="lucide-award" class="size-5 shrink-0 text-teal-400" />{{ $registration }}</li>
                            @endforeach
                        </ul>
                        <p class="mt-3 border-t border-white/15 pt-4 text-sm text-white/60">Category: {{ config('site.categories') }}</p>
                    </div>
                </div>
            </aside>

            <div class="space-y-16 lg:col-span-8">
                {{-- Grievance --}}
                <article id="grievance" class="scroll-mt-28">
                    <span class="kicker">Grievance mechanism</span>
                    <h2 class="mt-3 t-h2 font-bold text-navy-900">Client queries &amp; complaints</h2>
                    <div class="mt-5 space-y-4 leading-relaxed text-muted">
                        <p>We are committed to transparency and ethical practice. Even so, queries can arise from a misunderstanding, inadequate service or poor communication. If something is not right, please reach out to us immediately.</p>
                        <p>Queries and complaints can be registered with our Client Servicing Team in writing, orally or by telephone.</p>
                    </div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <a href="mailto:{{ $contact['support_email'] }}" class="reveal tile flex items-center gap-4"><span class="icon-box shrink-0"><x-ri name="lucide-mail" class="size-5" /></span><span><span class="block text-sm text-muted">Email us</span><span class="font-semibold text-navy-900">{{ $contact['support_email'] }}</span></span></a>
                        <a href="tel:{{ $contact['phone_raw'] }}" class="reveal tile flex items-center gap-4"><span class="icon-box shrink-0"><x-ri name="lucide-phone" class="size-5" /></span><span><span class="block text-sm text-muted">Call us</span><span class="font-semibold text-navy-900">{{ $contact['phone'] }}</span></span></a>
                        @foreach ($contact['offices'] as $office)
                            <div class="reveal tile flex items-start gap-4"><span class="icon-box shrink-0"><x-ri name="lucide-map-pin" class="size-5" /></span><span><span class="block text-sm text-muted">{{ $office['label'] }}</span><span class="font-semibold text-navy-900">{{ $office['address'] }}</span></span></div>
                        @endforeach
                    </div>
                </article>

                {{-- Escalation --}}
                <article id="escalation" class="scroll-mt-28">
                    <h2 class="text-[1.75rem] font-bold text-navy-900">Escalation process</h2>
                    <ol class="mt-6 grid gap-4">
                        @foreach ([
                            ['Contact the Client Servicing Team', 'Write to '.$contact['support_email'].' or call '.$contact['phone'].' ('.$contact['support_hours'].') with your details and a description of the issue.'],
                            ['Escalate to the Principal Officer', 'If you do not receive a satisfactory response within 10 business days, write to '.config('site.founder.name').', Principal Officer, at '.$contact['support_email'].'. You can expect a reply within 10 business days.'],
                            ['Approach SEBI or the ODR portal', 'If you remain unsatisfied, you may lodge your complaint with SEBI through SCORES or through the Online Dispute Resolution (ODR) portal.'],
                        ] as [$heading, $body])
                            <li class="reveal tile flex gap-5">
                                <span class="grid size-11 shrink-0 place-items-center rounded-[14px] bg-navy-900 font-display t-h3 font-semibold text-white">{{ $loop->iteration }}</span>
                                <div><h3 class="t-h3 font-semibold text-navy-900">{{ $heading }}</h3><p class="mt-1 text-[0.95rem] leading-relaxed text-muted">{{ $body }}</p></div>
                            </li>
                        @endforeach
                    </ol>

                    <div class="reveal mt-8 overflow-hidden rounded-[var(--radius-card)] border border-line">
                        <table class="w-full text-left text-[0.95rem]">
                            <caption class="border-b border-line bg-paper px-5 py-3 text-left font-display font-semibold text-navy-900">Grievance redressal / escalation matrix</caption>
                            <thead class="border-b border-line text-sm text-muted"><tr><th class="px-5 py-3 font-semibold">Level</th><th class="px-5 py-3 font-semibold">Contact</th><th class="hidden px-5 py-3 font-semibold sm:table-cell">Hours</th></tr></thead>
                            <tbody class="divide-y divide-line">
                                <tr><td class="px-5 py-4 font-semibold text-navy-900">Customer Care / Compliance Team</td><td class="px-5 py-4 text-muted">NKFS Fin Vision Client Servicing<br>{{ $contact['phone'] }} &middot; {{ $contact['support_email'] }}</td><td class="hidden px-5 py-4 text-muted sm:table-cell">{{ $contact['support_hours'] }}</td></tr>
                                <tr><td class="px-5 py-4 font-semibold text-navy-900">Principal Officer / CEO</td><td class="px-5 py-4 text-muted">{{ config('site.founder.name') }}<br>{{ $contact['phone'] }} &middot; {{ $contact['support_email'] }}</td><td class="hidden px-5 py-4 text-muted sm:table-cell">Reply within 10 business days</td></tr>
                            </tbody>
                        </table>
                    </div>
                </article>

                {{-- SEBI --}}
                <article id="sebi" class="reveal scroll-mt-28 rounded-[var(--radius-card)] bg-paper p-7 sm:p-10">
                    <h2 class="text-[1.6rem] font-bold text-navy-900">Further redressal with SEBI / ODR portal</h2>
                    <p class="mt-4 leading-relaxed text-muted">You may lodge a complaint with SEBI on SCORES or at any SEBI office. The SCORES mobile app is also available on Google Play. Disputes may additionally be resolved through the Online Dispute Resolution portal, as set out in SEBI circular SEBI/HO/OIAE/OIAE_IAD-1/P/CIR/2023/131 dated July 31, 2023.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="https://scores.sebi.gov.in/scores-home" target="_blank" rel="noopener" class="btn-dark">SEBI SCORES <x-ri name="lucide-arrow-up-right" class="size-4" /></a>
                        <a href="https://smartodr.in/" target="_blank" rel="noopener" class="btn-outline">ODR Portal <x-ri name="lucide-arrow-up-right" class="size-4" /></a>
                    </div>
                </article>

                {{-- Terms --}}
                <article id="terms" class="scroll-mt-28">
                    <span class="kicker">Terms &amp; conditions</span>
                    <h2 class="mt-3 t-h2 font-bold text-navy-900">Terms &amp; conditions</h2>
                    <dl class="mt-8 divide-y divide-line border-y border-line">
                        @foreach ($terms as [$heading, $body])
                            <div class="reveal grid gap-2 py-6 sm:grid-cols-3 sm:gap-8">
                                <dt class="font-semibold text-navy-900">{{ $heading }}</dt>
                                <dd class="text-[0.95rem] leading-relaxed text-muted sm:col-span-2">{{ $body }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </article>

                <div class="reveal flex flex-col items-start justify-between gap-6 rounded-[var(--radius-card)] bg-navy-900 p-7 text-white sm:flex-row sm:items-center sm:p-10">
                    <div>
                        <h2 class="text-[1.5rem] font-bold">Your satisfaction is our priority</h2>
                        <p class="mt-2 text-white/70">We aim to resolve every concern quickly, fairly and transparently.</p>
                    </div>
                    <a href="{{ page_url('contact') }}" wire:navigate class="btn-primary shrink-0">Contact NKFS Fin Vision <x-ri name="lucide-arrow-right" class="size-4" /></a>
                </div>
            </div>
        </div>
    </section>
</div>
