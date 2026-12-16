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

use App\Core\Database;
use App\Core\Router;

final class Application
{
    public Router $router;
    public Database $db;
    public string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = $basePath;
        $this->router = new Router();
        $this->db = new Database();
    }

    public function run(): void
    {
        $this->router->dispatch(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'
        );
    }
}
