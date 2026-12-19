<span class="status-{{ $status }} inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset">
    <span class="size-1.5 rounded-full bg-current"></span>{{ \App\Models\Enquiry::STATUSES[$status] ?? ucfirst($status) }}
</span>
