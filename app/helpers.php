<?php
function e(?string $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $cleanPath = ltrim($path, '/');
    return BASE_URL . ($cleanPath !== '' ? '/' . $cleanPath : '');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function formatTanggalSlash(?string $isoDate): string
{
    if (empty($isoDate)) {
        return '-';
    }
    $ts = strtotime($isoDate);
    return $ts ? date('d/m/Y', $ts) : $isoDate;
}

function formatTanggalIndo(?string $isoDate, bool $denganHari = false): string
{
    if (empty($isoDate)) {
        return '-';
    }
    $ts = strtotime($isoDate);
    if (!$ts) {
        return $isoDate;
    }

    $namaHari = [
        'Sunday'    => 'Minggu',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
    ];

    $namaBulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $hari  = $namaHari[date('l', $ts)];
    $tgl   = date('d', $ts);
    $bulan = $namaBulan[(int) date('n', $ts)];
    $tahun = date('Y', $ts);

    return $denganHari
        ? "{$hari}, {$tgl} {$bulan} {$tahun}"
        : "{$tgl} {$bulan} {$tahun}";
}
