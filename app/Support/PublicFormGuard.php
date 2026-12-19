<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class PublicFormGuard
{
    /**
     * Buat tantangan hitungan sederhana + token waktu terenkripsi di session.
     */
    public static function issueChallenge(string $scope): array
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        $issuedAt = time();

        session([
            "form_guard.{$scope}.answer" => (string) ($a + $b),
            "form_guard.{$scope}.issued_at" => $issuedAt,
        ]);

        return [
            'question' => "{$a} + {$b}",
            'started_at' => Crypt::encryptString((string) $issuedAt),
        ];
    }

    /**
     * Cek batas pengiriman sukses per browser/IP (tidak menghitung salah ketik validasi).
     */
    public static function checkSubmissionLimit(Request $request, string $scope, int $maxSuccess = 3): ?string
    {
        $key = self::rateLimitKey($request, $scope);
        if (RateLimiter::tooManyAttempts($key, $maxSuccess)) {
            $seconds = RateLimiter::availableIn($key);
            $waitText = $seconds >= 60
                ? (ceil($seconds / 60) . ' menit')
                : ($seconds . ' detik');
            return "Anda sudah beberapa kali mengirim formulir ini. Mohon tunggu sekitar {$waitText} sebelum mengirim lagi.";
        }

        return null;
    }

    /**
     * Catat pengiriman yang berhasil agar spam berulang dibatasi.
     */
    public static function recordSubmission(Request $request, string $scope, int $decaySeconds = 600): void
    {
        RateLimiter::hit(self::rateLimitKey($request, $scope), $decaySeconds);
    }

    private static function rateLimitKey(Request $request, string $scope): string
    {
        $sessionId = $request->hasSession() ? $request->session()->getId() : '';
        return "public-form:{$scope}:" . sha1($request->ip() . '|' . $sessionId);
    }

    /**
     * Verifikasi honeypot, durasi pengisian minimum, dan jawaban captcha session.
     * Mengembalikan null jika lolos, atau pesan error (Bahasa Indonesia) jika ditolak.
     */
    public static function verifySubmission(Request $request, string $scope, int $minSeconds = 4): ?string
    {
        // 1. Honeypot: kolom jebakan tersembunyi tidak boleh diisi oleh manusia
        if (trim((string) $request->input('website_url', '')) !== '') {
            Log::warning("PublicFormGuard[{$scope}]: Honeypot triggered", [
                'ip' => $request->ip(),
                'ua' => substr((string) $request->userAgent(), 0, 180),
            ]);
            return 'Pengiriman terdeteksi tidak valid. Silakan muat ulang halaman dan coba lagi.';
        }

        // 2. Cek durasi pengisian (tolak bot yang submit instan < $minSeconds detik atau form kedaluwarsa > 6 jam)
        $issuedAt = null;
        $rawToken = $request->input('_form_started_at');
        if (is_string($rawToken) && $rawToken !== '') {
            try {
                $decrypted = Crypt::decryptString($rawToken);
                if (ctype_digit($decrypted)) {
                    $issuedAt = (int) $decrypted;
                }
            } catch (\Throwable $e) {
                $issuedAt = null;
            }
        }
        if ($issuedAt === null) {
            $sessionIssued = session("form_guard.{$scope}.issued_at");
            if (is_numeric($sessionIssued)) {
                $issuedAt = (int) $sessionIssued;
            }
        }

        $now = time();
        if ($issuedAt === null || ($now - $issuedAt) < $minSeconds || ($now - $issuedAt) > 21600) {
            Log::warning("PublicFormGuard[{$scope}]: Timing check failed", [
                'ip' => $request->ip(),
                'elapsed' => $issuedAt ? ($now - $issuedAt) : null,
            ]);
            return 'Formulir dikirim terlalu cepat atau sesi sudah kedaluwarsa. Mohon tunggu beberapa detik lalu kirim ulang.';
        }

        // 3. Verifikasi hitungan sederhana berbasis session (sekali pakai agar tidak bisa di-replay)
        $expected = (string) session("form_guard.{$scope}.answer", '');
        $provided = trim((string) $request->input('captcha_answer', ''));

        // Hapus jawaban lama supaya token tidak bisa dipakai ulang
        session()->forget(["form_guard.{$scope}.answer", "form_guard.{$scope}.issued_at"]);

        if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
            return 'Jawaban verifikasi keamanan kurang tepat. Silakan isi hasil penjumlahan yang benar.';
        }

        return null;
    }

    /**
     * Deteksi URL / link spam (http, https, www, HTML anchor, BBCode, atau shortlink umum).
     */
    public static function containsSpamLink(?string $text): bool
    {
        if ($text === null || trim($text) === '') {
            return false;
        }

        return (bool) preg_match(
            '/(https?:\/\/|www\.|<a\s+href|\[url=|bit\.ly|tinyurl\.com|t\.me\/|wa\.me\/|\b[a-z0-9-]+\.(ru|xyz|top|click|site|online|shop|vip)\b)/i',
            $text
        );
    }

    /**
     * Validasi format nomor HP / WhatsApp Indonesia (08..., 628..., atau +628..., total 10–15 digit).
     */
    public static function isValidIndonesianPhone(?string $phone): bool
    {
        if ($phone === null) {
            return false;
        }

        $clean = preg_replace('/[\s\-\.\(\)]+/', '', trim($phone));
        return (bool) preg_match('/^(\+62|62|0)8[1-9][0-9]{6,11}$/', $clean);
    }
}
