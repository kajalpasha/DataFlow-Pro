<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\TenantContext;

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $tenantId = TenantContext::requireId();
        $db = (new Database())->pdo();

        $counts = [];
        foreach ([
            'connections' => 'api_connections',
            'jobs' => 'job_queue',
            'workflows' => 'workflows',
            'records' => 'processed_records',
        ] as $key => $table) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM {$table} WHERE tenant_id = ?");
            $stmt->execute([$tenantId]);
            $counts[$key] = (int) $stmt->fetchColumn();
        }

        $stmt = $db->prepare(
            "SELECT id, job_type, status, created_at FROM job_queue
             WHERE tenant_id = ? ORDER BY id DESC LIMIT 8"
        );
        $stmt->execute([$tenantId]);
        $recentJobs = $stmt->fetchAll();

        $this->view('dashboard/index', compact('counts', 'recentJobs'));
    }
}
