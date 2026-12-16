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

final class JobQueue
{
    public function __construct(private Database $db) {}

    public function dispatch(int $tenantId, string $type, array $payload, ?string $runAt = null): int
    {
        $stmt = $this->db->pdo()->prepare(
            "INSERT INTO job_queue (tenant_id, job_type, payload_json, status, attempts, available_at, created_at)
             VALUES (:tenant, :type, :payload, 'queued', 0, COALESCE(:run_at, NOW()), NOW())"
        );
		
        $stmt->execute([
            'tenant' => $tenantId,
            'type' => $type,
            'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
            'run_at' => $runAt,
        ]);
		
        return (int) $this->db->pdo()->lastInsertId();
    }
}
