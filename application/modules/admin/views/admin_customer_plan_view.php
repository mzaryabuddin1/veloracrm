<?php
$pagetab = 'Users';
$pagename = 'Client Plan';
/** @var array $customer @var array $project @var string $state @var int|null $days_left @var array $packages @var array $history @var int $agents_used */
$fmt = function ($d) { return $d ? date('j M Y', strtotime($d)) : '-'; };
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
	.plan-stat { background: #f5f7fc; border-radius: 10px; padding: 12px; text-align: center; }
	.plan-stat b { display: block; font-size: 20px; }
	.plan-stat span { font-size: 12px; color: #5b6478; }
	.pkg-preview { background: #eaf0ff; border-radius: 8px; padding: 10px 12px; font-size: 13px; }
</style>
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<div class="hk-pg-header pt-7">
			<a href="<?= base_url() ?>admin-customers" class="small">&larr; All clients</a>
			<h1 class="pg-title mt-2"><?= html_escape($customer['fullname']) ?> <small class="text-muted fs-6"><?= html_escape($customer['brokerage_name']) ?> &middot; <?= html_escape($customer['email']) ?></small></h1>
		</div>

		<div class="row mt-3">
			<div class="col-lg-5">
				<div class="card">
					<div class="card-body">
						<h6 class="text-muted mb-1">Current status</h6>
						<h4 class="mb-1">
							<span class="badge <?= plan_is_active($state) ? ($state === 'paid' ? 'bg-success' : 'bg-primary') : 'bg-danger' ?>"><?= plan_label($state) ?></span>
							<?php if ($state === 'paid' && !empty($customer['pkg'])) : ?>
								<?php foreach ($packages as $p) if ($p['id'] == $customer['pkg']) echo html_escape($p['package_name']); ?>
							<?php endif; ?>
						</h4>
						<p class="text-muted mb-3">
							<?php if ((int) $project['is_demo'] === 1) : ?>
								Trial ends <?= $fmt($project['demo_end_date']) ?><?= $days_left !== null ? " ({$days_left} day(s) left)" : '' ?>.
							<?php else : ?>
								<?= $project['plan_expires_at'] ? 'Valid until ' . $fmt($project['plan_expires_at']) . ($days_left !== null ? " ({$days_left} day(s) left)" : '') : 'No end date.' ?>
							<?php endif; ?>
						</p>
						<div class="row g-2">
							<div class="col-3"><div class="plan-stat"><b><?= (int) $project['email_balance'] ?></b><span>Emails</span></div></div>
							<div class="col-3"><div class="plan-stat"><b><?= (int) $project['sms_balance'] ?></b><span>SMS</span></div></div>
							<div class="col-3"><div class="plan-stat"><b><?= (int) $project['call_balance'] ?></b><span>Calls</span></div></div>
							<div class="col-3"><div class="plan-stat"><b><?= (int) $project['no_of_agents'] ?></b><span>Seats left</span></div></div>
						</div>
						<p class="small text-muted mt-2 mb-0"><?= $agents_used ?> agent(s) created. Calls, SMS and phone numbers unlock only on an active paid plan.</p>
					</div>
				</div>
			</div>

			<div class="col-lg-7">
				<div class="card">
					<div class="card-body">
						<div class="alert alert-danger d-none" id="error"></div>
						<ul class="nav nav-pills mb-3" role="tablist">
							<li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#assign" type="button">Assign package</button></li>
							<li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#trial" type="button">Extend trial</button></li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane fade show active" id="assign">
								<form class="planform">
									<input type="hidden" name="customer_id" value="<?= (int) $customer['id'] ?>">
									<input type="hidden" name="action" value="assign">
									<p class="small text-muted">Record the offline payment, then activate the package. Balances are set to the package's amounts; agent seats count the agents the client already has.</p>
									<div class="row g-3">
										<div class="col-md-6">
											<label class="form-label">Package <span class="text-danger">*</span></label>
											<select class="form-select" name="package_id" id="package_id" required>
												<option value="">Select a package</option>
												<?php foreach ($packages as $p) : ?>
													<option value="<?= $p['id'] ?>" data-price="<?= $p['package_price'] ?>" data-info="<?= html_escape("{$p['no_of_email']} emails, {$p['no_of_sms']} SMS, {$p['no_of_calls']} calls, {$p['no_of_agents']} agents") ?>"><?= html_escape($p['package_name']) ?> ($<?= $p['package_price'] ?>)</option>
												<?php endforeach; ?>
											</select>
										</div>
										<div class="col-md-6">
											<label class="form-label">Amount received <span class="text-danger">*</span></label>
											<input class="form-control" name="amount" id="amount" type="number" step="0.01" min="0" required>
										</div>
										<div class="col-12"><div class="pkg-preview d-none" id="pkg_info"></div></div>
										<div class="col-md-6">
											<label class="form-label">Valid until</label>
											<input class="form-control" name="valid_until" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= date('Y-m-d', strtotime('+1 month')) ?>">
											<small class="text-muted">Clear it for no end date.</small>
										</div>
										<div class="col-md-6">
											<label class="form-label">Payment note</label>
											<input class="form-control" name="note" maxlength="255" placeholder="e.g. Bank transfer, ref #1234">
										</div>
									</div>
									<button type="submit" class="btn btn-success mt-3">Activate package</button>
								</form>
							</div>
							<div class="tab-pane fade" id="trial">
								<form class="planform">
									<input type="hidden" name="customer_id" value="<?= (int) $customer['id'] ?>">
									<input type="hidden" name="action" value="extend_trial">
									<p class="small text-muted">Puts the account back on a trial (no calls or SMS) until the date you pick.</p>
									<label class="form-label">Trial ends on <span class="text-danger">*</span></label>
									<input class="form-control w-auto" name="trial_until" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
									<button type="submit" class="btn btn-primary mt-3">Set trial end date</button>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card mt-3">
			<div class="card-header"><h6 class="mb-0">Plan history</h6></div>
			<div class="card-body">
				<?php if (!$history) : ?>
					<p class="text-muted mb-0">No packages assigned yet.</p>
				<?php else : ?>
					<div class="table-responsive">
						<table class="table table-sm">
							<thead><tr><th>Date</th><th>Package</th><th>Amount</th><th>Valid until</th><th>Note</th><th>By</th></tr></thead>
							<tbody>
								<?php foreach ($history as $h) : ?>
									<tr>
										<td><?= $fmt($h['created_at']) ?></td>
										<td><?= html_escape($h['package_name']) ?></td>
										<td>$<?= number_format((float) $h['amount'], 2) ?></td>
										<td><?= $fmt($h['valid_until']) ?></td>
										<td><?= html_escape((string) $h['note']) ?></td>
										<td><?= html_escape((string) $h['assigned_by_name']) ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<?php require('common/footer.php'); ?>
<script>
	$("#package_id").on("change", function() {
		const opt = $(this).find(":selected");
		if (!opt.val()) { $("#pkg_info").addClass("d-none"); return; }
		$("#amount").val(opt.data("price"));
		$("#pkg_info").text("Includes " + opt.data("info") + ".").removeClass("d-none");
	});
	$(".planform").on("submit", function(e) {
		e.preventDefault();
		const btn = $(this).find(":submit").prop("disabled", true);
		$("#error").addClass("d-none");
		$.post("<?= base_url() ?>admin-customer-plan-submit", $(this).serialize())
			.done(function(res) {
				let obj = {};
				try { obj = JSON.parse(res); } catch (e) {}
				if (obj.success) {
					toastr.success("Plan updated.", "Saved");
					setTimeout(function() { location.reload(); }, 700);
					return;
				}
				$("#error").html(obj.error || "Something went wrong.").removeClass("d-none");
				btn.prop("disabled", false);
			})
			.fail(function() {
				toastr.error("Could not reach the server.", "Error");
				btn.prop("disabled", false);
			});
	});
</script>
