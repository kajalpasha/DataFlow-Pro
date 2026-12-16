<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

use App\Controllers\AuthController;
use App\Controllers\DashboardController;

$app->router->get('/', [DashboardController::class, 'index']);
$app->router->get('/login', [AuthController::class, 'loginForm']);
$app->router->post('/login', [AuthController::class, 'login']);
$app->router->post('/logout', [AuthController::class, 'logout']);
$app->router->get('/dashboard', [DashboardController::class, 'index']);
