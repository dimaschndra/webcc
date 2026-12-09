<?php

namespace App\Models;

use App\Core\Model;

class Application extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM applications')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM applications WHERE status = ?');
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public function countByMahasiswa(int $mahasiswaId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM applications WHERE mahasiswa_id = ?');
        $stmt->execute([$mahasiswaId]);
        return (int) $stmt->fetchColumn();
    }

    public function countByPerusahaan(int $perusahaanId, ?string $status = null): int
    {
        $sql = 'SELECT COUNT(*) FROM applications a JOIN internships i ON a.internship_id = i.id WHERE i.perusahaan_id = ?';
        $params = [$perusahaanId];
        if ($status !== null) {
            $sql .= ' AND a.status = ?';
            $params[] = $status;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getRecentByMahasiswa(int $mahasiswaId, int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT a.*, i.posisi, i.lokasi, i.durasi, p.nama_perusahaan
            FROM applications a
            JOIN internships i ON a.internship_id = i.id
            JOIN perusahaan p ON i.perusahaan_id = p.id
            WHERE a.mahasiswa_id = ?
            ORDER BY a.tanggal_apply DESC, a.id DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $mahasiswaId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllByMahasiswa(int $mahasiswaId): array
    {
        $stmt = $this->db->prepare("
            SELECT a.*, i.posisi, i.lokasi, i.durasi, p.nama_perusahaan
            FROM applications a
            JOIN internships i ON a.internship_id = i.id
            JOIN perusahaan p ON i.perusahaan_id = p.id
            WHERE a.mahasiswa_id = ?
            ORDER BY a.tanggal_apply DESC, a.id DESC
        ");
        $stmt->execute([$mahasiswaId]);
        return $stmt->fetchAll();
    }

    public function create(int $mahasiswaId, int $internshipId): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO applications (mahasiswa_id, internship_id, status, tanggal_apply)
            VALUES (?, ?, 'university_review', CURDATE())
        ");
        $stmt->execute([$mahasiswaId, $internshipId]);
        return (int) $this->db->lastInsertId();
    }

    public function getRecentByPerusahaan(int $perusahaanId, int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT a.*, m.nama AS nama_mahasiswa, m.nim, m.universitas, m.program_studi, i.posisi
            FROM applications a
            JOIN internships i ON a.internship_id = i.id
            JOIN mahasiswa m ON a.mahasiswa_id = m.id
            WHERE i.perusahaan_id = ?
            ORDER BY a.tanggal_apply DESC, a.id DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $perusahaanId, \PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllByPerusahaan(int $perusahaanId, ?string $statusFilter = null): array
    {
        $sql = "
            SELECT a.*, m.nama AS nama_mahasiswa, m.nim, m.universitas, m.program_studi, i.posisi, i.id AS internship_id
            FROM applications a
            JOIN internships i ON a.internship_id = i.id
            JOIN mahasiswa m ON a.mahasiswa_id = m.id
            WHERE i.perusahaan_id = ?
        ";
        $params = [$perusahaanId];

        if ($statusFilter !== null && $statusFilter !== '') {
            $sql .= ' AND a.status = ?';
            $params[] = $statusFilter;
        }

        $sql .= ' ORDER BY a.tanggal_apply DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getRecentGlobal(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT a.*, m.nama AS nama_mahasiswa, m.nim, m.universitas, i.posisi, p.nama_perusahaan
            FROM applications a
            JOIN mahasiswa m ON a.mahasiswa_id = m.id
            JOIN internships i ON a.internship_id = i.id
            JOIN perusahaan p ON i.perusahaan_id = p.id
            ORDER BY a.tanggal_apply DESC, a.id DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllGlobal(?string $statusFilter = null): array
    {
        $sql = "
            SELECT a.*, m.nama AS nama_mahasiswa, m.nim, m.universitas, m.program_studi, i.posisi, p.nama_perusahaan
            FROM applications a
            JOIN mahasiswa m ON a.mahasiswa_id = m.id
            JOIN internships i ON a.internship_id = i.id
            JOIN perusahaan p ON i.perusahaan_id = p.id
        ";
        $params = [];
        if ($statusFilter !== null && $statusFilter !== '') {
            $sql .= ' WHERE a.status = ?';
            $params[] = $statusFilter;
        }
        $sql .= ' ORDER BY a.tanggal_apply DESC, a.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE applications SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function updateStatusByPerusahaan(int $id, int $perusahaanId, string $status): bool
    {
        $stmt = $this->db->prepare("
            UPDATE applications a
            JOIN internships i ON a.internship_id = i.id
            SET a.status = ?
            WHERE a.id = ? AND i.perusahaan_id = ?
        ");
        return $stmt->execute([$status, $id, $perusahaanId]);
    }

    public function findWithDetails(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT a.*, i.perusahaan_id, i.posisi, i.durasi
            FROM applications a
            JOIN internships i ON a.internship_id = i.id
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
