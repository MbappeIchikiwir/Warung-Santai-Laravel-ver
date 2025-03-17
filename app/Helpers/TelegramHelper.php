<?php

namespace App\Helpers;

class TelegramHelper
{
    public static function sendMessage($message)
    {
        // $token = env('TELEGRAM_BOT_TOKEN');
        // $chatId = env('TELEGRAM_CHAT_ID');
        $token = '6233432746:AAHuKCrZx10UoLHmUGG8YF2bfFjtM381jFU';
        $chatId = '@notifappbysiapsoft';
        $url = "https://api.telegram.org/bot{$token}/sendMessage";
        $mymsg = "saecoffe -> " . $message;
        $params = [
            'chat_id' => $chatId,
            'text' => $mymsg
        ];
        // $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, $url);
        // curl_setopt($ch, CURLOPT_POST, 1);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // $result = curl_exec($ch);
        // curl_close($ch);
        // Menyiapkan URL dengan query string
        $url .= '?' . http_build_query($params);

        // Mengirim request menggunakan file_get_contents
        $result = file_get_contents($url);
        return $result;
    }
}
