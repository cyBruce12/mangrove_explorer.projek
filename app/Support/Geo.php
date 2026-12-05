<?php

namespace App\Support;

class Geo
{
    /**
     * Radius rata-rata bumi dalam meter (WGS84).
     */
    const EARTH_RADIUS_M = 6371000;

    /**
     * Menghitung jarak antara dua koordinat (Haversine formula).
     * Mengembalikan jarak dalam satuan meter.
     *
     * @param float $lat1 Lintang titik 1
     * @param float $lng1 Bujur titik 1
     * @param float $lat2 Lintang titik 2
     * @param float $lng2 Bujur titik 2
     * @return float
     */
    public static function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_M * $c;
    }

    /**
     * Mengubah koordinat Lng/Lat menjadi format WKT (Well-Known Text) MySQL.
     * WAJIB menggunakan urutan LONGITUDE LATITUDE (Bujur Lintang) sesuai EPSG:4326.
     * 
     * Contoh: Geo::toWkt(106.8, -6.6) => "POINT(106.8 -6.6)"
     */
    public static function toWkt(float $lng, float $lat): string
    {
        // Memastikan format desimal menggunakan titik (.) bukan koma (,)
        return sprintf('POINT(%F %F)', $lng, $lat);
    }

    /**
     * Mengubah format WKT dari MySQL ("POINT(106.8 -6.6)") 
     * kembali menjadi array PHP ['lat' => -6.6, 'lng' => 106.8].
     */
    public static function fromWkt(string $wkt): ?array
    {
        // Regex untuk menangkap dua angka di dalam POINT(lng lat)
        if (preg_match('/POINT\(([-0-9.]+)\s+([-0-9.]+)\)/i', $wkt, $matches)) {
            return [
                'lng' => (float) $matches[1],
                'lat' => (float) $matches[2],
            ];
        }

        return null;
    }

    /**
     * Membulatkan koordinat untuk keperluan anonimisasi data riset.
     * Default presisi 3 desimal (~110 meter).
     */
    public static function anonymize(float $lat, float $lng, int $precision = 3): array
    {
        return [
            'lat' => round($lat, $precision),
            'lng' => round($lng, $precision),
        ];
    }
}