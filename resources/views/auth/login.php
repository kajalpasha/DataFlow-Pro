<?php
/*
 * @version    0.1.0
 * @package    DataFlow Pro
 * @author     Nasim Kajal <nasimkajal@gmail.com>
 * @copyright  2026 Nasim Kajal
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

use App\Core\Csrf; use App\Core\View; ?>

<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Sign in · DataFlow Pro</title>
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
		<link href="/assets/css/app.css" rel="stylesheet">
	</head>
	
	<body class="auth-page">
		<div class="auth-card">
			<a class="brand justify-content-center mb-4" href="/">
				<span class="brand-mark">D</span> DataFlow <b>Pro</b>
			</a>
			
			<h2>Welcome back</h2>
			<p class="text-secondary mb-4">Sign in to your data workspace.</p>

			<?php if ($error): ?>
				<div class="alert alert-danger"><?= View::escape($error) ?></div>
			<?php endif; ?>

			<form method="post" action="/login">
				<?= Csrf::field() ?>
				<div class="mb-3">
					<label class="form-label">Email address</label>
					<input class="form-control form-control-lg" type="email" name="email" required autocomplete="username" />
				</div>
				<div class="mb-4">
					<label class="form-label">Password</label>
					<input class="form-control form-control-lg" type="password" name="password" required autocomplete="current-password" />
				</div>
				<button class="btn btn-primary btn-lg w-100">Sign in</button>
			</form>
			
			<div class="text-center small text-secondary mt-4">DataFlow Pro · Secure workspace access</div>
		</div>
	</body>
</html>
