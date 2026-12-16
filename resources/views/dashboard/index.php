<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

use App\Core\View;

ob_start();
?>
<div class="page-heading">
	<div>
		<div class="eyebrow">YOUR WORKSPACE</div>
		
		<h1>Overview</h1>
		<p>Monitor your integrations, processing activity and automation.</p>
	</div>
	
	<button class="btn btn-primary" disabled title="Available in the API module release">+ New connection</button>
</div>

<div class="alert alert-info border-0 rounded-4">
	<strong>Welcome to DataFlow Pro.</strong> Your platform foundation is running. Integration and workflow modules will be enabled in upcoming releases.
</div>

<div class="row g-3 mb-4">
	<?php foreach ([['API Connections',$counts['connections'],'↔','blue'],['Jobs Processed',$counts['jobs'],'◷','violet'],['Active Workflows',$counts['workflows'],'⌘','green'],['Records Stored',$counts['records'],'▤','orange']] as [$label,$value,$icon,$color]): ?>
		<div class="col-12 col-sm-6 col-xl-3">
			<div class="metric-card">
				<div class="metric-top">
					<span><?= View::escape($label) ?></span>
					<span class="metric-icon <?= $color ?>"><?= $icon ?></span>
				</div>
				<div class="metric-value"><?= number_format($value) ?></div>
				<div class="metric-foot">Workspace total</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<div class="row g-3">
	<div class="col-12 col-xl-8">
		<div class="panel-card h-100">
			<div class="panel-heading">
				<div>
					<h5>Processing activity</h5>
					<p>Job execution volume will appear here.</p>
				</div>
				<span class="soft-pill">Overview</span>
			</div>
			<div class="chart-placeholder">
				<div class="chart-bars">
					<?php foreach ([35,55,42,75,50,88,62,72,48,94,65,80] as $height): ?>
						<span style="height:<?= $height ?>%"></span>
					<?php endforeach; ?>
				</div>
				<div class="chart-labels">
					<span>Week 1</span>
					<span>Week 2</span>
					<span>Week 3</span>
					<span>Week 4</span>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-xl-4">
		<div class="panel-card h-100">
			<div class="panel-heading">
				<div>
					<h5>Platform readiness</h5>
					<p>Foundation release checklist</p>
				</div>
			</div>
			<div class="readiness">
				<div>
					<span class="check">✓</span>
					<span>Custom MVC foundation</span>
					<b>Ready</b>
				</div>
				<div>
					<span class="check">✓</span>
					<span>Tenant-aware sessions</span>
					<b>Ready</b>
				</div>
				<div>
					<span class="check">✓</span>
					<span>Database schema</span>
					<b>Ready</b>
				</div>
				<div>
					<span class="pending">○</span>
					<span>API processing engine</span>
					<b class="text-muted">Next</b>
				</div>
				<div>
					<span class="pending">○</span>
					<span>Workflow automation</span>
					<b class="text-muted">Planned</b>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="panel-card mt-3">
	<div class="panel-heading">
		<div>
			<h5>Recent jobs</h5>
			<p>Latest background processing activity</p>
		</div>
		<span class="soft-pill">Last 8 jobs</span>
	</div>
	<div class="table-responsive">
		<table class="table align-middle">
			<thead>
				<tr>
					<th>JOB ID</th>
					<th>TYPE</th>
					<th>STATUS</th>
					<th>CREATED</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!$recentJobs): ?>
					<tr>
						<td colspan="4" class="text-center text-secondary py-4">No jobs yet. Queue activity will appear here.</td>
					</tr>
				<?php else: foreach ($recentJobs as $job): ?>
					<tr>
						<td>#<?= (int)$job['id'] ?></td>
						<td><?= View::escape($job['job_type']) ?></td>
						<td><span class="badge text-bg-light"><?= View::escape($job['status']) ?></span></td>
						<td><?= View::escape($job['created_at']) ?></td>
					</tr>
				<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php
$content = ob_get_clean();
$title = 'Overview';

require dirname(__DIR__) . '/layouts/app.php';
