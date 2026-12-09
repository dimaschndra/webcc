<?php

namespace App\Models;

use App\Core\Model;

class Certificate extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM certificates')->fetchColumn();
    }

    public function countByMahasiswa(int $mahasiswaId): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM certificates c
            JOIN active_interns a ON c.active_intern_id = a.id
            WHERE a.mahasiswa_id = ?
        ");
        $stmt->execute([$mahasiswaId]);
        return (int) $stmt->fetchColumn();
    }

    public function getByMahasiswa(int $mahasiswaId): array
    {
        $stmt = $this->db->prepare("
            SELECT c.*, a.posisi, a.tanggal_mulai, a.tanggal_selesai, p.nama_perusahaan
            FROM certificates c
            JOIN active_interns a ON c.active_intern_id = a.id
            JOIN perusahaan p ON a.perusahaan_id = p.id
            WHERE a.mahasiswa_id = ?
            ORDER BY c.id DESC
        ");
        $stmt->execute([$mahasiswaId]);
        return $stmt->fetchAll();
    }

    public function getAllWithDetails(): array
    {
        $sql = "
            SELECT c.*, m.nama AS nama_mahasiswa, m.nim, a.posisi, p.nama_perusahaan
            FROM certificates c
            JOIN active_interns a ON c.active_intern_id = a.id
            JOIN mahasiswa m ON a.mahasiswa_id = m.id
            JOIN perusahaan p ON a.perusahaan_id = p.id
            ORDER BY c.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }
}
