<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class FonnteService {
    public static function sendMessage(string $target, string $message) {
        $token = env('FONNTE_API_KEY');
        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);

        return $response->json();
    }
}