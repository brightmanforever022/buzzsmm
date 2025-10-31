<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\SendMails;
use Illuminate\Support\Facades\Redis;

class EmailService
{
    public function sendEmail(array $data, array $smtpConfig): void
    {
        $this->configureSMTP($smtpConfig);

        Mail::to($data['email_to'])->queue(new SendMails($data, $smtpConfig));
    }

    public function sendMultipleEmails(array $data, array $smtpConfig): void
    {
        $this->configureSMTP($smtpConfig);

        $batchSize = 10;
        $emailBatches = array_chunk($data['email_recipients'], $batchSize);

        foreach ($emailBatches as $batch) {
            foreach ($batch as $recipient) {
                $personalizedData = $data;
                $personalizedData['email_to'] = $recipient;
                Mail::to($recipient)->queue(new SendMails($personalizedData));
            }
        }
    }

    private function configureSMTP(array $smtpConfig): void
    {
        config([
            'mail.mailers.smtp.host' => $smtpConfig['host'],
            'mail.mailers.smtp.port' => $smtpConfig['port'],
            'mail.mailers.smtp.username' => $smtpConfig['username'],
            'mail.mailers.smtp.password' => $smtpConfig['password'],
            'mail.mailers.smtp.encryption' => $smtpConfig['encryption'],
        ]);
    }
}
