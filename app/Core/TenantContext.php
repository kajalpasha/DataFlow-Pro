<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace App\Core;

final class TenantContext
{
    public static function id(): ?int
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        
		return isset($_SESSION['tenant_id']) ? (int) $_SESSION['tenant_id'] : null;
    }

    public static function requireId(): int
    {
        $id = self::id();
        
		if (!$id) {
            http_response_code(403);
            throw new \RuntimeException('A tenant context is required.');
        }
		
        return $id;
    }
}
