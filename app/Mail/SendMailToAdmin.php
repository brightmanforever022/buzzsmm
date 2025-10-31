<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMailToAdmin extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private array $data;

    public $timeout = 60;
    public $tries = 3;

    /**
     * Create a new message instance.
     *
     * @param array $data
     * @param array $smtpConfig
     */
    public function __construct(array $data, array $smtpConfig = [])
    {
        $this->data = $data;

        if (!empty($smtpConfig)) {
            config([
                'mail.mailers.smtp.host' => $smtpConfig['host'],
                'mail.mailers.smtp.port' => $smtpConfig['port'],
                'mail.mailers.smtp.username' => $smtpConfig['username'],
                'mail.mailers.smtp.password' => $smtpConfig['password'],
                'mail.mailers.smtp.encryption' => $smtpConfig['encryption'],
            ]);
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->data['from_email'], $this->data['from_name']),
            replyTo: [
                new Address($this->data['reply_to_email'], $this->data['reply_to_name']),
            ],
            subject: $this->data['subject'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.' . $this->data['email_template'],
            with: ['content' => $this->data['content']],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
