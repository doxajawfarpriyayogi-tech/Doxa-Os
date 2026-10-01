<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class PasswordResetOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp,
        public string $userName
    ) {}

    /**
     * Clear, clean subject line with OTP code to ensure instant inbox deliverability
     * and prevent Gmail conversation grouping.
     */
    public function envelope(): Envelope
    {
        $timeStr = now()->timezone('Asia/Kolkata')->format('h:i A');
        return new Envelope(
            subject: "Your Doxa OS Password Reset Code: {$this->otp} ({$timeStr})",
        );
    }

    /**
     * Get the message content definition with HTML view.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.password_reset_otp',
        );
    }

    /**
     * Clean headers to ensure standalone delivery.
     */
    public function headers(): Headers
    {
        return new Headers(
            text: [
                'X-Entity-Ref-ID' => 'doxa_' . $this->otp . '_' . time(),
            ],
        );
    }
}
