@php
    // Each answer scores 0 (needs attention), 1 (getting there) or 2 (healthy).
    $questions = [
        ['How liquid are your savings? Could you withdraw ₹1 lakh within 2 hours in an emergency?', [
            'No, I might have to borrow.',
            'I have liquid money but not sure whether it will be enough.',
            'Yes, I have sufficient liquid savings to handle any emergency & can be accessed easily.',
        ]],
        ['Do you have an emergency fund that covers at least 6 months of household expenses?', [
            'No emergency fund yet.',
            'Yes, but it covers less than 6 months.',
            'Yes, 6 months or more, kept separately.',
        ]],
        ['Is your life cover at least 10 times your annual income?', [
            'I don\'t have life insurance, or I\'m not sure.',
            'I have some cover, but less than 10 times my income.',
            'Yes, I have adequate term cover.',
        ]],
        ['Does your family have health insurance of its own, separate from any employer cover?', [
            'No, we rely on employer cover or have none.',
            'Yes, but the sum insured may be low.',
            'Yes, with adequate cover for the whole family.',
        ]],
        ['What share of your monthly income goes towards loan EMIs?', [
            'More than 50%.',
            'Between 30% and 50%.',
            'Less than 30%, or no loans.',
        ]],
        ['Do you invest a fixed amount every month (for example through a SIP)?', [
            'No, I invest only occasionally or not at all.',
            'Yes, but it is less than 10% of my income.',
            'Yes, 10% or more of my income, automatically.',
        ]],
        ['Have you written down your financial goals with target amounts and dates?', [
            'No, not really.',
            'I have goals in mind but nothing written.',
            'Yes, each goal has an amount, date and plan.',
        ]],
        ['Have you started planning for retirement beyond PF / EPF?', [
            'Not yet.',
            'I have started, but I don\'t know if it is enough.',
            'Yes, I know my target corpus and I\'m on track.',
        ]],
        ['Have you made a will and checked the nominations on all your accounts and policies?', [
            'Neither.',
            'Nominations only.',
            'Yes, both are done and up to date.',
        ]],
        ['How often do you review your investments and insurance?', [
            'Rarely or never.',
            'Once every few years.',
            'At least once a year.',
        ]],
    ];
@endphp

