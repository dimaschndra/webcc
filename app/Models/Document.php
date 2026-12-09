<?php

namespace App\Models;

use App\Core\Model;

class Document extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM documents')->fetchColumn();
    }

    public function getByPerusahaan(int $perusahaanId): array
    {
        $stmt = $this->db->prepare("
            SELECT ad.*, a.status AS application_status, m.nama AS nama_mahasiswa, m.nim, i.posisi
            FROM application_documents ad
            JOIN applications a ON ad.application_id = a.id
            JOIN internships i ON a.internship_id = i.id
            JOIN mahasiswa m ON a.mahasiswa_id = m.id
            WHERE i.perusahaan_id = ?
            ORDER BY ad.uploaded_at DESC
        ");
        $stmt->execute([$perusahaanId]);
        return $stmt->fetchAll();
    }

    public function getAllGeneral(): array
    {
        $sql = "
            SELECT d.*, u.email
            FROM documents d
            JOIN users u ON d.user_id = u.id
            ORDER BY d.id DESC
        ";
        return $this->db->query($sql)->fetchAll();
    }
}
