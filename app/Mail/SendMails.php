<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMails extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private array $data;
    private array $smtpConfig;

    public $timeout = 60;
    public $tries = 3;

    /**
     * Create a new message instance.
     *
     * @param  array  $data
     * @param  array  $smtpConfig
     */
    public function __construct(array $data, array $smtpConfig = [])
    {
        $this->data = $data;
        $this->smtpConfig = $smtpConfig;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        // Apply SMTP configuration at the time of build (queue-safe)
        if (!empty($this->smtpConfig)) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $this->smtpConfig['host'],
                'mail.mailers.smtp.port' => $this->smtpConfig['port'],
                'mail.mailers.smtp.username' => $this->smtpConfig['username'],
                'mail.mailers.smtp.password' => $this->smtpConfig['password'],
                'mail.mailers.smtp.encryption' => $this->smtpConfig['encryption'],
                'mail.from.address' => $this->data['from_email'],
                'mail.from.name' => $this->data['from_name'],
            ]);
        }

        return $this->view('mail.' . $this->data['email_template'])
            ->with(['content' => $this->data['content']])
            ->subject($this->data['subject'])
            ->from($this->data['from_email'], $this->data['from_name'])
            ->replyTo($this->data['reply_to_email'], $this->data['reply_to_name']);
    }
}
   