<div>
    <x-page-hero eyebrow="About NKFS FinVision" title="Financial Health Quiz" crumb="Financial Health Quiz">
        Ten quick questions to check how prepared you are. It takes about two minutes, and your answers stay in your browser.
    </x-page-hero>

    <section class="py-14 sm:py-20 lg:py-24">
        <div x-data="quiz({{ count($questions) }})" class="container-x grid gap-12 lg:grid-cols-12">
            {{-- Questions --}}
            <div class="lg:col-span-8">
                <div x-show="! done" class="panel-raised overflow-hidden">
                    <div class="border-b border-line p-6 sm:px-8">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-mono font-medium text-teal-600">Question <span x-text="step + 1"></span> of {{ count($questions) }}</span>
                            <span class="text-muted"><span x-text="answered()"></span> answered</span>
                        </div>
                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-paper">
                            <div class="h-full rounded-full bg-teal-500 transition-[width] duration-300" :style="`width: ${((step + 1) / total) * 100}%`"></div>
                        </div>
                    </div>

                    @foreach ($questions as $q => [$question, $options])
                        <fieldset x-show="step === {{ $q }}" @if ($q > 0) x-cloak @endif class="p-6 sm:p-8">
                            <legend class="sr-only">Question {{ $q + 1 }}</legend>
                            <h2 class="font-display text-[1.35rem] leading-snug font-semibold text-navy-900 sm:text-[1.5rem]">{{ $question }}</h2>
                            <div class="mt-7 grid gap-3">
                                @foreach ($options as $score => $option)
                                    <label class="choice flex-row items-center">
                                        <input type="radio" name="q{{ $q }}" value="{{ $score }}" x-model.number="answers[{{ $q }}]" x-on:change="autoNext()" class="size-4 accent-teal-500">
                                        <span class="text-[0.95rem] font-medium text-navy-900">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    <div class="flex items-center justify-between gap-3 border-t border-line bg-paper p-6 sm:px-8">
                        <button type="button" x-on:click="step--" :disabled="step === 0" class="btn-outline !px-4 disabled:pointer-events-none disabled:opacity-40"><x-ri name="lucide-arrow-left" class="size-4" /> Back</button>
                        <button type="button" x-show="step < total - 1" x-on:click="step++" :disabled="answers[step] === null" class="btn-dark disabled:pointer-events-none disabled:opacity-40">Next <x-ri name="lucide-arrow-right" class="size-4" /></button>
                        <button type="button" x-show="step === total - 1" x-cloak x-on:click="done = true; $el.closest('section').scrollIntoView({ behavior: 'smooth' })" :disabled="answered() < total" class="btn-primary disabled:pointer-events-none disabled:opacity-40">See my result <x-ri name="lucide-arrow-right" class="size-4" /></button>
                    </div>
                </div>

                {{-- Result --}}
                <div x-show="done" x-cloak class="panel-raised overflow-hidden">
                    <div class="grid items-center gap-8 p-6 sm:grid-cols-[auto_1fr] sm:p-10">
                        <div class="relative mx-auto size-40">
                            <svg viewBox="0 0 120 120" class="size-full -rotate-90" aria-hidden="true">
                                <circle cx="60" cy="60" r="50" fill="none" stroke="var(--color-paper)" stroke-width="12" />
                                <circle cx="60" cy="60" r="50" fill="none" :stroke="band().color" stroke-width="12" stroke-linecap="round" :stroke-dasharray="`${percent() * 3.1416} 314.16`" />
                            </svg>
                            <div class="absolute inset-0 grid place-content-center text-center">
                                <span class="font-display text-[2.2rem] leading-none font-bold text-navy-900" x-text="percent() + '%'"></span>
                                <span class="mt-1 text-xs text-muted">health score</span>
                            </div>
                        </div>
                        <div>
                            <span class="kicker" x-text="band().label"></span>
                            <h2 class="mt-2 text-[1.6rem] leading-tight font-bold text-navy-900" x-text="band().title"></h2>
                            <p class="mt-3 leading-relaxed text-muted" x-text="band().text"></p>
                        </div>
                    </div>

                    <div x-show="weak().length" class="border-t border-line p-6 sm:p-10">
                        <h3 class="t-h3 font-semibold text-navy-900">Areas to work on</h3>
                        <ul class="mt-4 grid gap-2.5">
                            <template x-for="item in weak()" :key="item">
                                <li class="flex items-start gap-3 rounded-[14px] bg-paper px-4 py-3 text-[0.95rem] text-navy-900"><x-ri name="lucide-triangle-alert" class="mt-0.5 size-4 shrink-0 text-amber-600" /><span x-text="item"></span></li>
                            </template>
                        </ul>
                    </div>

                    <div class="flex flex-col gap-3 border-t border-line bg-paper p-6 sm:flex-row sm:items-center sm:justify-between sm:px-10">
                        <button type="button" x-on:click="reset()" class="link-arrow"><x-ri name="lucide-arrow-left" class="size-4" /> Retake quiz</button>
                        <a href="{{ page_url('contact') }}" x-on:click.prevent="$dispatch('open-enquiry')" class="btn-primary">Discuss my result for free <x-ri name="lucide-arrow-right" class="size-4" /></a>
                    </div>
                </div>
            </div>

            {{-- Side --}}
            <aside class="space-y-5 lg:col-span-4">
                <div class="rounded-[var(--radius-card)] bg-navy-900 p-7 text-white">
                    <span class="grid size-12 place-items-center rounded-[14px] bg-teal-500"><x-ri name="lucide-target" class="size-6" /></span>
                    <h2 class="mt-6 t-h3 font-semibold">What the quiz checks</h2>
                    <ul class="mt-4 space-y-2.5 text-[0.95rem] text-white/80">
                        @foreach (['Liquidity & emergency fund', 'Life & health protection', 'Debt load', 'Saving & investing habits', 'Goals & retirement', 'Estate readiness'] as $item)
                            <li class="flex items-center gap-2.5"><x-ri name="lucide-check" class="size-4 text-teal-400" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <p class="flex items-start gap-2.5 rounded-[14px] bg-paper px-4 py-3 text-sm text-muted"><x-ri name="lucide-info" class="mt-0.5 size-4 shrink-0 text-slate-brand" /> This quiz is a general self-check, not financial advice. For a personalised review, book a free one-hour consultation.</p>
            </aside>
        </div>
    </section>

    <x-cta />
</div>
