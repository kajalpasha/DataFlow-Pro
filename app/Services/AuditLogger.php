<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\TenantContext;

final class AuditLogger
{
    public function __construct(private Database $db) {}

    public function log(string $action, string $entityType, ?int $entityId = null, array $metadata = []): void
    {
        $tenantId = TenantContext::id();
        
		if (!$tenantId) return;

        $stmt = $this->db->pdo()->prepare(
            'INSERT INTO audit_logs (tenant_id, user_id, action, entity_type, entity_id, metadata_json, ip_address, created_at)
             VALUES (:tenant, :user, :action, :type, :entity, :metadata, :ip, NOW())'
        );
		
        $stmt->execute([
            'tenant' => $tenantId,
            'user' => $_SESSION['user']['id'] ?? null,
            'action' => $action,
            'type' => $entityType,
            'entity' => $entityId,
            'metadata' => json_encode($metadata, JSON_THROW_ON_ERROR),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }
}
