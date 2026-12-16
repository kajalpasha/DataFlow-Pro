<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;

$user = Auth::user();
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?= View::escape($title ?? 'Dashboard') ?> · DataFlow Pro</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
		<link href="/assets/css/app.css" rel="stylesheet">
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	</head>
	<body>
		<div class="app-shell">
			<aside class="sidebar">
				<a class="brand" href="/dashboard"><span class="brand-mark">D</span> DataFlow <b>Pro</b></a>
				<div class="nav-caption">WORKSPACE</div>
				<a class="nav-link active" href="/dashboard">▦ <span>Overview</span></a>
				<a class="nav-link disabled" href="#">⇄ <span>API Connections</span></a>
				<a class="nav-link disabled" href="#">⇧ <span>Data Imports</span></a>
				<a class="nav-link disabled" href="#">⇩ <span>Data Exports</span></a>
				<a class="nav-link disabled" href="#">⌘ <span>Workflows</span></a>
				<a class="nav-link disabled" href="#">◷ <span>Scheduler</span></a>
				<div class="nav-caption mt-4">INSIGHTS</div>
				<a class="nav-link disabled" href="#">▥ <span>Analytics</span></a>
				<a class="nav-link disabled" href="#">☷ <span>Activity Logs</span></a>

				<div class="sidebar-bottom">
					<div class="user-mini">
						<div class="avatar">
							<?= strtoupper(substr($user['name'] ?? 'U',0,1)) ?>
						</div>
						<div>
							<strong><?= View::escape($user['name'] ?? 'User') ?></strong>
							<small><?= View::escape($user['role'] ?? 'Member') ?></small>
						</div>
					</div>
					
					<form method="post" action="/logout">
						<?= Csrf::field() ?><button class="btn btn-sm btn-outline-light w-100 mt-3">Sign out</button>
					</form>
				</div>
			</aside>
			
			<main class="main-content">
				<header class="topbar">
					<div>
						<span class="text-secondary small">WORKSPACE /</span>
						<strong><?= View::escape($title ?? 'Overview') ?></strong>
					</div>
					<div class="topbar-right">
						<span class="status-dot"></span>
						<span class="small text-secondary">System operational</span>
					</div>
				</header>
				<div class="content-wrap"><?= $content ?? '' ?></div>
			</main>
		</div>
		
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	</body>
</html>
