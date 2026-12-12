<?php

namespace App\Services;

/**
 * Menebak pulau/provinsi/kota sebuah lowongan dari teks lokasinya,
 * memakai daftar kota di config/regions.php.
 */
class JobRegionResolver
{
    /**
     * Nama yang sering ditulis tanpa embel-embel wilayah.
     * Jakarta tanpa arah mata angin dipetakan ke Jakarta Pusat (perkiraan).
     */
    private const ALIASES = [
        'Jakarta' => ['island' => 'jawa', 'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat'],
    ];

    /** @var array<string, array{island: string, province: string, city: string}>|null */
    private ?array $cities = null;

    /**
     * @return array{island: string, province: string, city: string}|null
     */
    public function resolve(?string $location): ?array
    {
        if (blank($location)) {
            return null;
        }

        foreach ($this->cities() as $name => $region) {
            $pattern = '/(?<![\p{L}\p{N}])'.preg_quote($name, '/').'(?![\p{L}\p{N}])/iu';

            if (preg_match($pattern, $location) === 1) {
                return $region;
            }
        }

        return null;
    }

    /**
     * Nama terpanjang dicek lebih dulu supaya "Tangerang Selatan"
     * tidak terbaca sebagai "Tangerang".
     *
     * @return array<string, array{island: string, province: string, city: string}>
     */
    private function cities(): array
    {
        if ($this->cities !== null) {
            return $this->cities;
        }

        $cities = self::ALIASES;

        foreach (config('regions') as $island => $data) {
            foreach ($data['provinces'] as $province => $provinceCities) {
                foreach (array_keys($provinceCities) as $city) {
                    $cities[$city] = compact('island', 'province', 'city');
                }
            }
        }

        uksort($cities, fn (string $a, string $b) => mb_strlen($b) <=> mb_strlen($a));

        return $this->cities = $cities;
    }
}
