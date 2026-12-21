<?php
/**
 * Konfigurasi Utama Aplikasi SIMKAH P3N
 */

date_default_timezone_set('Asia/Jakarta');

// Load local .env values without overriding environment configured by the server.
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $envLine) {
        $envLine = trim($envLine);
        if ($envLine === '' || str_starts_with($envLine, '#') || !str_contains($envLine, '=')) {
            continue;
        }
        [$envKey, $envValue] = explode('=', $envLine, 2);
        $envKey = trim($envKey);
        $envValue = trim(trim($envValue), "\\\"'");
        if (preg_match('/^SIMKAH_(?:DB|P3N)_[A-Z_]+$/', $envKey) && getenv($envKey) === false) {
            putenv($envKey . '=' . $envValue);
            $_ENV[$envKey] = $envValue;
        }
    }
}

// Fallbacks are intended for local XAMPP only.
define('DB_HOST', getenv('SIMKAH_DB_HOST') ?: 'localhost');
define('DB_PORT', (int) (getenv('SIMKAH_DB_PORT') ?: 3306));
define('DB_NAME', getenv('SIMKAH_DB_NAME') ?: 'db_nikah');
define('DB_USER', getenv('SIMKAH_DB_USER') ?: 'root');
define('DB_PASS', getenv('SIMKAH_DB_PASS') !== false ? getenv('SIMKAH_DB_PASS') : '');
define('DB_TLS', filter_var(getenv('SIMKAH_DB_TLS') ?: '0', FILTER_VALIDATE_BOOLEAN));
define('DB_TLS_CA', getenv('SIMKAH_DB_TLS_CA') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Identitas Aplikasi & Kode KUA Default
define('APP_NAME', 'SIMKAH P3N');
define('APP_SUBTITLE', 'Sistem Pencatatan Pernikahan KUA');
define('KODE_KUA', 'KUA.10.05');

// Deteksi BASE_URL otomatis
$docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$appRoot = rtrim(str_replace('\\', '/', dirname(__DIR__)), '/');
$detectedBase = ($docRoot !== '' && strpos($appRoot, $docRoot) === 0)
    ? substr($appRoot, strlen($docRoot))
    : '/sistem-nikah';

define('BASE_URL', rtrim($detectedBase, '/'));
