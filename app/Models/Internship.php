<?php

namespace App\Models;

use App\Core\Model;

class Internship extends Model
{
    public function countActive(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM internships WHERE status = 'active'")->fetchColumn();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM internships')->fetchColumn();
    }

    public function countByPerusahaan(int $perusahaanId, ?string $status = null): int
    {
        if ($status !== null) {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM internships WHERE perusahaan_id = ? AND status = ?');
            $stmt->execute([$perusahaanId, $status]);
        } else {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM internships WHERE perusahaan_id = ?');
            $stmt->execute([$perusahaanId]);
        }
        return (int) $stmt->fetchColumn();
    }

    public function getActiveWithCompany(string $keyword = '', string $location = ''): array
    {
        $sql = "
            SELECT i.*, p.nama_perusahaan, p.industri
            FROM internships i
            JOIN perusahaan p ON i.perusahaan_id = p.id
            WHERE i.status = 'active'
        ";
        $params = [];

        if ($keyword !== '') {
            $sql .= ' AND (i.posisi LIKE ? OR p.nama_perusahaan LIKE ? OR p.industri LIKE ?)';
            $like = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($location !== '') {
            $sql .= ' AND i.lokasi LIKE ?';
            $params[] = '%' . $location . '%';
        }

        $sql .= ' ORDER BY i.tanggal_posting DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findWithCompany(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT i.*, p.nama_perusahaan, p.industri
            FROM internships i
            JOIN perusahaan p ON i.perusahaan_id = p.id
            WHERE i.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getByPerusahaan(int $perusahaanId, string $keyword = '', string $status = ''): array
    {
        $sql = 'SELECT * FROM internships WHERE perusahaan_id = ?';
        $params = [$perusahaanId];

        if ($keyword !== '') {
            $sql .= ' AND (posisi LIKE ? OR deskripsi LIKE ?)';
            $like = '%' . $keyword . '%';
            $params[] = $like;
            $params[] = $like;
        }

        if ($status !== '' && in_array($status, ['active', 'closed', 'draft'], true)) {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }

        $sql .= ' ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findOwnedByPerusahaan(int $id, int $perusahaanId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM internships WHERE id = ? AND perusahaan_id = ?');
        $stmt->execute([$id, $perusahaanId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $perusahaanId, array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO internships (perusahaan_id, posisi, deskripsi, lokasi, durasi, deadline, kuota, tanggal_posting, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, CURDATE(), 'active')
        ");
        $stmt->execute([
            $perusahaanId,
            $data['posisi'],
            $data['deskripsi'],
            $data['lokasi'],
            $data['durasi'],
            $data['deadline'],
            (int) $data['kuota'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $perusahaanId, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE internships
            SET posisi = ?, deskripsi = ?, lokasi = ?, durasi = ?, deadline = ?, kuota = ?, status = ?
            WHERE id = ? AND perusahaan_id = ?
        ");
        return $stmt->execute([
            $data['posisi'],
            $data['deskripsi'],
            $data['lokasi'],
            $data['durasi'],
            $data['deadline'],
            (int) $data['kuota'],
            $data['status'],
            $id,
            $perusahaanId,
        ]);
    }

    public function deleteOwned(int $id, int $perusahaanId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM internships WHERE id = ? AND perusahaan_id = ?');
        return $stmt->execute([$id, $perusahaanId]);
    }

    public function allWithCompany(): array
    {
        $sql = "
            SELECT i.*, p.nama_perusahaan
            FROM internships i
            JOIN perusahaan p ON i.perusahaan_id = p.id
            ORDER BY i.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }
}
