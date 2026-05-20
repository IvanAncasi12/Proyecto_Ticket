<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CentrifugoService
{
    public function publicar(string $canal, array $datos): void
    {
        try {
            Http::withHeaders([
                'Authorization' => 'apikey ' . env('CENTRIFUGO_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post(env('CENTRIFUGO_URL'), [
                'method' => 'publish',
                'params' => [
                    'channel' => $canal,
                    'data' => $datos,
                ],
            ]);
        } catch (\Throwable $e) {
            logger()->error('Error publicando en Centrifugo: ' . $e->getMessage());
        }
    }
}