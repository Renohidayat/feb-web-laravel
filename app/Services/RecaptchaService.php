<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    protected string $secret;
    protected float  $threshold;

    public function __construct()
    {
        $this->secret    = config('services.recaptcha.secret');
        $this->threshold = (float) config('services.recaptcha.threshold', 0.5);
    }

    /**
     * Verifikasi token reCAPTCHA v3 dari Google.
     * Return true jika valid dan skor di atas threshold.
     */
    public function verify(string $token, string $action = ''): bool
    {
        if (empty($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => $this->secret,
                'response' => $token,
                'remoteip' => request()->ip(),
            ]);

            $data = $response->json();

            Log::info('reCAPTCHA result', [
                'success'  => $data['success']  ?? false,
                'score'    => $data['score']     ?? 0,
                'action'   => $data['action']    ?? '',
                'expected' => $action,
            ]);

            if (!($data['success'] ?? false)) {
                return false;
            }

            // Cek action jika diberikan
            if ($action && ($data['action'] ?? '') !== $action) {
                return false;
            }

            // Cek skor minimum
            return ($data['score'] ?? 0) >= $this->threshold;

        } catch (\Throwable $e) {
            Log::error('reCAPTCHA error: ' . $e->getMessage());
            return false;
        }
    }
}