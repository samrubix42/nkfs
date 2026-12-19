<div>
    @include('partials.admin.lead-toolbar', ['heading' => 'Enquiries', 'sub' => 'Free counselling and contact form submissions.', 'export' => 'enquiries', 'placeholder' => 'Search name, email, phone, location'])

    <div class="a-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px]">
                <thead class="border-b border-line bg-[#fafbfc]">
                    <tr>
                        <th class="a-th">Name</th>
                        <th class="a-th">Contact</th>
                        <th class="a-th">Profile</th>
                        <th class="a-th">Status</th>
                        <th class="a-th">Received</th>
                        <th class="a-th"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($rows as $row)
                        <tr wire:key="enquiry-{{ $row->id }}" wire:click="open({{ $row->id }})" @class(['cursor-pointer transition-colors hover:bg-[#fafbfc]', 'bg-teal-50/40' => $viewing === $row->id])>
                            <td class="a-td">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-[9px] bg-[#f2f4f6] font-display text-xs font-semibold text-navy-900">{{ strtoupper(substr($row->first_name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-navy-900">{{ trim($row->first_name.' '.$row->last_name) }}</p>
                                        @if ($row->location)<p class="truncate text-xs text-muted">{{ $row->location }}</p>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="a-td">
                                <p class="text-navy-900">{{ $row->phone }}</p>
                                <p class="max-w-[220px] truncate text-xs text-muted">{{ $row->email }}</p>
                            </td>
                            <td class="a-td text-muted">{{ $row->profile ? \Illuminate\Support\Str::before($row->profile, ' (') : '—' }}</td>
                            <td class="a-td">@include('partials.admin.status', ['status' => $row->status])</td>
                            <td class="a-td whitespace-nowrap text-muted" title="{{ $row->created_at->format('j M Y, g:i A') }}">{{ $row->created_at->format('j M Y') }}</td>
                            <td class="a-td text-right"><i class="ri-arrow-right-s-line text-lg text-slate-brand"></i></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">@include('partials.admin.empty', ['icon' => 'ri-inbox-line', 'text' => $search || $status ? 'No enquiries match your filters.' : 'No enquiries yet. They will appear here as soon as visitors submit the form.'])</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rows->hasPages())
            <div class="border-t border-line px-4 py-3">{{ $rows->links() }}</div>
        @endif
    </div>

    {{-- Detail drawer --}}
    @if ($record)
        @php
            $fields = [
                ['ri-phone-line', 'Phone', $record->phone, 'tel:'.$record->phone],
                ['ri-mail-line', 'Email', $record->email, 'mailto:'.$record->email],
                ['ri-user-line', 'Profile', $record->profile, null],
                ['ri-map-pin-line', 'Location', $record->location, null],
                ['ri-time-line', 'Received', $record->created_at->format('j M Y, g:i A'), null],
            ];
        @endphp
        @include('partials.admin.drawer', [
            'title' => trim($record->first_name.' '.$record->last_name),
            'fields' => $fields,
            'message' => $record->message,
            'whatsapp' => preg_replace('/\D/', '', $record->phone),
        ])
    @endif
</div>
