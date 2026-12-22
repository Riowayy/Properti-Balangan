<?php

namespace App\Support;

class AdminWhatsapp
{
    public static function url(string $message): ?string
    {
        $number = (string) config('services.admin_whatsapp_number');

        return preg_match('/^[1-9][0-9]{7,14}$/D', $number)
            ? 'https://wa.me/'.$number.'?text='.rawurlencode($message)
            : null;
    }
}
