<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class TenantRepository
{
    public function __construct(private Database $db) {}

    public function findActiveMembership(string $email): ?array
    {
        $sql = "SELECT u.id, u.name, u.email, u.password_hash, t.id AS tenant_id,
                       r.name AS role_name
                FROM users u
                JOIN tenant_users tu ON tu.user_id = u.id
                JOIN tenants t ON t.id = tu.tenant_id
                JOIN roles r ON r.id = tu.role_id
                WHERE u.email = :email AND u.status = 'active'
                  AND t.status = 'active' AND tu.status = 'active'
                ORDER BY t.id LIMIT 1";
        
		$stmt = $this->db->pdo()->prepare($sql);
        $stmt->execute(['email' => $email]);
        
		return $stmt->fetch() ?: null;
    }
}
