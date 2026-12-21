<?php
defined('BASEPATH') or exit('No direct script access allowed');
/** @var array $packages @var bool $signed_in */
$base = base_url();
$signin = $base . 'customer-login';
$signup = $base . 'customer-register';
$contact = 'mailto:' . SUPPORT_EMAIL . '?subject=' . rawurlencode(APP_NAME . ' plans');
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= APP_NAME ?> | Turn every lead into a closed deal</title>
	<meta name="description" content="<?= APP_NAME ?> keeps your leads, agents, tasks and follow-ups in one place. Start a free <?= TRIAL_DAYS ?>-day trial, no card needed.">
	<meta name="author" content="<?= MAKER_NAME ?>">
	<?= favicon_tags() ?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		:root {
			--blue: #2453d6; --blue-dark: #1a3ea8; --lagoon: #12a6bf; --lagoon-deep: #0e8fa6;
			--ink: #0f1e3d; --coral: #ff7a45; --mist: #eaf0ff; --muted: #55607a; --line: #e3e8f4; --bg: #f7f9fd;
			--radius: 16px; --shadow: 0 12px 36px rgba(15, 30, 61, .10);
		}
		* { box-sizing: border-box; }
		html { scroll-behavior: smooth; }
		body { margin: 0; font-family: "Poppins", "Segoe UI", system-ui, sans-serif; color: var(--ink); background: #fff; line-height: 1.6; -webkit-font-smoothing: antialiased; }
		a { color: inherit; }
		img { max-width: 100%; display: block; }
		.container { width: min(1160px, 100% - 40px); margin-inline: auto; }
		.btn { display: inline-flex; align-items: center; gap: 8px; padding: 13px 22px; border-radius: 12px; font-weight: 600; font-size: 15px; text-decoration: none; transition: background .2s, transform .2s, box-shadow .2s; }
		.btn-primary { background: var(--blue); color: #fff; box-shadow: 0 8px 20px rgba(36, 83, 214, .28); }
		.btn-primary:hover { background: var(--blue-dark); transform: translateY(-1px); }
		.btn-ghost { color: var(--ink); background: #fff; border: 1px solid var(--line); }
		.btn-ghost:hover { border-color: var(--blue); color: var(--blue); }
		.btn-light { background: #fff; color: var(--blue); }
		.btn-light:hover { background: var(--mist); }
		:focus-visible { outline: 3px solid rgba(36, 83, 214, .45); outline-offset: 3px; border-radius: 6px; }

		/* Header */
		header { position: sticky; top: 0; z-index: 20; background: rgba(255, 255, 255, .92); backdrop-filter: blur(8px); border-bottom: 1px solid transparent; transition: border-color .2s; }
		header.scrolled { border-color: var(--line); }
		.nav { display: flex; align-items: center; justify-content: space-between; height: 74px; gap: 24px; }
		.nav .logo img { height: 38px; width: auto; }
		.nav ul { display: flex; gap: 30px; list-style: none; margin: 0; padding: 0; }
		.nav ul a { text-decoration: none; font-size: 15px; color: var(--muted); font-weight: 500; }
		.nav ul a:hover { color: var(--blue); }
		.nav .actions { display: flex; gap: 10px; align-items: center; }
		.nav .signin { text-decoration: none; font-weight: 600; padding: 10px 14px; }
		.nav .signin:hover { color: var(--blue); }

		/* Hero */
		.hero { position: relative; overflow: hidden; padding: 72px 0 90px; background:
			radial-gradient(900px 420px at 85% 10%, rgba(18, 166, 191, .12), transparent 60%),
			radial-gradient(700px 380px at 5% 90%, rgba(36, 83, 214, .10), transparent 60%), var(--bg); }
		.hero .grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 56px; align-items: center; }
		.eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--blue); background: var(--mist); padding: 6px 12px; border-radius: 999px; }
		.eyebrow .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--coral); }
		h1 { font-size: clamp(36px, 5vw, 56px); line-height: 1.1; letter-spacing: -.02em; margin: 18px 0 18px; }
		h1 .accent { background: linear-gradient(90deg, var(--blue), var(--lagoon)); -webkit-background-clip: text; background-clip: text; color: transparent; }
		.lead { font-size: 18px; color: var(--muted); max-width: 540px; margin: 0 0 30px; }
		.cta-row { display: flex; flex-wrap: wrap; gap: 12px; }
		.fineprint { margin-top: 16px; font-size: 14px; color: var(--muted); display: flex; gap: 18px; flex-wrap: wrap; }
		.fineprint span::before { content: "\2713"; color: var(--lagoon-deep); font-weight: 700; margin-right: 6px; }
		.hero-art { border-radius: 22px; overflow: hidden; box-shadow: var(--shadow); aspect-ratio: 673 / 600; background: url(<?= $base ?>assets/img/velora/login-art.svg) center top / cover no-repeat; }

		/* Sections */
		section { padding: 92px 0; }
		.section-head { text-align: center; max-width: 680px; margin: 0 auto 52px; }
		.section-head .kicker { font-size: 13px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--lagoon-deep); }
		h2 { font-size: clamp(28px, 3.4vw, 40px); line-height: 1.2; letter-spacing: -.01em; margin: 10px 0 14px; }
		.section-head p { color: var(--muted); font-size: 17px; margin: 0; }

		.features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
		.feature { padding: 28px; border: 1px solid var(--line); border-radius: var(--radius); background: #fff; transition: box-shadow .2s, transform .2s; }
		.feature:hover { box-shadow: var(--shadow); transform: translateY(-3px); }
		.feature .icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; background: linear-gradient(135deg, var(--blue), var(--lagoon)); color: #fff; margin-bottom: 18px; }
		.feature .icon svg { width: 24px; height: 24px; }
		.feature h3 { font-size: 18px; margin: 0 0 8px; }
		.feature p { margin: 0; color: var(--muted); font-size: 15px; }
		.tag { display: inline-block; font-size: 11px; font-weight: 700; color: #c2410c; background: #fff0e9; border-radius: 999px; padding: 2px 8px; margin-left: 6px; vertical-align: middle; }

		.steps { background: var(--bg); }
		.step-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; counter-reset: step; }
		.step { background: #fff; border-radius: var(--radius); padding: 30px; box-shadow: 0 2px 10px rgba(15, 30, 61, .05); position: relative; }
		.step::before { counter-increment: step; content: counter(step); width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; font-weight: 700; color: #fff; background: var(--ink); margin-bottom: 16px; }
		.step:last-child::before { background: var(--coral); }
		.step h3 { margin: 0 0 8px; font-size: 18px; }
		.step p { margin: 0; color: var(--muted); font-size: 15px; }

		.plans { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 22px; align-items: stretch; }
		.plan { border: 1px solid var(--line); border-radius: var(--radius); padding: 30px; display: flex; flex-direction: column; background: #fff; }
		.plan.trial { background: linear-gradient(160deg, var(--blue-dark), var(--blue) 55%, var(--lagoon)); color: #fff; border: 0; box-shadow: var(--shadow); }
		.plan h3 { margin: 0; font-size: 18px; }
		.plan .price { font-size: 36px; font-weight: 700; margin: 12px 0 4px; letter-spacing: -.01em; }
		.plan .price small { font-size: 15px; font-weight: 500; opacity: .75; }
		.plan .desc { font-size: 14px; color: var(--muted); min-height: 44px; margin: 0 0 18px; }
		.plan.trial .desc { color: rgba(255, 255, 255, .85); }
		.plan ul { list-style: none; padding: 0; margin: 0 0 26px; display: grid; gap: 10px; font-size: 15px; flex: 1; }
		.plan li::before { content: "\2713"; font-weight: 700; color: var(--lagoon-deep); margin-right: 8px; }
		.plan.trial li::before { color: #bff4ff; }
		.plan li.off { opacity: .7; }
		.plan li.off::before { content: "\2715"; color: #ffd2bf; }
		.plan .btn { justify-content: center; }
		.plans-note { text-align: center; color: var(--muted); font-size: 14px; margin-top: 22px; }

		.faq { max-width: 780px; margin: 0 auto; display: grid; gap: 12px; }
		details { border: 1px solid var(--line); border-radius: 12px; padding: 18px 22px; background: #fff; }
		summary { cursor: pointer; font-weight: 600; list-style: none; display: flex; justify-content: space-between; gap: 16px; }
		summary::-webkit-details-marker { display: none; }
		summary::after { content: "+"; font-size: 22px; line-height: 1; color: var(--blue); }
		details[open] summary::after { content: "\2212"; }
		details p { margin: 12px 0 0; color: var(--muted); }

		.cta-band { padding: 0 0 92px; }
		.cta-box { border-radius: 24px; padding: 56px; color: #fff; display: flex; justify-content: space-between; align-items: center; gap: 28px; flex-wrap: wrap;
			background: url(<?= $base ?>assets/img/velora/header-banner.svg) center / cover no-repeat; box-shadow: var(--shadow); }
		.cta-box h2 { margin: 0 0 6px; }
		.cta-box p { margin: 0; opacity: .9; }

		footer { border-top: 1px solid var(--line); padding: 36px 0; color: var(--muted); font-size: 14px; }
		footer .row { display: flex; justify-content: space-between; align-items: center; gap: 20px; flex-wrap: wrap; }
		footer nav { display: flex; gap: 22px; flex-wrap: wrap; }
		footer a { text-decoration: none; }
		footer a:hover { color: var(--blue); }
		footer img { height: 30px; width: auto; }
		footer .footer-end { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
		footer .maker { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); padding-left: 18px; border-left: 1px solid var(--line); }
		footer .maker img { height: 38px; width: auto; }
		footer .maker:hover { color: var(--ink); }

		@media (max-width: 960px) {
			.hero .grid, .features, .step-grid { grid-template-columns: 1fr 1fr; }
			.hero .grid { grid-template-columns: 1fr; }
			.nav ul { display: none; }
		}
		@media (max-width: 640px) {
			.features, .step-grid { grid-template-columns: 1fr; }
			section { padding: 68px 0; }
			.cta-box { padding: 36px 26px; }
			.nav .signin { display: none; }
			footer .maker { padding-left: 0; border-left: 0; }
			.hero { padding-top: 48px; }
		}
		@media (prefers-reduced-motion: reduce) { * { transition: none !important; scroll-behavior: auto !important; } }
	</style>
</head>

<body>
	<header id="top">
		<div class="container nav">
			<a class="logo" href="<?= $base ?>" aria-label="<?= APP_NAME ?> home"><img src="<?= $base ?>assets/img/brand/logo.png" alt="<?= APP_NAME ?>"></a>
			<ul>
				<li><a href="#features">Features</a></li>
				<li><a href="#how">How it works</a></li>
				<li><a href="#plans">Plans</a></li>
				<li><a href="#faq">FAQ</a></li>
			</ul>
			<div class="actions">
				<?php if ($signed_in) : ?>
					<a class="btn btn-primary" href="<?= $base ?>customer-dashboard">Go to dashboard</a>
				<?php else : ?>
					<a class="signin" href="<?= $signin ?>">Sign in</a>
					<a class="btn btn-primary" href="<?= $signup ?>">Start free trial</a>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<main>
		<section class="hero" aria-labelledby="hero-title">
			<div class="container grid">
				<div>
					<span class="eyebrow"><span class="dot"></span>Free for <?= TRIAL_DAYS ?> days, no card needed</span>
					<h1 id="hero-title">Turn every lead into a <span class="accent">closed deal</span></h1>
					<p class="lead"><?= APP_NAME ?> keeps your leads, agents, tasks and follow-ups in one place, so nothing slips through the cracks and your team always knows who to call next.</p>
					<div class="cta-row">
						<a class="btn btn-primary" href="<?= $signup ?>">Start your free trial</a>
						<a class="btn btn-ghost" href="<?= $signin ?>">Sign in</a>
					</div>
					<div class="fineprint"><span>Set up in minutes</span><span>Invite your agents</span><span>Import your leads</span></div>
				</div>
				<div class="hero-art" role="img" aria-label="<?= APP_NAME ?> pipeline board with lead stages, a chart and a contact card"></div>
			</div>
		</section>

		<section id="features" aria-labelledby="features-title">
			<div class="container">
				<div class="section-head">
					<span class="kicker">Features</span>
					<h2 id="features-title">Everything your sales team needs</h2>
					<p>From the first enquiry to the signed deal, every step is tracked, assigned and followed up.</p>
				</div>
				<div class="features">
					<article class="feature">
						<div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="M17 11l2 2 4-4"/></svg></div>
						<h3>Lead management</h3>
						<p>Capture, import and organise leads by project, status and source. Filter in seconds and bulk-edit in one go.</p>
					</article>
					<article class="feature">
						<div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7" cy="7" r="3"/><circle cx="17" cy="7" r="3"/><path d="M3 20a4 4 0 0 1 8 0M13 20a4 4 0 0 1 8 0"/></svg></div>
						<h3>Agents and assignment</h3>
						<p>Invite your agents, assign or reassign leads, and see who is working on what, all from one dashboard.</p>
					</article>
					<article class="feature">
						<div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M8 2v4M16 2v4M3 10h18M8 15l2 2 4-4"/></svg></div>
						<h3>Tasks and calendar</h3>
						<p>Schedule follow-ups against each lead, track completion, and keep every deadline on a shared calendar.</p>
					</article>
					<article class="feature">
						<div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></div>
						<h3>Email templates</h3>
						<p>Save your best emails as templates, send one-off or bulk emails from your own address, and keep a log of everything sent.</p>
					</article>
					<article class="feature">
						<div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></div>
						<h3>Calls and SMS <span class="tag">Paid plans</span></h3>
						<p>Get your own business number, call leads from the browser, send SMS and keep recordings with every lead.</p>
					</article>
					<article class="feature">
						<div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></div>
						<h3>Dashboard and lead sources</h3>
						<p>See leads, tasks and activity at a glance, and pull leads straight in from your Facebook lead forms.</p>
					</article>
				</div>
			</div>
		</section>

		<section id="how" class="steps" aria-labelledby="how-title">
			<div class="container">
				<div class="section-head">
					<span class="kicker">How it works</span>
					<h2 id="how-title">Up and running today</h2>
					<p>No sales call, no credit card. Try everything first, then pick a plan that fits.</p>
				</div>
				<div class="step-grid">
					<div class="step">
						<h3>Create your free account</h3>
						<p>Sign up in under a minute. Your <?= TRIAL_DAYS ?>-day trial starts right away.</p>
					</div>
					<div class="step">
						<h3>Add your leads and team</h3>
						<p>Import a spreadsheet of leads, set up your projects and invite up to <?= TRIAL_AGENTS ?> agents during the trial.</p>
					</div>
					<div class="step">
						<h3>Choose a plan with us</h3>
						<p>When you're ready, contact our team. We'll set up your plan and unlock calls, SMS and more seats.</p>
					</div>
				</div>
			</div>
		</section>

		<section id="plans" aria-labelledby="plans-title">
			<div class="container">
				<div class="section-head">
					<span class="kicker">Plans</span>
					<h2 id="plans-title">Simple plans that grow with you</h2>
					<p>Start free. When you're ready to continue, our team sets up your plan directly with you.</p>
				</div>
				<div class="plans">
					<div class="plan trial">
						<h3>Free trial</h3>
						<div class="price">$0 <small>/ <?= TRIAL_DAYS ?> days</small></div>
						<p class="desc">Everything you need to try <?= APP_NAME ?> with your team.</p>
						<ul>
							<li>Leads, projects and tasks</li>
							<li>Up to <?= TRIAL_AGENTS ?> agents</li>
							<li><?= TRIAL_EMAIL_BALANCE ?> emails</li>
							<li class="off">Calls, SMS and phone numbers</li>
						</ul>
						<a class="btn btn-light" href="<?= $signup ?>">Start free trial</a>
					</div>
					<?php foreach ($packages as $p) : ?>
						<div class="plan">
							<h3><?= html_escape($p['package_name']) ?></h3>
							<div class="price">$<?= rtrim(rtrim(number_format((float) $p['package_price'], 2), '0'), '.') ?> <small>/ month</small></div>
							<p class="desc"><?= html_escape((string) $p['short_desc']) ?></p>
							<ul>
								<li><?= number_format((int) $p['no_of_agents']) ?> agents</li>
								<li><?= number_format((int) $p['no_of_email']) ?> emails</li>
								<li><?= number_format((int) $p['no_of_sms']) ?> SMS</li>
								<li><?= number_format((int) $p['no_of_calls']) ?> calls and a business number</li>
							</ul>
							<a class="btn btn-ghost" href="<?= $contact . rawurlencode(' - ' . $p['package_name']) ?>">Contact us</a>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="plans-note">Payment is arranged directly with our team; there's nothing to enter online. Questions? <a href="<?= $contact ?>"><?= SUPPORT_EMAIL ?></a></p>
			</div>
		</section>

		<section id="faq" class="steps" aria-labelledby="faq-title">
			<div class="container">
				<div class="section-head">
					<span class="kicker">FAQ</span>
					<h2 id="faq-title">Questions, answered</h2>
				</div>
				<div class="faq">
					<details>
						<summary>Do I need a credit card to start?</summary>
						<p>No. Sign up with your name and email and your <?= TRIAL_DAYS ?>-day trial starts immediately.</p>
					</details>
					<details>
						<summary>What happens when my trial ends?</summary>
						<p>Your account is paused and your data is kept safe. Contact us to choose a plan and we'll reactivate it straight away.</p>
					</details>
					<details>
						<summary>How do I pay for a plan?</summary>
						<p>Our team arranges payment with you directly (for example by bank transfer). Once it's received, we activate your plan from our side; there's no card form in the app.</p>
					</details>
					<details>
						<summary>Are calls and SMS included in the trial?</summary>
						<p>Calls, SMS and buying a business phone number come with paid plans. Everything else, including email, works during the trial.</p>
					</details>
					<details>
						<summary>Can my agents have their own logins?</summary>
						<p>Yes. Each agent gets their own sign-in and sees the leads and tasks assigned to them.</p>
					</details>
				</div>
			</div>
		</section>

		<section class="cta-band" aria-labelledby="cta-title">
			<div class="container">
				<div class="cta-box">
					<div>
						<h2 id="cta-title">Ready to close more deals?</h2>
						<p>Start your free <?= TRIAL_DAYS ?>-day trial today. No card needed.</p>
					</div>
					<a class="btn btn-light" href="<?= $signup ?>">Start free trial</a>
				</div>
			</div>
		</section>
	</main>

	<footer>
		<div class="container row">
			<img src="<?= $base ?>assets/img/brand/logo.png" alt="<?= APP_NAME ?>">
			<nav aria-label="Footer">
				<a href="<?= $signin ?>">Client sign in</a>
				<a href="<?= $base ?>agent-login">Agent sign in</a>
				<a href="<?= $base ?>privacy-policy">Privacy</a>
				<a href="<?= $base ?>terms-and-conditions">Terms</a>
				<a href="<?= $contact ?>">Contact</a>
			</nav>
			<div class="footer-end">
				<span>&copy; <?= date('Y') ?> <?= APP_NAME ?></span>
				<a class="maker" href="<?= MAKER_URL ?>" target="_blank" rel="noopener">
					<span>A product of</span>
					<img src="<?= $base ?>assets/img/brand/360applications-logo.webp" alt="<?= MAKER_NAME ?>" width="106" height="38">
				</a>
			</div>
		</div>
	</footer>

	<script>
		const header = document.querySelector('header');
		const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 8);
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	</script>
</body>

</html>
