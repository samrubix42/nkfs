<div>
    @include('partials.admin.lead-toolbar', ['heading' => 'Partner requests', 'sub' => 'Applications from the Partner with Us page.', 'export' => 'partners', 'placeholder' => 'Search name, email, phone, company'])

    <div class="a-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px]">
                <thead class="border-b border-line bg-[#fafbfc]">
                    <tr>
                        <th class="a-th">Name</th>
                        <th class="a-th">Company</th>
                        <th class="a-th">Contact</th>
                        <th class="a-th">Status</th>
                        <th class="a-th">Received</th>
                        <th class="a-th"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($rows as $row)
                        <tr wire:key="partner-{{ $row->id }}" wire:click="open({{ $row->id }})" @class(['cursor-pointer transition-colors hover:bg-[#fafbfc]', 'bg-teal-50/40' => $viewing === $row->id])>
                            <td class="a-td">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-[9px] bg-[#f2f4f6] font-display text-xs font-semibold text-navy-900">{{ strtoupper(substr($row->name, 0, 1)) }}</span>
                                    <p class="truncate font-semibold text-navy-900">{{ $row->name }}</p>
                                </div>
                            </td>
                            <td class="a-td text-muted">{{ $row->company ?: '—' }}</td>
                            <td class="a-td">
                                <p class="text-navy-900">{{ $row->phone }}</p>
                                <p class="max-w-[220px] truncate text-xs text-muted">{{ $row->email }}</p>
                            </td>
                            <td class="a-td">@include('partials.admin.status', ['status' => $row->status])</td>
                            <td class="a-td whitespace-nowrap text-muted" title="{{ $row->created_at->format('j M Y, g:i A') }}">{{ $row->created_at->format('j M Y') }}</td>
                            <td class="a-td text-right"><i class="ri-arrow-right-s-line text-lg text-slate-brand"></i></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">@include('partials.admin.empty', ['icon' => 'ri-shake-hands-line', 'text' => $search || $status ? 'No partner requests match your filters.' : 'No partner requests yet.'])</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rows->hasPages())
            <div class="border-t border-line px-4 py-3">{{ $rows->links() }}</div>
        @endif
    </div>

    @if ($record)
        @include('partials.admin.drawer', [
            'title' => $record->name,
            'fields' => [
                ['ri-building-line', 'Company', $record->company, null],
                ['ri-phone-line', 'Phone', $record->phone, 'tel:'.$record->phone],
                ['ri-mail-line', 'Email', $record->email, 'mailto:'.$record->email],
                ['ri-time-line', 'Received', $record->created_at->format('j M Y, g:i A'), null],
            ],
            'message' => $record->message,
            'whatsapp' => preg_replace('/\D/', '', $record->phone),
        ])
    @endif
</div>
