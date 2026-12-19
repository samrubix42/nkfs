<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h2 class="font-display text-[1.5rem] font-bold text-navy-900">{{ $greeting }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h2>
            <p class="mt-1 text-sm text-muted">Here is what is happening with your website leads.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.export', 'enquiries') }}" class="a-btn-ghost"><i class="ri-download-2-line"></i> Export CSV</a>
            <a href="{{ route('admin.enquiries', ['status' => 'new']) }}" wire:navigate class="a-btn-primary"><i class="ri-inbox-line"></i> Review new</a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as [$label, $value, $icon, $hint])
            <div class="a-card p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-muted">{{ $label }}</p>
                    <span class="grid size-9 place-items-center rounded-[10px] bg-[#f2f4f6] text-navy-900"><i class="{{ $icon }}"></i></span>
                </div>
                <p class="mt-3 font-display text-[2rem] leading-none font-bold text-navy-900 tabular-nums">{{ number_format($value) }}</p>
                @if ($hint)
                    <p class="mt-2 text-xs text-muted">{{ $hint }}</p>
                @endif
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        {{-- Chart --}}
        <div class="a-card p-5 sm:p-6 xl:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-display font-semibold text-navy-900">Enquiries, last 14 days</h3>
                    <p class="mt-0.5 text-xs text-muted">{{ $chart->sum('count') }} total in this period</p>
                </div>
            </div>
            <div class="mt-6 flex h-48 items-end gap-1.5 sm:gap-2.5" role="img" aria-label="Bar chart of daily enquiries for the last 14 days">
                @foreach ($chart as $day)
                    <div class="group relative flex h-full flex-1 flex-col justify-end">
                        <div class="pointer-events-none absolute -top-1 left-1/2 z-10 -translate-x-1/2 -translate-y-full rounded-[6px] bg-navy-900 px-2 py-1 text-[0.7rem] font-semibold whitespace-nowrap text-white opacity-0 transition-opacity group-hover:opacity-100">
                            {{ $day['count'] }} &middot; {{ $day['date']->format('j M') }}
                        </div>
                        <div @class(['w-full rounded-t-[5px] transition-colors', 'bg-teal-500 group-hover:bg-teal-600' => $day['count'] > 0, 'bg-[#eef1f3]' => $day['count'] === 0])
                             style="height: {{ $day['count'] > 0 ? max(6, ($day['count'] / $chartMax) * 100) : 3 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-1.5 text-center text-[0.65rem] text-muted sm:gap-2.5">
                @foreach ($chart as $day)
                    <span class="flex-1 {{ $loop->index % 2 ? 'hidden sm:block' : '' }}">{{ $day['date']->format('j') }}</span>
                @endforeach
            </div>
        </div>

        {{-- Breakdown --}}
        <div class="a-card p-5 sm:p-6">
            <h3 class="font-display font-semibold text-navy-900">Pipeline</h3>
            @php $total = max(1, $byStatus->sum(fn ($s) => $s[1])); @endphp
            <div class="mt-5 flex h-2.5 overflow-hidden rounded-full bg-[#eef1f3]">
                @foreach ($byStatus as [$label, $count, $key])
                    @if ($count)
                        <div class="status-{{ $key }} h-full !bg-current" style="width: {{ $count / $total * 100 }}%"></div>
                    @endif
                @endforeach
            </div>
            <ul class="mt-5 space-y-3">
                @foreach ($byStatus as [$label, $count, $key])
                    <li>
                        <a href="{{ route('admin.enquiries', ['status' => $key]) }}" wire:navigate class="flex items-center justify-between text-sm hover:underline">
                            @include('partials.admin.status', ['status' => $key])
                            <span class="font-semibold text-navy-900 tabular-nums">{{ $count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            @if ($byProfile->isNotEmpty())
                <h3 class="mt-7 border-t border-line pt-5 font-display font-semibold text-navy-900">By profile</h3>
                <ul class="mt-4 space-y-3">
                    @foreach ($byProfile as $profile => $count)
                        <li>
                            <div class="flex justify-between gap-3 text-sm"><span class="truncate text-navy-900">{{ \Illuminate\Support\Str::before($profile, ' (') }}</span><span class="font-semibold tabular-nums">{{ $count }}</span></div>
                            <div class="mt-1.5 h-1.5 rounded-full bg-[#eef1f3]"><div class="h-full rounded-full bg-navy-900" style="width: {{ $count / $byProfile->max() * 100 }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        {{-- Recent enquiries --}}
        <div class="a-card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between border-b border-line px-5 py-4 sm:px-6">
                <h3 class="font-display font-semibold text-navy-900">Recent enquiries</h3>
                <a href="{{ route('admin.enquiries') }}" wire:navigate class="text-sm font-semibold text-teal-600 hover:underline">View all</a>
            </div>
            @if ($recent->isEmpty())
                <div class="px-6 py-14 text-center text-sm text-muted"><i class="ri-inbox-line text-2xl text-slate-brand"></i><p class="mt-2">No enquiries yet.</p></div>
            @else
                <ul class="divide-y divide-line">
                    @foreach ($recent as $e)
                        <li>
                            <a href="{{ route('admin.enquiries', ['view' => $e->id]) }}" wire:navigate class="flex items-center gap-4 px-5 py-3.5 transition-colors hover:bg-[#fafbfc] sm:px-6">
                                <span class="grid size-9 shrink-0 place-items-center rounded-[10px] bg-[#f2f4f6] font-display text-sm font-semibold text-navy-900">{{ strtoupper(substr($e->first_name, 0, 1)) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-navy-900">{{ trim($e->first_name.' '.$e->last_name) }}</p>
                                    <p class="truncate text-xs text-muted">{{ $e->phone }} &middot; {{ $e->profile ?? 'Profile not given' }}</p>
                                </div>
                                <div class="hidden sm:block">@include('partials.admin.status', ['status' => $e->status])</div>
                                <span class="w-20 shrink-0 text-right text-xs text-muted">{{ $e->created_at->diffForHumans(short: true) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Partners --}}
        <div class="a-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-line px-5 py-4 sm:px-6">
                <h3 class="font-display font-semibold text-navy-900">Partner requests</h3>
                <a href="{{ route('admin.partners') }}" wire:navigate class="text-sm font-semibold text-teal-600 hover:underline">View all</a>
            </div>
            @if ($recentPartners->isEmpty())
                <div class="px-6 py-14 text-center text-sm text-muted"><i class="ri-shake-hands-line text-2xl text-slate-brand"></i><p class="mt-2">No partner requests yet.</p></div>
            @else
                <ul class="divide-y divide-line">
                    @foreach ($recentPartners as $p)
                        <li>
                            <a href="{{ route('admin.partners', ['view' => $p->id]) }}" wire:navigate class="block px-5 py-3.5 transition-colors hover:bg-[#fafbfc] sm:px-6">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="truncate text-sm font-semibold text-navy-900">{{ $p->name }}</p>
                                    <span class="shrink-0 text-xs text-muted">{{ $p->created_at->diffForHumans(short: true) }}</span>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-muted">{{ $p->company ?: $p->email }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
