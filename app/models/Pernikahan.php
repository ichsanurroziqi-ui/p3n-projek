<?php
/**
 * Class Pernikahan
 * Model Buku Register Pencatatan Pernikahan
 */
class Pernikahan extends BaseModel
{
    public function ensureChecklistTable(): void
    {
        $this->conn->exec("CREATE TABLE IF NOT EXISTS jenis_persyaratan_nikah (
            item_key VARCHAR(40) NOT NULL PRIMARY KEY,
            nama_persyaratan VARCHAR(200) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $this->conn->exec("CREATE TABLE IF NOT EXISTS pernikahan_persyaratan (
            pernikahan_id INT NOT NULL,
            item_key VARCHAR(40) NOT NULL,
            is_complete TINYINT(1) NOT NULL DEFAULT 0,
            PRIMARY KEY (pernikahan_id, item_key),
            CONSTRAINT fk_persyaratan_pernikahan
                FOREIGN KEY (pernikahan_id) REFERENCES pernikahan(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $defaults = [
            'surat_n1' => 'Surat pengantar nikah dari desa/kelurahan (Model N1)',
            'akta_lahir' => 'Akta kelahiran atau surat keterangan kelahiran',
            'identitas' => 'KTP atau resi perekaman KTP',
            'kartu_keluarga' => 'Kartu Keluarga (KK)',
            'persetujuan' => 'Persetujuan tertulis kedua calon pengantin (Model N3)',
            'pasfoto' => 'Pasfoto calon pengantin sesuai ketentuan KUA',
            'dokumen_tambahan' => 'Persyaratan tambahan sesuai kondisi calon pengantin telah diperiksa dan dilengkapi',
        ];
        $seed = $this->conn->prepare("INSERT IGNORE INTO jenis_persyaratan_nikah (item_key, nama_persyaratan) VALUES (:item_key, :nama)");
        foreach ($defaults as $key => $label) {
            $seed->execute([':item_key' => $key, ':nama' => $label]);
        }
    }

    public function getRequirements(): array
    {
        $stmt = $this->conn->query("SELECT item_key, nama_persyaratan FROM jenis_persyaratan_nikah ORDER BY created_at, nama_persyaratan");
        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[$row['item_key']] = $row['nama_persyaratan'];
        }
        return $items;
    }

    public function addRequirement(string $name): void
    {
        $stmt = $this->conn->prepare("INSERT INTO jenis_persyaratan_nikah (item_key, nama_persyaratan) VALUES (:item_key, :nama)");
        $stmt->execute([':item_key' => 'custom_' . bin2hex(random_bytes(8)), ':nama' => trim($name)]);
    }

    public function updateRequirement(string $key, string $name): bool
    {
        $stmt = $this->conn->prepare("UPDATE jenis_persyaratan_nikah SET nama_persyaratan = :nama WHERE item_key = :item_key");
        return $stmt->execute([':nama' => trim($name), ':item_key' => $key]);
    }

    public function deleteRequirement(string $key): void
    {
        $this->conn->beginTransaction();
        try {
            $checks = $this->conn->prepare("DELETE FROM pernikahan_persyaratan WHERE item_key = :item_key");
            $checks->execute([':item_key' => $key]);
            $item = $this->conn->prepare("DELETE FROM jenis_persyaratan_nikah WHERE item_key = :item_key");
            $item->execute([':item_key' => $key]);
            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function getChecklist(int $id): array
    {
        $stmt = $this->conn->prepare("SELECT item_key FROM pernikahan_persyaratan WHERE pernikahan_id = :id AND is_complete = 1");
        $stmt->execute([':id' => $id]);
        return array_column($stmt->fetchAll(), 'item_key');
    }

    public function saveChecklist(int $id, array $checked): void
    {
        $delete = $this->conn->prepare("DELETE FROM pernikahan_persyaratan WHERE pernikahan_id = :id");
        $delete->execute([':id' => $id]);

        $insert = $this->conn->prepare("INSERT INTO pernikahan_persyaratan (pernikahan_id, item_key, is_complete) VALUES (:id, :item_key, 1)");
        foreach ($checked as $itemKey) {
            $insert->execute([':id' => $id, ':item_key' => $itemKey]);
        }
    }

    public function lastInsertId(): int
    {
        return (int) $this->conn->lastInsertId();
    }

    protected function getTableName(): string
    {
        return 'pernikahan';
    }

    public function generateNoAkta(): string
    {
        $tahun = date('Y');
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM pernikahan WHERE YEAR(tanggal_nikah) = :tahun");
        $stmt->execute([':tahun' => $tahun]);
        $urutan = ((int) ($stmt->fetch()['total'] ?? 0)) + 1;

        $nomorUrut = str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $bulan = $bulanRomawi[(int) date('n')];

        return "{$nomorUrut}/" . KODE_KUA . "/{$bulan}/{$tahun}";
    }

    public function getAll(string $keyword = '', string $tempat = ''): array
    {
        $sql = "SELECT p.*, u.nama_lengkap AS nama_ppn, u.no_registrasi AS no_reg_ppn, u.kua_kecamatan
                FROM pernikahan p
                JOIN petugas_ppn u ON p.id_petugas = u.id
                WHERE 1=1";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (
                        p.no_akta LIKE :kw1
                        OR p.nama_suami LIKE :kw2
                        OR p.nama_istri LIKE :kw3
                        OR p.nama_wali LIKE :kw4
                        OR p.alamat_nikah LIKE :kw5
                      )";
            $like = "%{$keyword}%";
            $params[':kw1'] = $like;
            $params[':kw2'] = $like;
            $params[':kw3'] = $like;
            $params[':kw4'] = $like;
            $params[':kw5'] = $like;
        }

        if ($tempat !== '' && in_array($tempat, ['Kantor KUA', 'Luar KUA'], true)) {
            $sql .= " AND p.tempat_nikah = :tempat";
            $params[':tempat'] = $tempat;
        }

        $sql .= " ORDER BY p.tanggal_nikah DESC, p.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getRecent(int $limit = 5): array
    {
        $sql = "SELECT p.*, u.nama_lengkap AS nama_ppn
                FROM pernikahan p
                JOIN petugas_ppn u ON p.id_petugas = u.id
                ORDER BY p.tanggal_nikah DESC, p.id DESC
                LIMIT :lim";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*,
                       u.nama_lengkap AS nama_ppn,
                       u.no_registrasi AS no_reg_ppn,
                       u.jabatan AS jabatan_ppn,
                       u.kua_kecamatan,
                       u.alamat_kua
                FROM pernikahan p
                JOIN petugas_ppn u ON p.id_petugas = u.id
                WHERE p.id = :id
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function isNoAktaExists(string $noAkta, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->conn->prepare("SELECT id FROM pernikahan WHERE no_akta = :no_akta AND id != :id LIMIT 1");
            $stmt->execute([':no_akta' => trim($noAkta), ':id' => $excludeId]);
        } else {
            $stmt = $this->conn->prepare("SELECT id FROM pernikahan WHERE no_akta = :no_akta LIMIT 1");
            $stmt->execute([':no_akta' => trim($noAkta)]);
        }
        return (bool) $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO pernikahan (
                    no_akta,
                    nama_suami, tempat_lahir_suami, tanggal_lahir_suami, status_suami, pekerjaan_suami, alamat_suami,
                    nama_istri, tempat_lahir_istri, tanggal_lahir_istri, status_istri, pekerjaan_istri, alamat_istri,
                    nama_wali, hubungan_wali, tanggal_nikah, waktu_nikah, tempat_nikah, alamat_nikah,
                    mahar, saksi_1, saksi_2, id_petugas
                ) VALUES (
                    :no_akta,
                    :nama_suami, :tempat_lahir_suami, :tanggal_lahir_suami, :status_suami, :pekerjaan_suami, :alamat_suami,
                    :nama_istri, :tempat_lahir_istri, :tanggal_lahir_istri, :status_istri, :pekerjaan_istri, :alamat_istri,
                    :nama_wali, :hubungan_wali, :tanggal_nikah, :waktu_nikah, :tempat_nikah, :alamat_nikah,
                    :mahar, :saksi_1, :saksi_2, :id_petugas
                )";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update(int $id, array $data): bool
    {
        $data[':id'] = $id;
        $sql = "UPDATE pernikahan SET
                    no_akta             = :no_akta,
                    nama_suami          = :nama_suami,
                    tempat_lahir_suami  = :tempat_lahir_suami,
                    tanggal_lahir_suami = :tanggal_lahir_suami,
                    status_suami        = :status_suami,
                    pekerjaan_suami     = :pekerjaan_suami,
                    alamat_suami        = :alamat_suami,
                    nama_istri          = :nama_istri,
                    tempat_lahir_istri  = :tempat_lahir_istri,
                    tanggal_lahir_istri = :tanggal_lahir_istri,
                    status_istri        = :status_istri,
                    pekerjaan_istri     = :pekerjaan_istri,
                    alamat_istri        = :alamat_istri,
                    nama_wali           = :nama_wali,
                    hubungan_wali       = :hubungan_wali,
                    tanggal_nikah       = :tanggal_nikah,
                    waktu_nikah         = :waktu_nikah,
                    tempat_nikah        = :tempat_nikah,
                    alamat_nikah        = :alamat_nikah,
                    mahar               = :mahar,
                    saksi_1             = :saksi_1,
                    saksi_2             = :saksi_2
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM pernikahan WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getStatistik(): array
    {
        $total = $this->countAll();

        $stmtBulan = $this->conn->query(
            "SELECT COUNT(*) AS total FROM pernikahan
             WHERE MONTH(tanggal_nikah) = MONTH(CURRENT_DATE())
               AND YEAR(tanggal_nikah) = YEAR(CURRENT_DATE())"
        );
        $bulanIni = (int) ($stmtBulan->fetch()['total'] ?? 0);

        $stmtKua = $this->conn->query(
            "SELECT COUNT(*) AS total FROM pernikahan WHERE tempat_nikah = 'Kantor KUA'"
        );
        $diKua = (int) ($stmtKua->fetch()['total'] ?? 0);

        $stmtLuar = $this->conn->query(
            "SELECT COUNT(*) AS total FROM pernikahan WHERE tempat_nikah = 'Luar KUA'"
        );
        $luarKua = (int) ($stmtLuar->fetch()['total'] ?? 0);

        return [
            'total'     => $total,
            'bulan_ini' => $bulanIni,
            'di_kua'    => $diKua,
            'luar_kua'  => $luarKua,
        ];
    }

    public function getLaporan(string $startDate = '', string $endDate = '', string $tempat = ''): array
    {
        $sql = "SELECT p.*, u.nama_lengkap AS nama_ppn, u.no_registrasi AS no_reg_ppn
                FROM pernikahan p
                JOIN petugas_ppn u ON p.id_petugas = u.id
                WHERE 1=1";
        $params = [];

        if ($startDate !== '') {
            $sql .= " AND p.tanggal_nikah >= :start_date";
            $params[':start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= " AND p.tanggal_nikah <= :end_date";
            $params[':end_date'] = $endDate;
        }
        if ($tempat !== '' && in_array($tempat, ['Kantor KUA', 'Luar KUA'], true)) {
            $sql .= " AND p.tempat_nikah = :tempat";
            $params[':tempat'] = $tempat;
        }

        $sql .= " ORDER BY p.tanggal_nikah ASC, p.id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
