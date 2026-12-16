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

final class Auth
{
    public static function user(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        
		return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function requireLogin(): void
    {
        if (!self::check())
		{
            header('Location: /login');
            exit;
        }
    }

    public static function login(array $user, int $tenantId): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        
		session_regenerate_id(true);
        
		$_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role_name'] ?? 'Member',
        ];
        $_SESSION['tenant_id'] = $tenantId;
    }

    public static function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        
		$_SESSION = [];
        
		if (ini_get('session.use_cookies'))
		{
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
		
        session_destroy();
    }
}
