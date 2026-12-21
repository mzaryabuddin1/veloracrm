<?php
defined('BASEPATH') or exit('No direct script access allowed');
/** @var array $project @var string $state @var int|null $days_left @var array $customer @var string|null $feature */
$c = isset($customer[0]) ? $customer[0] : array();
$active = plan_is_active($state);
$mailto = 'mailto:' . SUPPORT_EMAIL
	. '?subject=' . rawurlencode('Plan for ' . (isset($c['brokerage_name']) ? $c['brokerage_name'] : 'my account') . ' (' . APP_NAME . ')')
	. '&body=' . rawurlencode("Hi,\n\nI'd like to set up a plan for my account " . (isset($c['email']) ? $c['email'] : '') . ".\n\nThanks");
$fmt = function ($d) { return $d ? date('j M Y', strtotime($d)) : ''; };
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Your plan | <?= APP_NAME ?></title>
	<?= favicon_tags() ?>
	<style>
		:root { --blue: #2453d6; --blue-dark: #1a3ea8; --lagoon: #12a6bf; --ink: #0f1e3d; --coral: #ff7a45; --mist: #eaf0ff; --muted: #5b6478; }
		* { box-sizing: border-box; }
		body { margin: 0; font-family: "Segoe UI", system-ui, -apple-system, Roboto, Arial, sans-serif; color: var(--ink); background: #f5f7fc; }
		.wrap { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }
		.art { background: url(<?= base_url() ?>assets/img/velora/register-panel.svg) center/cover no-repeat; }
		main { display: flex; align-items: center; justify-content: center; padding: 48px 24px; }
		.card { width: 100%; max-width: 520px; }
		.logo { height: 44px; margin-bottom: 36px; }
		.badge { display: inline-block; font-size: 12px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; padding: 5px 10px; border-radius: 999px; background: var(--mist); color: var(--blue); }
		.badge.off { background: #fff0e9; color: #c2410c; }
		h1 { font-size: 30px; line-height: 1.2; margin: 14px 0 10px; }
		p { color: var(--muted); line-height: 1.6; margin: 0 0 14px; }
		.notice { background: #fff; border-left: 4px solid var(--coral); border-radius: 10px; padding: 14px 16px; margin: 18px 0; box-shadow: 0 2px 10px rgba(15, 30, 61, .06); }
		.notice p { margin: 0; color: var(--ink); }
		.stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin: 22px 0; }
		.stat { background: #fff; border-radius: 12px; padding: 14px 10px; text-align: center; box-shadow: 0 2px 10px rgba(15, 30, 61, .06); }
		.stat b { display: block; font-size: 22px; }
		.stat span { font-size: 12px; color: var(--muted); }
		.actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
		.btn { display: inline-block; padding: 12px 20px; border-radius: 10px; font-weight: 600; text-decoration: none; font-size: 15px; }
		.btn.primary { background: var(--blue); color: #fff; }
		.btn.primary:hover { background: var(--blue-dark); }
		.btn.ghost { color: var(--ink); border: 1px solid #d6dcea; background: #fff; }
		.small { font-size: 13px; margin-top: 22px; }
		.small a { color: var(--blue); }
		@media (max-width: 860px) { .wrap { grid-template-columns: 1fr; } .art { display: none; } .stats { grid-template-columns: repeat(2, 1fr); } }
	</style>
</head>

<body>
	<div class="wrap">
		<main>
			<div class="card">
				<img class="logo" src="<?= base_url() ?>assets/img/brand/logo.png" alt="<?= APP_NAME ?>">

				<?php if ($state === 'trial') : ?>
					<span class="badge">Free trial</span>
					<h1><?= $days_left ?> day<?= $days_left == 1 ? '' : 's' ?> left in your trial</h1>
					<p>Your trial ends on <strong><?= $fmt($project['demo_end_date']) ?></strong>. To keep using <?= APP_NAME ?> after that, contact us and we'll set up a plan for you. Payment is handled directly with our team.</p>
				<?php elseif ($state === 'trial_expired') : ?>
					<span class="badge off">Trial ended</span>
					<h1>Your free trial has ended</h1>
					<p>Thanks for trying <?= APP_NAME ?>. Your leads and data are safe. Contact us to choose a plan; we'll reactivate your account as soon as it's set up.</p>
				<?php elseif ($state === 'paid_expired') : ?>
					<span class="badge off">Plan expired</span>
					<h1>Your plan expired on <?= $fmt($project['plan_expires_at']) ?></h1>
					<p>Your data is safe. Contact us to renew and we'll reactivate your account.</p>
				<?php else : ?>
					<span class="badge">Active plan</span>
					<h1><?= html_escape(!empty($c['package_name']) ? $c['package_name'] : 'Paid plan') ?></h1>
					<p><?= $project['plan_expires_at'] ? 'Valid until <strong>' . $fmt($project['plan_expires_at']) . '</strong>.' : 'Your plan is active.' ?> To change your plan or add more balance, contact us.</p>
				<?php endif; ?>

				<?php if ($feature === 'paid') : ?>
					<div class="notice"><p><strong>Calls, SMS and phone numbers are part of paid plans.</strong> Contact us to upgrade and we'll switch them on for your account.</p></div>
				<?php elseif ($feature === 'twilio') : ?>
					<div class="notice"><p><strong>Calling and SMS aren't configured on this server yet.</strong> Please contact support.</p></div>
				<?php endif; ?>

				<?php if ($active) : ?>
					<div class="stats">
						<div class="stat"><b><?= (int) $project['email_balance'] ?></b><span>Emails</span></div>
						<div class="stat"><b><?= (int) $project['sms_balance'] ?></b><span>SMS</span></div>
						<div class="stat"><b><?= (int) $project['call_balance'] ?></b><span>Calls</span></div>
						<div class="stat"><b><?= (int) $project['no_of_agents'] ?></b><span>Agent seats left</span></div>
					</div>
				<?php endif; ?>

				<div class="actions">
					<a class="btn primary" href="<?= $mailto ?>">Contact us to <?= $state === 'paid' ? 'change plan' : 'upgrade' ?></a>
					<?php if ($active) : ?>
						<a class="btn ghost" href="<?= base_url() ?>customer-dashboard">Back to dashboard</a>
					<?php else : ?>
						<a class="btn ghost" href="<?= base_url() ?>customer-logout">Sign out</a>
					<?php endif; ?>
				</div>
				<p class="small">Questions? Email <a href="<?= $mailto ?>"><?= SUPPORT_EMAIL ?></a>.</p>
				<p class="small"><?= maker_credit() ?></p>
			</div>
		</main>
		<div class="art" aria-hidden="true"></div>
	</div>
</body>

</html>
