<?php

namespace App\Helpers;

class AmortisasiHelper
{
    /**
     * Hitung cicilan tetap (anuitas)
     * Rumus: C = P × [i(1+i)^n] / [(1+i)^n - 1]
     */
    public static function hitungCicilan(float $pokok, float $bungaPersen, int $tenor): float
    {
        $i = $bungaPersen / 100;

        if ($i == 0) {
            return round($pokok / $tenor, 2);
        }

        $cicilan = $pokok * ($i * pow(1 + $i, $tenor)) / (pow(1 + $i, $tenor) - 1);

        return round($cicilan, 2);
    }

    /**
     * Hitung total bayar = cicilan × tenor
     */
    public static function hitungTotalBayar(float $cicilan, int $tenor): float
    {
        return round($cicilan * $tenor, 2);
    }

    /**
     * Generate jadwal amortisasi lengkap
     */
    public static function generateJadwal(float $pokok, float $bungaPersen, int $tenor): array
    {
        $i = $bungaPersen / 100;
        $cicilan = self::hitungCicilan($pokok, $bungaPersen, $tenor);
        $sisaPokok = $pokok;
        $jadwal = [];

        for ($bulan = 1; $bulan <= $tenor; $bulan++) {
            $bunga = round($sisaPokok * $i, 2);
            $pokokBayar = round($cicilan - $bunga, 2);

            // Koreksi pembulatan di bulan terakhir
            if ($bulan === $tenor) {
                $pokokBayar = $sisaPokok;
                $cicilan = $pokokBayar + $bunga;
            }

            $jadwal[] = [
                'bulan'       => $bulan,
                'sisa_pokok'  => round($sisaPokok, 2),
                'bunga'       => $bunga,
                'pokok'       => $pokokBayar,
                'cicilan'     => round($cicilan, 2),
            ];

            $sisaPokok = round($sisaPokok - $pokokBayar, 2);
        }

        return $jadwal;
    }
}
