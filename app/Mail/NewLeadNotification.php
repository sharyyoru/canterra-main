<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewLeadNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public array $lead
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $source = $this->lead['source'] ?? 'website';
        $sourceLabels = config('supabase.lead_sources', []);
        $sourceLabel = $sourceLabels[$source] ?? ucfirst($source);

        return new Envelope(
            subject: "[Canterra] New Lead from {$sourceLabel}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.leads.new',
            with: [
                'lead' => $this->lead,
                'sourceLabel' => config('supabase.lead_sources.' . ($this->lead['source'] ?? 'landing'), 'Website'),
            ],
        );
    }
}
