<?php

namespace App\Services;

class NotificationService
{
    public function send($user, $message)
    {
        return "Mensagem enviada para a professora: {$user}: {$message}";
    }
}
