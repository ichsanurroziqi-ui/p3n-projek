<?php
/**
 * Class Database (Singleton PDO)
 */
class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            if (DB_TLS) {
                if (!defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                    throw new RuntimeException('PDO MySQL TLS support is unavailable.');
                }
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
                if (DB_TLS_CA !== '') {
                    if (!defined('PDO::MYSQL_ATTR_SSL_CA') || !is_readable(DB_TLS_CA)) {
                        throw new RuntimeException('The configured TiDB CA certificate cannot be read.');
                    }
                    $options[PDO::MYSQL_ATTR_SSL_CA] = DB_TLS_CA;
                }
            }

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Keep technical details (including connection metadata) out of the response.
                error_log('SIMKAH database connection failed: ' . $e->getMessage());
                http_response_code(500);
                die(
                    '<div style="font-family:sans-serif;max-width:560px;margin:40px auto;padding:20px;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;border-radius:8px;">'
                    . '<strong>Layanan sementara tidak tersedia.</strong><br>'
                    . '<small>Periksa konfigurasi koneksi database dan log server.</small>'
                    . '</div>'
                );
            }
        }

        return self::$instance;
    }
}
