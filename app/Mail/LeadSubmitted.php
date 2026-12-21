<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\PartnerRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Tells the site owner (config('site.contact_mail')) about a new website enquiry or partner request.
 */
class LeadSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry|PartnerRequest $lead) {}

    /**
     * Email the notification address, if one is set. A mail failure is logged, never shown
     * to the visitor: the lead is already saved and visible in the admin panel.
     */
    public static function notify(Enquiry|PartnerRequest $lead): void
    {
        $recipient = config('site.contact_mail');

        if (! $recipient) {
            return;
        }

        try {
            Mail::to($recipient)->send(new self($lead));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->heading().': '.$this->name(),
            replyTo: $this->lead->email ? [new Address($this->lead->email, $this->name())] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.lead-submitted',
            with: [
                'heading' => $this->heading(),
                'fields' => $this->fields(),
                'message' => $this->lead->message,
                'adminUrl' => route($this->lead instanceof Enquiry ? 'admin.enquiries' : 'admin.partners', ['view' => $this->lead->id]),
            ],
        );
    }

    protected function heading(): string
    {
        return $this->lead instanceof Enquiry ? 'New enquiry' : 'New partner request';
    }

    protected function name(): string
    {
        return $this->lead instanceof Enquiry
            ? trim($this->lead->first_name.' '.$this->lead->last_name)
            : $this->lead->name;
    }

    /**
     * @return array<string, string|null>
     */
    protected function fields(): array
    {
        $lead = $this->lead;

        return $lead instanceof Enquiry
            ? ['Name' => $this->name(), 'Mobile' => $lead->phone, 'Email' => $lead->email, 'Profile' => $lead->profile, 'Location' => $lead->location]
            : ['Name' => $this->name(), 'Mobile' => $lead->phone, 'Email' => $lead->email, 'Company' => $lead->company];
    }
}
