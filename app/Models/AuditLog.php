<?php

namespace App\Models;

use App\Core\Model;

class AuditLog extends Model
{
    public function record(?int $userId, string $action, ?string $tableName = null, ?string $recordId = null, ?string $description = null): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO audit_logs (user_id, action, table_name, record_id, description)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $action, $tableName, $recordId, $description]);
    }
}
