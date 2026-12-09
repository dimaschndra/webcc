<?php

namespace App\Models;

use App\Core\Model;

class ActiveIntern extends Model
{
    public function countByMahasiswa(int $mahasiswaId, string $status = 'ongoing'): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM active_interns WHERE mahasiswa_id = ? AND status = ?');
        $stmt->execute([$mahasiswaId, $status]);
        return (int) $stmt->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM active_interns WHERE status = ?');
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public function getAllWithDetails(): array
    {
        $sql = "
            SELECT ai.*, m.nama AS nama_mahasiswa, m.nim, m.universitas, m.program_studi,
                   p.nama_perusahaan
            FROM active_interns ai
            JOIN mahasiswa m ON ai.mahasiswa_id = m.id
            JOIN perusahaan p ON ai.perusahaan_id = p.id
            ORDER BY ai.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function getAlumni(): array
    {
        $sql = "
            SELECT ai.*, m.nama AS nama_mahasiswa, m.universitas, m.program_studi,
                   p.nama_perusahaan, p.industri
            FROM active_interns ai
            JOIN mahasiswa m ON ai.mahasiswa_id = m.id
            JOIN perusahaan p ON ai.perusahaan_id = p.id
            WHERE ai.status IN ('completed', 'ongoing')
            ORDER BY ai.tanggal_selesai DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function createFromApplication(array $app): void
    {
        $stmt = $this->db->prepare("
            SELECT id FROM active_interns
            WHERE mahasiswa_id = ? AND internship_id = ? AND perusahaan_id = ?
        ");
        $stmt->execute([$app['mahasiswa_id'], $app['internship_id'], $app['perusahaan_id']]);
        if ($stmt->fetch()) {
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO active_interns (mahasiswa_id, internship_id, perusahaan_id, posisi, tanggal_mulai, tanggal_selesai, status, progres)
            VALUES (?, ?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 'ongoing', 0)
        ");
        $stmt->execute([
            $app['mahasiswa_id'],
            $app['internship_id'],
            $app['perusahaan_id'],
            $app['posisi'],
        ]);
    }
}
