<?php
/**
 * Class PernikahanRequest
 * Validasi & pembersihan input formulir pencatatan nikah
 */
class PernikahanRequest
{
    public static function validateChecklist(array $input, array $availableKeys): array
    {
        $submitted = $input['persyaratan'] ?? [];
        $submitted = is_array($submitted) ? $submitted : [];
        $checked = [];
        foreach ($availableKeys as $key) {
            if (in_array($key, $submitted, true)) {
                $checked[] = $key;
            }
        }

        return ['checked' => $checked];
    }

    public static function validate(array $input): array
    {
        $errors = [];

        $requiredFields = [
            'no_akta'             => 'Nomor Akta Nikah',
            'nama_suami'          => 'Nama Lengkap Calon Suami',
            'tempat_lahir_suami'  => 'Tempat Lahir Calon Suami',
            'tanggal_lahir_suami' => 'Tanggal Lahir Calon Suami',
            'pekerjaan_suami'     => 'Pekerjaan Calon Suami',
            'alamat_suami'        => 'Alamat Lengkap Calon Suami',
            'nama_istri'          => 'Nama Lengkap Calon Istri',
            'tempat_lahir_istri'  => 'Tempat Lahir Calon Istri',
            'tanggal_lahir_istri' => 'Tanggal Lahir Calon Istri',
            'pekerjaan_istri'     => 'Pekerjaan Calon Istri',
            'alamat_istri'        => 'Alamat Lengkap Calon Istri',
            'nama_wali'           => 'Nama Wali Nikah',
            'hubungan_wali'       => 'Hubungan Wali',
            'tanggal_nikah'       => 'Tanggal Akad Nikah',
            'waktu_nikah'         => 'Waktu Akad Nikah',
            'alamat_nikah'        => 'Alamat Lokasi Akad',
            'mahar'               => 'Mas Kawin (Mahar)',
            'saksi_1'             => 'Nama Saksi 1',
            'saksi_2'             => 'Nama Saksi 2',
        ];

        foreach ($requiredFields as $field => $label) {
            if (trim((string) ($input[$field] ?? '')) === '') {
                $errors[] = "{$label} wajib diisi.";
            }
        }

        $statusSuami = in_array($input['status_suami'] ?? '', ['Perjaka', 'Duda'], true)
            ? $input['status_suami']
            : 'Perjaka';

        $statusIstri = in_array($input['status_istri'] ?? '', ['Perawan', 'Janda'], true)
            ? $input['status_istri']
            : 'Perawan';

        $tempatNikah = in_array($input['tempat_nikah'] ?? '', ['Kantor KUA', 'Luar KUA'], true)
            ? $input['tempat_nikah']
            : 'Kantor KUA';

        $cleanData = [
            ':no_akta'             => trim((string) ($input['no_akta'] ?? '')),
            ':nama_suami'          => trim((string) ($input['nama_suami'] ?? '')),
            ':tempat_lahir_suami'  => trim((string) ($input['tempat_lahir_suami'] ?? '')),
            ':tanggal_lahir_suami' => trim((string) ($input['tanggal_lahir_suami'] ?? '')),
            ':status_suami'        => $statusSuami,
            ':pekerjaan_suami'     => trim((string) ($input['pekerjaan_suami'] ?? '')),
            ':alamat_suami'        => trim((string) ($input['alamat_suami'] ?? '')),
            ':nama_istri'          => trim((string) ($input['nama_istri'] ?? '')),
            ':tempat_lahir_istri'  => trim((string) ($input['tempat_lahir_istri'] ?? '')),
            ':tanggal_lahir_istri' => trim((string) ($input['tanggal_lahir_istri'] ?? '')),
            ':status_istri'        => $statusIstri,
            ':pekerjaan_istri'     => trim((string) ($input['pekerjaan_istri'] ?? '')),
            ':alamat_istri'        => trim((string) ($input['alamat_istri'] ?? '')),
            ':nama_wali'           => trim((string) ($input['nama_wali'] ?? '')),
            ':hubungan_wali'       => trim((string) ($input['hubungan_wali'] ?? '')),
            ':tanggal_nikah'       => trim((string) ($input['tanggal_nikah'] ?? '')),
            ':waktu_nikah'         => trim((string) ($input['waktu_nikah'] ?? '')),
            ':tempat_nikah'        => $tempatNikah,
            ':alamat_nikah'        => trim((string) ($input['alamat_nikah'] ?? '')),
            ':mahar'               => trim((string) ($input['mahar'] ?? '')),
            ':saksi_1'             => trim((string) ($input['saksi_1'] ?? '')),
            ':saksi_2'             => trim((string) ($input['saksi_2'] ?? '')),
        ];

        return [
            'errors' => $errors,
            'data'   => $cleanData,
        ];
    }
}
