<?php

/**
 * Philippine PSGC Address & PHLPost ZIP Code Dataset Helpers
 */

if (!function_exists('edtec_get_ph_provinces_cities')) {
    function edtec_get_ph_provinces_cities(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $file = __DIR__ . '/data/ph_provinces_cities.json';
        if (!is_file($file)) {
            $cached = ['provinces' => [], 'cities' => []];
            return $cached;
        }

        $decoded = json_decode((string) file_get_contents($file), true);
        if (!is_array($decoded)) {
            $cached = ['provinces' => [], 'cities' => []];
            return $cached;
        }

        $cached = [
            'provinces' => is_array($decoded['provinces'] ?? null) ? $decoded['provinces'] : [],
            'cities'    => is_array($decoded['cities'] ?? null) ? $decoded['cities'] : [],
        ];
        return $cached;
    }
}

if (!function_exists('edtec_get_ph_barangays_for_city')) {
    function edtec_get_ph_barangays_for_city(string $cityCode): array
    {
        $cleanCode = preg_replace('/[^0-9A-Za-z_-]/', '', trim($cityCode));
        if ($cleanCode === '') {
            return [];
        }

        static $barangayMap = null;
        if ($barangayMap === null) {
            $file = __DIR__ . '/data/ph_barangays_by_city.json';
            if (is_file($file)) {
                $decoded = json_decode((string) file_get_contents($file), true);
                $barangayMap = is_array($decoded) ? $decoded : [];
            } else {
                $barangayMap = [];
            }
        }

        $list = $barangayMap[$cleanCode] ?? [];
        return is_array($list) ? $list : [];
    }
}

if (!function_exists('edtec_resolve_ph_zip')) {
    function edtec_resolve_ph_zip(string $provinceName, string $cityName, string $barangayName = ''): string
    {
        $data = edtec_get_ph_provinces_cities();
        $provinces = $data['provinces'];
        $citiesByProv = $data['cities'];

        $provNeedle = mb_strtolower(trim($provinceName), 'UTF-8');
        $cityNeedle = mb_strtolower(trim($cityName), 'UTF-8');
        $brgyNeedle = mb_strtolower(trim($barangayName), 'UTF-8');

        if ($cityNeedle === '') {
            return '';
        }

        $targetProvCodes = [];
        if ($provNeedle !== '') {
            foreach ($provinces as $prov) {
                if (mb_strtolower((string) ($prov['name'] ?? ''), 'UTF-8') === $provNeedle) {
                    $targetProvCodes[] = (string) ($prov['code'] ?? '');
                    break;
                }
            }
        }

        if (empty($targetProvCodes)) {
            $targetProvCodes = array_keys($citiesByProv);
        }

        foreach ($targetProvCodes as $pCode) {
            $cities = $citiesByProv[$pCode] ?? [];
            foreach ($cities as $city) {
                if (mb_strtolower((string) ($city['name'] ?? ''), 'UTF-8') !== $cityNeedle) {
                    continue;
                }

                if ($brgyNeedle !== '' && !empty($city['brgyZips']) && is_array($city['brgyZips'])) {
                    foreach ($city['brgyZips'] as $bKey => $bZip) {
                        if (mb_strtolower((string) $bKey, 'UTF-8') === $brgyNeedle) {
                            return (string) $bZip;
                        }
                    }
                }

                return (string) ($city['zip'] ?? '');
            }
        }

        return '';
    }
}
