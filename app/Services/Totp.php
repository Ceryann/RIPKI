<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Implementasi TOTP (RFC 6238) yang kompatibel dengan Google Authenticator:
 * HMAC-SHA1, 6 digit, langkah 30 detik, rahasia berformat Base32.
 *
 * Kelas ini murni (tanpa Laravel) dan waktu selalu diberikan dari luar,
 * sehingga mudah diuji.
 */
class Totp
{
    public const PERIOD_SECONDS = 30;

    public const DIGITS = 6;

    /**
     * Toleransi selisih jam: jumlah langkah 30 detik ke belakang dan ke depan.
     */
    public const WINDOW = 1;

    private const SECRET_BYTES = 20;

    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Buat rahasia acak (160 bit) dalam Base32 tanpa padding.
     */
    public function generateSecret(): string
    {
        return $this->base32Encode(random_bytes(self::SECRET_BYTES));
    }

    /**
     * Nomor langkah 30 detik untuk waktu (unix timestamp) tertentu.
     */
    public function stepAt(int $timestamp): int
    {
        return intdiv($timestamp, self::PERIOD_SECONDS);
    }

    /**
     * Kode yang berlaku pada waktu (unix timestamp) tertentu.
     */
    public function codeAt(string $secret, int $timestamp): string
    {
        return $this->codeForStep($secret, $this->stepAt($timestamp));
    }

    /**
     * Kode untuk satu nomor langkah (HOTP, RFC 4226).
     */
    public function codeForStep(string $secret, int $step): string
    {
        $hash = hash_hmac('sha1', pack('J', $step), $this->base32Decode($secret), true);

        $offset = ord($hash[strlen($hash) - 1]) & 0x0F;
        $binary = unpack('N', substr($hash, $offset, 4))[1] & 0x7FFFFFFF;

        return str_pad((string) ($binary % (10 ** self::DIGITS)), self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Periksa kode dengan toleransi selisih jam.
     *
     * Langkah yang sama atau lebih lama dari $afterStep ditolak supaya satu
     * kode tidak bisa dipakai dua kali (replay).
     *
     * @return int|null Nomor langkah yang cocok, atau null kalau kode salah.
     */
    public function verify(string $secret, string $code, int $timestamp, ?int $afterStep = null): ?int
    {
        $code = preg_replace('/\s+/', '', $code) ?? '';

        if (! preg_match('/^\d{'.self::DIGITS.'}$/', $code)) {
            return null;
        }

        $current = $this->stepAt($timestamp);
        $matched = null;

        for ($step = $current - self::WINDOW; $step <= $current + self::WINDOW; $step++) {
            if ($afterStep !== null && $step <= $afterStep) {
                continue;
            }

            if (hash_equals($this->codeForStep($secret, $step), $code)) {
                $matched = $step;
            }
        }

        return $matched;
    }

    /**
     * URI otpauth:// yang dibaca aplikasi autentikator (isi QR code atau tautan).
     */
    public function provisioningUri(string $issuer, string $account, string $secret): string
    {
        $query = http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => 'SHA1',
            'digits' => self::DIGITS,
            'period' => self::PERIOD_SECONDS,
        ], '', '&', PHP_QUERY_RFC3986);

        return 'otpauth://totp/'.rawurlencode($issuer).':'.rawurlencode($account).'?'.$query;
    }

    /**
     * Rahasia dikelompokkan per 4 karakter agar mudah diketik manual.
     */
    public function formatSecret(string $secret): string
    {
        return implode(' ', str_split($secret, 4));
    }

    private function base32Encode(string $binary): string
    {
        $encoded = '';
        $buffer = 0;
        $bits = 0;

        foreach (str_split($binary) as $char) {
            $buffer = ($buffer << 8) | ord($char);
            $bits += 8;

            while ($bits >= 5) {
                $bits -= 5;
                $encoded .= self::ALPHABET[($buffer >> $bits) & 0x1F];
            }

            $buffer &= (1 << $bits) - 1;
        }

        if ($bits > 0) {
            $encoded .= self::ALPHABET[($buffer << (5 - $bits)) & 0x1F];
        }

        return $encoded;
    }

    private function base32Decode(string $encoded): string
    {
        $encoded = strtoupper(rtrim(preg_replace('/\s+/', '', $encoded) ?? '', '='));

        $decoded = '';
        $buffer = 0;
        $bits = 0;

        foreach (str_split($encoded) as $char) {
            $value = strpos(self::ALPHABET, $char);

            if ($value === false) {
                throw new InvalidArgumentException('Rahasia TOTP bukan Base32 yang valid.');
            }

            $buffer = ($buffer << 5) | $value;
            $bits += 5;

            if ($bits >= 8) {
                $bits -= 8;
                $decoded .= chr(($buffer >> $bits) & 0xFF);
                $buffer &= (1 << $bits) - 1;
            }
        }

        return $decoded;
    }
}
