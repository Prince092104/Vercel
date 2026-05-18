<?php

declare(strict_types=1);

// Router + all logic (single endpoint for simple PHP deployment).
// Supports server-side rendering via views.

$plants = require __DIR__ . '/../data/plants.php';

function normalize(string $s): string
{
    return mb_strtolower(trim($s));
}

function allRegions(array $plants): array
{
    $regions = [];
    foreach ($plants as $plant) {
        foreach (($plant['regions'] ?? []) as $region) {
            $regions[] = $region;
        }
    }
    $regions = array_values(array_unique($regions));
    sort($regions, SORT_NATURAL | SORT_FLAG_CASE);
    return $regions;
}

function provincesByRegion(array $plants, string $region): array
{
    $regionNorm = normalize($region);
    $provinces = [];
    foreach ($plants as $plant) {
        $plantRegions = $plant['regions'] ?? [];
        foreach ($plantRegions as $r) {
            if (normalize($r) === $regionNorm) {
                foreach (($plant['provinces'] ?? []) as $p) {
                    $provinces[] = $p;
                }
                break;
            }
        }
    }
    $provinces = array_values(array_unique($provinces));
    sort($provinces, SORT_NATURAL | SORT_FLAG_CASE);
    return $provinces;
}

function municipalitiesByProvince(array $plants, string $province): array
{
    $provNorm = normalize($province);
    $municipalities = [];
    foreach ($plants as $plant) {
        $plantProvinces = $plant['provinces'] ?? [];
        foreach ($plantProvinces as $p) {
            if (normalize($p) === $provNorm) {
                foreach (($plant['municipalities'] ?? []) as $m) {
                    $municipalities[] = $m;
                }
                break;
            }
        }
    }
    $municipalities = array_values(array_unique($municipalities));
    sort($municipalities, SORT_NATURAL | SORT_FLAG_CASE);
    return $municipalities;
}

function plantsByMunicipality(array $plants, string $municipality): array
{
    $munNorm = normalize($municipality);
    $result = [];
    foreach ($plants as $plant) {
        foreach (($plant['municipalities'] ?? []) as $m) {
            if (normalize($m) === $munNorm) {
                $result[] = $plant;
                break;
            }
        }
    }
    usort($result, function ($a, $b) {
        return strnatcasecmp($a['name'] ?? '', $b['name'] ?? '');
    });
    return $result;
}

function plantById(array $plants, string $id): ?array
{
    foreach ($plants as $plant) {
        if (($plant['id'] ?? '') === $id) {
            return $plant;
        }
    }
    return null;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$path = trim($path, '/');
$segments = $path === '' ? [] : explode('/', $path);

// Routes:
// /                       => home
// /region/{region}       => region
// /province/{province}   => province
// /municipality/{mun}   => municipality
// /plant/{id}            => plant detail

header('X-Content-Type-Options: nosniff');

if (count($segments) === 0) {
    $regions = allRegions($plants);
    $view = __DIR__ . '/../views/home.php';
    require $view;
    exit;
}

switch ($segments[0] ?? null) {
    case 'region':
        $region = urldecode($segments[1] ?? '');
        $provinces = provincesByRegion($plants, $region);
        require __DIR__ . '/../views/region.php';
        exit;

    case 'province':
        $province = urldecode($segments[1] ?? '');
        $municipalities = municipalitiesByProvince($plants, $province);
        require __DIR__ . '/../views/province.php';
        exit;

    case 'municipality':
        $municipality = urldecode($segments[1] ?? '');
        $plantsList = plantsByMunicipality($plants, $municipality);
        require __DIR__ . '/../views/municipality.php';
        exit;

    case 'plant':
        $id = $segments[1] ?? '';
        $plant = plantById($plants, $id);
        require __DIR__ . '/../views/plant.php';
        exit;

    default:
        http_response_code(404);
        echo '404 Not Found';
        exit;
}
