<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PromotionSubmission extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $data;
    public $subject;

    public function __construct(array $data, string $subject = 'New Promotion Lead')
    {
        $this->data = $data;
        $this->subject = $subject;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.promotion-submission',
            with: [
                'data' => $this->data,
            ],
        );
    }

    // Add a classic build() method for compatibility with older Laravel versions
    public function build()
    {
        Log::info('Building PromotionSubmission mailable', [
            'subject' => $this->subject,
            'data_keys' => array_keys($this->data),
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'scheme' => config('mail.mailers.smtp.scheme'),
            'from' => config('mail.from.address'),
        ]);
        return $this->subject($this->subject)
                    ->view('emails.promotion-submission')
                    ->with([
                        'data' => $this->data,
                    ]);
    }

    public function attachments(): array
    {
        return [];
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('PromotionSubmission failed', [
            'error' => $exception->getMessage(),
            'trace' => config('app.debug') ? $exception->getTraceAsString() : null,
            'data_keys' => array_keys($this->data),
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'scheme' => config('mail.mailers.smtp.scheme'),
        ]);
    }
}
