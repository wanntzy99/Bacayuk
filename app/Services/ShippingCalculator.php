<?php

namespace App\Services;

class ShippingCalculator
{
    /**
     * Shipping zone base rates per kg (IDR).
     */
    public const ZONES = [
        'Jabodetabek' => [
            'label' => 'Jabodetabek (Jakarta, Bogor, Depok, Tangerang, Bekasi)',
            'base_rate' => 10000,
        ],
        'Jawa' => [
            'label' => 'Pulau Jawa (Bandung, Semarang, Yogyakarta, Surabaya, dll)',
            'base_rate' => 16000,
        ],
        'Sumatera & Bali' => [
            'label' => 'Sumatera, Bali & Nusa Tenggara',
            'base_rate' => 24000,
        ],
        'Kalimantan & Sulawesi' => [
            'label' => 'Kalimantan & Sulawesi',
            'base_rate' => 32000,
        ],
        'Papua & Maluku' => [
            'label' => 'Papua, Maluku & Indonesia Timur',
            'base_rate' => 45000,
        ],
    ];

    /**
     * Courier multipliers and estimated delivery days.
     */
    public const COURIERS = [
        'JNE Reguler' => [
            'name' => 'JNE Reguler',
            'eta' => '2-4 hari kerja',
            'multiplier' => 1.0,
        ],
        'J&T Express' => [
            'name' => 'J&T Express',
            'eta' => '2-3 hari kerja',
            'multiplier' => 1.1,
        ],
        'SiCepat REG' => [
            'name' => 'SiCepat REG',
            'eta' => '2-3 hari kerja',
            'multiplier' => 1.05,
        ],
        'Pos Indonesia' => [
            'name' => 'Pos Indonesia Kilat Khusus',
            'eta' => '3-5 hari kerja',
            'multiplier' => 0.9,
        ],
    ];

    /**
     * Store bank accounts for manual bank transfer simulation.
     */
    public const BANK_ACCOUNTS = [
        'BCA' => [
            'bank' => 'BCA',
            'full_name' => 'Bank Central Asia (BCA)',
            'account_number' => '5210-8842-9910',
            'account_holder' => 'PT BacaYuk Literasi Nusantara',
        ],
        'Mandiri' => [
            'bank' => 'Mandiri',
            'full_name' => 'Bank Mandiri',
            'account_number' => '137-00-1928374-5',
            'account_holder' => 'PT BacaYuk Literasi Nusantara',
        ],
        'BNI' => [
            'bank' => 'BNI',
            'full_name' => 'Bank Negara Indonesia (BNI)',
            'account_number' => '0842-9910-55',
            'account_holder' => 'PT BacaYuk Literasi Nusantara',
        ],
        'BRI' => [
            'bank' => 'BRI',
            'full_name' => 'Bank Rakyat Indonesia (BRI)',
            'account_number' => '0412-01-002938-50-7',
            'account_holder' => 'PT BacaYuk Literasi Nusantara',
        ],
    ];

    /**
     * Calculate shipping cost in IDR rounded to nearest 1,000.
     */
    public static function calculate(string $zone, string $courier, int $totalWeightGrams): int
    {
        $baseRate = self::ZONES[$zone]['base_rate'] ?? self::ZONES['Jawa']['base_rate'];
        $multiplier = self::COURIERS[$courier]['multiplier'] ?? 1.0;

        $billableKg = max(1, (int) ceil(max(1, $totalWeightGrams) / 1000));
        $rawCost = $baseRate * $multiplier * $billableKg;

        return (int) (round($rawCost / 500) * 500);
    }
}
