<?php

namespace App\Console\Commands;

use App\Mail\PasswordResetOtpMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMailCommand extends Command
{
    protected $signature = 'mail:test {email? : The recipient email address}';
    protected $description = 'Test the SMTP / Mail configuration by sending a test OTP email';

    public function handle(): int
    {
        $email = $this->argument('email') ?? 'swethamary22022005@gmail.com';
        
        $this->info("📧 Testing Mail Configuration...");
        $this->table(
            ['Configuration Key', 'Value'],
            [
                ['MAIL_MAILER', config('mail.default')],
                ['MAIL_HOST', config('mail.mailers.smtp.host') ?? 'N/A'],
                ['MAIL_PORT', config('mail.mailers.smtp.port') ?? 'N/A'],
                ['MAIL_ENCRYPTION', config('mail.mailers.smtp.encryption') ?? 'N/A'],
                ['MAIL_USERNAME', config('mail.mailers.smtp.username') ? '******' : '(Empty)'],
                ['MAIL_FROM_ADDRESS', config('mail.from.address')],
                ['MAIL_FROM_NAME', config('mail.from.name')],
                ['RECIPIENT', $email],
            ]
        );

        if (config('mail.default') === 'log') {
            $this->warn("⚠️  Current mail driver is set to 'log' (MAIL_MAILER=log in .env).");
            $this->warn("Emails will NOT be sent to actual inboxes; they are written to storage/logs/laravel.log.");
            $this->info("To send real emails, set MAIL_MAILER=smtp with valid Gmail or SMTP credentials in .env.");
        }

        $this->info("Attempting to send test OTP email to {$email}...");

        try {
            $testOtp = (string) rand(100000, 999999);
            Mail::to($email)->send(new PasswordResetOtpMail($testOtp, 'Test User'));
            
            $this->info("✅ Email successfully processed!");
            if (config('mail.default') === 'log') {
                $this->info("Check the bottom of storage/logs/laravel.log to see the rendered email content.");
            } else {
                $this->info("Check your inbox ({$email}) or spam folder for the OTP email.");
            }
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("❌ Failed to send email!");
            $this->error("Error: " . $e->getMessage());
            return self::FAILURE;
        }
    }
}
