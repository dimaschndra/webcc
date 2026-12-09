<?php

namespace App\Models;

use App\Core\Model;
use Throwable;

class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return (bool) $stmt->fetch();
    }

    public function getProfileByRole(int $userId, string $role): ?array
    {
        $table = match ($role) {
            'mahasiswa'    => 'mahasiswa',
            'perusahaan'   => 'perusahaan',
            'admin_kampus' => 'admin_kampus',
            'admin_sistem' => 'admin_sistem',
            default        => null,
        };

        if ($table === null) {
            return null;
        }

        $stmt = $this->db->prepare("SELECT * FROM {$table} WHERE user_id = ?");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch();
        return $profile ?: null;
    }

    public function registerMahasiswa(string $nama, string $email, string $password): void
    {
        try {
            $this->db->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare(
                "INSERT INTO users (email, password_hash, role, status) VALUES (?, ?, 'mahasiswa', 'active')"
            );
            $stmt->execute([$email, $hash]);
            $userId = (int) $this->db->lastInsertId();

            $nim = 'MHS' . random_int(100, 999);
            $stmt = $this->db->prepare(
                "INSERT INTO mahasiswa (user_id, nim, nama, universitas, program_studi, semester)
                 VALUES (?, ?, ?, 'Universitas Belum Diatur', 'Belum Diatur', 1)"
            );
            $stmt->execute([$userId, $nim, $nama]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function allWithProfile(): array
    {
        $sql = "
            SELECT u.id, u.email, u.role, u.status, u.created_at,
                   COALESCE(m.nama, p.nama_perusahaan, ak.nama, ads.nama, u.email) AS display_name
            FROM users u
            LEFT JOIN mahasiswa m ON m.user_id = u.id
            LEFT JOIN perusahaan p ON p.user_id = u.id
            LEFT JOIN admin_kampus ak ON ak.user_id = u.id
            LEFT JOIN admin_sistem ads ON ads.user_id = u.id
            ORDER BY u.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function toggleStatus(int $id): void
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?"
        );
        $stmt->execute([$id]);
    }

    public function countActive(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
    }
}
