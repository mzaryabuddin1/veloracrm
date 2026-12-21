<?php
defined('BASEPATH') or exit('No direct script access allowed');
/** @var string $state @var string|null $feature */
$active = plan_is_active($state);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Account status | <?= APP_NAME ?></title>
	<?= favicon_tags() ?>
	<style>
		:root { --blue: #2453d6; --blue-dark: #1a3ea8; --ink: #0f1e3d; --coral: #ff7a45; --mist: #eaf0ff; --muted: #5b6478; }
		body { margin: 0; font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif; color: var(--ink); background: #f5f7fc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; box-sizing: border-box; }
		.card { background: #fff; max-width: 480px; width: 100%; border-radius: 16px; padding: 36px; box-shadow: 0 10px 30px rgba(15, 30, 61, .08); }
		.logo { height: 40px; margin-bottom: 28px; }
		.badge { display: inline-block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; padding: 5px 10px; border-radius: 999px; background: #fff0e9; color: #c2410c; }
		h1 { font-size: 26px; margin: 14px 0 10px; }
		p { color: var(--muted); line-height: 1.6; }
		.btn { display: inline-block; margin-top: 12px; padding: 12px 20px; border-radius: 10px; font-weight: 600; text-decoration: none; background: var(--blue); color: #fff; }
		.btn:hover { background: var(--blue-dark); }
	</style>
</head>

<body>
	<div class="card">
		<img class="logo" src="<?= base_url() ?>assets/img/brand/logo.png" alt="<?= APP_NAME ?>">
		<?php if (!$active) : ?>
			<span class="badge"><?= html_escape(plan_label($state)) ?></span>
			<h1>Your company's account is paused</h1>
			<p>The <?= APP_NAME ?> account you work under is no longer on an active trial or plan. Your leads and tasks are safe. Please ask your account owner to contact us to reactivate it.</p>
			<a class="btn" href="<?= base_url() ?>agent-logout">Sign out</a>
		<?php else : ?>
			<span class="badge">Paid feature</span>
			<h1>Calls and SMS need a paid plan</h1>
			<p>Your company is on a free trial. Calls, SMS and phone numbers are switched on once your account owner upgrades.</p>
			<a class="btn" href="<?= base_url() ?>agent-dashboard">Back to dashboard</a>
		<?php endif; ?>
		<p style="font-size:12px;margin-top:24px"><?= maker_credit() ?></p>
	</div>
</body>

</html>
