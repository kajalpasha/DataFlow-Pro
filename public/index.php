<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

use App\Core\Application;

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'UTC');

if (session_status() !== PHP_SESSION_ACTIVE)
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    
	session_set_cookie_params([
        'httponly' => true,
        'secure' => (($_ENV['SESSION_SECURE'] ?? 'false') === 'true') || $https,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
	
    session_start();
}

$app = new Application(dirname(__DIR__));
require dirname(__DIR__) . '/routes/web.php';
$app->run();
