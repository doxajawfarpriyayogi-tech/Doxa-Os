<?php

namespace App\Contracts;

interface NotificationGatewayInterface
{
    public function sendWhatsApp(string $phone, string $templateOrMessage, array $parameters = []): bool;
    public function sendPushNotification(string $fcmToken, string $title, string $body, array $data = []): bool;
    public function sendEmail(string $recipientEmail, string $subject, string $htmlBody): bool;
}
