<?php
/**
 * Class Petugas
 * Model Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN
 */
class Petugas extends BaseModel
{
    protected function getTableName(): string
    {
        return 'petugas_ppn';
    }

    public function ensureInitialAccount(): void
    {
        if ($this->countAll() === 0) {
            $username = getenv('SIMKAH_P3N_USERNAME') ?: '';
            $password = getenv('SIMKAH_P3N_PASSWORD') ?: '';
            if ($username === '' || $password === '') {
                return;
            }

            $sql = "INSERT INTO petugas_ppn
                        (no_registrasi, nama_lengkap, jabatan, kua_kecamatan, alamat_kua, username, password)
                    VALUES
                        (:no_reg, :nama, :jabatan, :kua, :alamat, :username, :password)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':no_reg'   => 'REG-P3N/10.05/2024/014',
                ':nama'     => 'H. Ahmad Fauzi, S.Ag.',
                ':jabatan'  => 'Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN',
                ':kua'      => 'KUA Kecamatan Sukamaju',
                ':alamat'   => 'Jl. Raya Sukamaju No. 45',
                ':username' => $username,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            return;
        }

        // Upgrade the previous default username in databases created before the rename.
        if ($this->findByUsername('ppn_admin') && !$this->findByUsername('p3n-admin')) {
            $stmt = $this->conn->prepare("UPDATE petugas_ppn SET username = :new_username WHERE username = :old_username");
            $stmt->execute([
                ':new_username' => 'p3n-admin',
                ':old_username' => 'ppn_admin',
            ]);
        }
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM petugas_ppn WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM petugas_ppn WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => trim($username)]);
        return $stmt->fetch() ?: null;
    }

    public function attemptLogin(string $username, string $password): ?array
    {
        $petugas = $this->findByUsername($username);
        if ($petugas && password_verify($password, $petugas['password'])) {
            return $petugas;
        }
        return null;
    }

    public function isUsernameTaken(string $username, int $excludeId): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM petugas_ppn WHERE username = :u AND id != :id LIMIT 1");
        $stmt->execute([':u' => trim($username), ':id' => $excludeId]);
        return (bool) $stmt->fetch();
    }

    public function isNoRegistrasiTaken(string $noReg, int $excludeId): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM petugas_ppn WHERE no_registrasi = :r AND id != :id LIMIT 1");
        $stmt->execute([':r' => trim($noReg), ':id' => $excludeId]);
        return (bool) $stmt->fetch();
    }

    public function updateProfil(int $id, array $data): bool
    {
        $sql = "UPDATE petugas_ppn SET
                    no_registrasi = :no_registrasi,
                    nama_lengkap  = :nama_lengkap,
                    jabatan       = :jabatan,
                    kua_kecamatan = :kua_kecamatan,
                    alamat_kua    = :alamat_kua,
                    username      = :username
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':no_registrasi' => trim($data['no_registrasi']),
            ':nama_lengkap'  => trim($data['nama_lengkap']),
            ':jabatan'       => trim($data['jabatan']),
            ':kua_kecamatan' => trim($data['kua_kecamatan']),
            ':alamat_kua'    => trim($data['alamat_kua']),
            ':username'      => trim($data['username']),
            ':id'            => $id,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $stmt = $this->conn->prepare("UPDATE petugas_ppn SET password = :password WHERE id = :id");
        return $stmt->execute([
            ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':id'       => $id,
        ]);
    }
}
