<?php

use App\Models\Enquiry;
use App\Models\PartnerRequest;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::admin')] #[Title('Dashboard')] class extends Component
{
    public function with(): array
    {
        // Enquiries per day for the last 14 days (counted in PHP so it works on any database).
        $perDay = Enquiry::where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->get(['created_at'])
            ->countBy(fn (Enquiry $e) => $e->created_at->toDateString());

        $chart = collect(range(13, 0))->map(fn (int $daysAgo) => [
            'date' => $day = now()->subDays($daysAgo),
            'count' => $perDay[$day->toDateString()] ?? 0,
        ]);

        $thisWeek = Enquiry::where('created_at', '>=', now()->subDays(7))->count();
        $lastWeek = Enquiry::whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();
        $statusCounts = Enquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'stats' => [
                ['Total enquiries', $statusCounts->sum(), 'ri-inbox-line', null],
                ['New enquiries', $statusCounts['new'] ?? 0, 'ri-notification-3-line', 'Awaiting first contact'],
                ['Last 7 days', $thisWeek, 'ri-calendar-line', $this->trend($thisWeek, $lastWeek)],
                ['Partner requests', PartnerRequest::count(), 'ri-shake-hands-line', PartnerRequest::where('status', 'new')->count().' new'],
            ],
            'chart' => $chart,
            'chartMax' => max(1, $chart->max('count')),
            'byStatus' => collect(Enquiry::STATUSES)->map(fn ($label, $key) => [$label, $statusCounts[$key] ?? 0, $key]),
            'byProfile' => Enquiry::whereNotNull('profile')->selectRaw('profile, count(*) as total')->groupBy('profile')->orderByDesc('total')->pluck('total', 'profile'),
            'recent' => Enquiry::latest()->limit(6)->get(),
            'recentPartners' => PartnerRequest::latest()->limit(4)->get(),
            'greeting' => match (true) {
                now()->hour < 12 => 'Good morning',
                now()->hour < 17 => 'Good afternoon',
                default => 'Good evening',
            },
        ];
    }

    protected function trend(int $now, int $before): string
    {
        if ($before === 0) {
            return $now > 0 ? 'Up from 0 last week' : 'No change on last week';
        }

        $pct = round((($now - $before) / $before) * 100);

        return ($pct >= 0 ? '+' : '').$pct.'% vs previous week';
    }
};
