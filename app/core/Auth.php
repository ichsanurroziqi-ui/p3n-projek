<?php
/**
 * Class Auth
 */
class Auth
{
    public static function check(): bool
    {
        return Session::has('ppn_user');
    }

    public static function user(): ?array
    {
        return Session::get('ppn_user');
    }

    public static function id(): int
    {
        $user = self::user();
        return (int) ($user['id'] ?? 0);
    }

    public static function loginUser(array $petugas): void
    {
        session_regenerate_id(true);
        Session::set('ppn_user', [
            'id'            => (int) $petugas['id'],
            'no_registrasi' => $petugas['no_registrasi'],
            'nama_lengkap'  => $petugas['nama_lengkap'],
            'jabatan'       => $petugas['jabatan'],
            'kua_kecamatan' => $petugas['kua_kecamatan'],
            'alamat_kua'    => $petugas['alamat_kua'] ?? '',
            'username'      => $petugas['username'],
        ]);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Session::setFlash('warning', 'Silakan masuk terlebih dahulu menggunakan akun Pembantu Pegawai Pencatat Nikah (P3N).');
            redirect('login.php');
        }
    }

    public static function requireGuest(): void
    {
        if (self::check()) {
            redirect('dashboard.php');
        }
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
