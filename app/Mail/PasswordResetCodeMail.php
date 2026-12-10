<?php

namespace App\Mail;

use App\Models\User;
use App\Services\PasswordResetService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $otpCode,
        public string $resetUrl,
        public string $mailLocale = 'km'
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->mailLocale === 'km'
            ? 'លេខកូដកំណត់ពាក្យសម្ងាត់ថ្មី - E-Library'
            : 'Password Reset Verification Code - E-Library';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset-code',
            with: [
                'user' => $this->user,
                'otpCode' => $this->otpCode,
                'resetUrl' => $this->resetUrl,
                'mailLocale' => $this->mailLocale,
                'expiryMinutes' => PasswordResetService::EXPIRY_MINUTES,
            ],
        );
    }
}
