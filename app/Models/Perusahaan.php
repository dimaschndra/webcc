<?php

namespace App\Models;

use App\Core\Model;

class Perusahaan extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM perusahaan')->fetchColumn();
    }

    public function countVerified(int $verified = 1): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM perusahaan WHERE is_verified = ?');
        $stmt->execute([$verified]);
        return (int) $stmt->fetchColumn();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM perusahaan ORDER BY id DESC')->fetchAll();
    }

    public function toggleVerify(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE perusahaan SET is_verified = IF(is_verified = 1, 0, 1) WHERE id = ?');
        $stmt->execute([$id]);
    }
}
