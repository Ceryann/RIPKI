<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Klien kecil untuk Midtrans Snap dan API status transaksi.
 */
class Midtrans
{
    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'));
    }

    /**
     * Buat halaman pembayaran Snap dan kembalikan alamatnya.
     *
     * @param  array<string, mixed>  $payload
     */
    public function createPaymentPage(array $payload): string
    {
        $host = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $url = $this->request()
            ->post($host.'/snap/v1/transactions', $payload)
            ->throw()
            ->json('redirect_url');

        if (! is_string($url) || $url === '') {
            throw new RuntimeException('Midtrans tidak mengirim alamat pembayaran.');
        }

        return $url;
    }

    /**
     * Status transaksi langsung dari Midtrans. Null bila belum ada atau tidak bisa diambil.
     *
     * @return array<string, mixed>|null
     */
    public function status(string $id): ?array
    {
        $host = config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        try {
            $response = $this->request()->get($host.'/v2/'.rawurlencode($id).'/status');
        } catch (ConnectionException) {
            return null;
        }

        // Transaksi yang belum ada dijawab dengan status_code 404 di dalam badan respons.
        if (! $response->successful() || ! is_string($response->json('transaction_status'))) {
            return null;
        }

        return $response->json();
    }

    /**
     * Tanda tangan notifikasi: SHA512(order_id + status_code + gross_amount + server key).
     *
     * @param  array<string, mixed>  $payload
     */
    public function hasValidSignature(array $payload): bool
    {
        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $field) {
            if (! is_string($payload[$field] ?? null)) {
                return false;
            }
        }

        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].config('services.midtrans.server_key'));

        return $this->isConfigured() && hash_equals($expected, $payload['signature_key']);
    }

    private function request(): PendingRequest
    {
        return Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->asJson()
            ->timeout(15);
    }
}
