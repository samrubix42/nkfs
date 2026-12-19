<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\PartnerRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CSV download of enquiries or partner requests for the admin panel.
 */
class ExportController extends Controller
{
    public function __invoke(string $type): StreamedResponse
    {
        [$query, $columns] = match ($type) {
            'enquiries' => [Enquiry::query(), ['id', 'first_name', 'last_name', 'email', 'phone', 'profile', 'location', 'message', 'status', 'notes', 'created_at']],
            'partners' => [PartnerRequest::query(), ['id', 'name', 'email', 'phone', 'company', 'message', 'status', 'notes', 'created_at']],
        };

        $filename = $type.'-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query, $columns) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns);
            $query->latest()->select($columns)->chunk(500, function ($rows) use ($out, $columns) {
                foreach ($rows as $row) {
                    fputcsv($out, array_map(fn ($c) => (string) $row->{$c}, $columns));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
