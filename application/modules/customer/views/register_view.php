<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Meta Tags -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Start your free trial | Velora CRM</title>
	<meta name="description" content="A modern CRM Dashboard Template with reusable and flexible components for your SaaS web applications by hencework. Based on Bootstrap." />
	<!-- Favicon -->
	<?= favicon_tags() ?>
	<!-- CSS -->
	<link href="<?= base_url() ?>assets/dist/css/style.css?v=velora" rel="stylesheet" type="text/css">
	<!-- jQuery -->
	<script src="<?= base_url() ?>assets/vendors/jquery/dist/jquery.min.js"></script>
	<!-- TOAST -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
	<script>
		// Set the options that I want
		toastr.options = {
			"closeButton": true,
			"newestOnTop": false,
			"progressBar": true,
			"positionClass": "toast-top-right",
			"preventDuplicates": false,
			"onclick": null,
			"showDuration": "300",
			"hideDuration": "1000",
			"timeOut": "5000",
			"extendedTimeOut": "1000",
			"showEasing": "swing",
			"hideEasing": "linear",
			"showMethod": "fadeIn",
			"hideMethod": "fadeOut"
		}
		toastr.success("Welcome!", "On Board!");
	</script>
	<style>
		.registerwrap {
			overflow-x: hidden;
		}

		.signupwrap .form-control {
			height: 45px !important;
			border-color: transparent transparent #2453d6 transparent;
			border-radius: 0px;
		}

		.signupwrap .form-control:hover,
		.signupwrap .form-control:focus {
			border-width: 1px;
			border-radius: 6px;
			border-color: #2453d6 !important;
			box-shadow: none;
		}

		.input-affix-wrapper .input-suffix {
			color: #2453d6 !important;
		}

		.formwrap h4 {
			font-weight: 600;
			font-size: 26px;
			margin: 15px 0px;
		}

		.formwrap p a {
			font-weight: 500;
		}

		.formwrap p {
			font-size: 14px;
		}

		.formwrap {
			border-radius: 20px;
			background: #ffffff;
			padding: 1.5rem 1.5rem;
			max-width: 900px;
			margin: 0 auto;
		}

		.registerfooter {
			background: transparent !important;
		}

		.regbtn {
			margin-top: 25px !important;
			max-width: 380px;
			margin: 0 auto;
			font-size: 18px;
			padding: 8px 0px;
			background: #2453d6;
			border-color: #2453d6;
		}

		.regbtn:hover,
		.regbtn:active,
		.regbtn:focus {
			background: #2453d6ad !important;
			border-color: #2453d6ad !important;
		}

		.formwrap a u {
			color: #2453d6;
		}

		.form-check-input:checked {
			background-color: #2453d6 !important;
			border-color: #2453d6 !important;
		}

		.form-check-input:focus {
			border-color: #2453d6 !important;
		}

		.regcheck input {
			max-width: 20px;
			height: 20px !important;
			width: 100% !important;
			display: inline-block;
			margin-right: 13px;
			border-radius: 5px !important;
		}

		.reglogo {
			max-width: 130px;
			display: block;
			margin: 0 auto;
		}

		.regcheck {
			display: flex;
			align-items: center;
		}

		.registerfooter p {
			mix-blend-mode: multiply;
		}

		@media only screen and (max-width: 991px) {
			.regleftwrap {
				display: none;
			}
		}

		@media only screen and (max-width: 575px) {
			.formwrap {
				box-shadow: none;
			}

			.registerwrap {
				background-image: none;
			}

			.formwrap h4 {
				font-size: 22px;
			}

			.regcheck label.fs-9 {
				font-size: 10px;
			}

			.regbtn {
				font-size: 14px;
			}

			.tool::after {
				font-size: .75em;
				margin-left: -5em;
				width: 10em;
			}
		}

		.regleftbox {
			background: url(/assets/img/velora/register-panel.svg);
			min-height: 100%;
			background-size: cover;
			background-position: bottom center;
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.reginner h1 {
			color: #fff;
			font-size: 60px;
			font-weight: 500;
		}

		.reginner a {
			color: #fff;
			border: 1px solid #ccc;
			border-radius: 8px;
			width: 220px;
			display: inline-block;
			text-align: center;
			padding: 8px 0px;
			font-size: 18px;
			transition: all .3s ease-in-out;
			margin-top: 60px;
		}

		.reginner a:hover {
			color: #2453d6;
			border-color: #2453d6;
			background: #fff;
		}

		.reginner {
			margin-top: -150px;
		}

		#regstr .form-label {
			display: flex;
		}

		/*== start of code for tooltips ==*/
		.tool {
			cursor: help;
			position: relative;
			margin: 0 0 0 auto;
		}

		.tool::after {
			left: 50%;
			opacity: 0;
			position: absolute;
			z-index: -100;
		}

		.tool:hover::before,
		.tool:focus::before,
		.tool:hover::after,
		.tool:focus::after {
			opacity: 1;
			transform: scale(1) translateY(0);
			z-index: 100;
		}

		/*== pointer tip ==*/
		.tool:focus::before {
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26) .2s;
		}

		/*== speech bubble ==*/
		.tool::after {
			background: #fff;
			border-radius: 0.25em;
			bottom: 120%;
			left: -600%;
			color: #757675;
			content: attr(data-tip);
			margin-left: -8.75em;
			padding: 1em;
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26) .2s;
			transform: scale(.6) translateY(50%);
			width: 18.5em;
			font-size: 11px;
			box-shadow: 0px 0px 10px 0px #767575d6;
		}

		.tool:hover::after,
		.tool:focus::after {
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26);
		}

		.payaccept img {
			max-width: 160px;
		}

		.payaccept {
			text-align: end;
		}

		/* emailedit css end  */
		.reg-credit { text-align: center; font-size: 12px; color: #6b7385; margin: 18px 0 0; }
		.reg-credit a { color: #2453d6; font-weight: 600; text-decoration: none; }
		.trialnote {
			background: #eaf0ff;
			border-left: 4px solid #2453d6;
			border-radius: 8px;
			padding: 12px 14px;
			font-size: 13px;
			color: #0f1e3d;
			margin: 6px 0 16px;
		}
	</style>
</head>

<body>
	<!-- Wrapper -->
	<div class="hk-wrapper registerwrap hk-pg-auth" data-footer="simple">
		<!-- Main Content -->
		<div class="hk-pg-wrapper pt-0 pb-xl-0 pb-5">
			<div class="hk-pg-body pt-0 pb-xl-0">
				<!-- Container -->
				<div class="container-fluid p-0">
					<!-- Row -->
					<div class="row">
						<div class="col-12 col-md-12 col-lg-4 p-0 regleftwrap">
							<div class="regleftbox">
								<div class="reginner">
									<h1>Sign-up</h1>
									<a href="<?= base_url() . 'customer-login' ?>"><i class="bi bi-arrow-bar-left"></i> Log in</a>
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-lg-8 position-relative">
							<div class="auth-content py-8">
								<form class="w-100" id="regstr" novalidate>
									<div class="row">
										<div class="col-xxl-12 col-xl-12 col-lg-12 col-sm-10 mx-auto signupwrap">
											<div class="card-body formwrap">
												<img class="img-fluid reglogo" src="<?= base_url() ?>assets/img/brand/logo.png" alt="Velora CRM">
												<h4 class="text-center mb-0">Start your free <?= TRIAL_DAYS ?>-day trial</h4>
												<p class="p-xs mt-3 mb-4 text-center">No card needed. Already have an account? <a href="<?= base_url() . 'customer-login' ?>"><u>Sign in</u></a></p>
												<div class="alert alert-danger d-none" role="alert" id="error"></div>

												<div class="row gx-3">
													<div class="form-group col-lg-6">
														<label class="form-label" for="fullname">Full name <span class="text-danger">*</span></label>
														<input class="form-control" id="fullname" placeholder="Your name" name="fullname" type="text" autocomplete="name" required>
													</div>
													<div class="form-group col-lg-6">
														<label class="form-label" for="brokerage_name">Company name <span class="text-danger">*</span></label>
														<input class="form-control" id="brokerage_name" placeholder="Your company or team" name="brokerage_name" type="text" autocomplete="organization" required>
													</div>
													<div class="form-group col-lg-6">
														<label class="form-label" for="email">Work email <span class="text-danger">*</span></label>
														<input class="form-control" id="email" placeholder="you@company.com" name="email" type="email" autocomplete="email" required>
													</div>
													<div class="form-group col-lg-6">
														<label class="form-label" for="password">Password <span class="text-danger">*</span></label>
														<div class="input-group password-check">
															<span class="input-affix-wrapper affix-wth-text">
																<input class="form-control" id="password" placeholder="6+ characters" name="password" type="password" autocomplete="new-password" minlength="6" required>
																<a href="#" class="input-suffix text-primary text-uppercase fs-8 fw-medium">
																	<span>Show</span>
																	<span class="d-none">Hide</span>
																</a>
															</span>
														</div>
													</div>
													<div class="form-group col-lg-6">
														<label class="form-label" for="phone_number">Phone <span class="text-danger">*</span></label>
														<input class="form-control" id="phone_number" placeholder="+1 555 000 0000" name="phone_number" type="tel" autocomplete="tel" required>
													</div>
													<div class="form-group col-lg-6">
														<label class="form-label" for="brokerage_website">Website</label>
														<input class="form-control" id="brokerage_website" placeholder="https://yourcompany.com" name="brokerage_website" type="url" autocomplete="url">
													</div>
												</div>

												<div class="trialnote">
													<strong>What you get in the trial:</strong> leads, projects, tasks, calendar, email templates and up to <?= TRIAL_AGENTS ?> agents, free for <?= TRIAL_DAYS ?> days.
													Calls, SMS and phone numbers come with a paid plan; contact us any time to upgrade.
												</div>

												<div class="form-check form-check-sm mb-3 regcheck">
													<input type="checkbox" class="form-check-input" id="terms" name="terms" value="1" required>
													<label class="form-check-label text-muted fs-9" for="terms">I agree to the <a href="<?= base_url() ?>terms-and-conditions" target="_blank">Terms of Use</a> and <a href="<?= base_url() ?>privacy-policy" target="_blank">Privacy Policy</a>.</label>
												</div>
												<div class="text-center d-none" id="spinner">
													<div class="spinner-border" role="status">
														<span class="sr-only">Creating your account...</span>
													</div>
												</div>
												<button type="submit" class="btn btn-primary btn-rounded btn-uppercase btn-block regbtn">Start free trial</button>
												<p class="reg-credit"><?= maker_credit() ?></p>
											</div>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
					<!-- /Row -->
				</div>
				<!-- /Container -->
			</div>
			<!-- /Page Body -->
			<!-- Page Footer -->
			<!--<div class="hk-footer border-0 registerfooter">-->
			<!--	<footer class="container-xxl footer">-->
			<!--		<div class="row">-->
			<!--			<div class="col-xl-8">-->
			<!--				<p class="footer-text pb-0"><span class="copy-text">© 2023 All rights reserved.</span> Created with love.</p>-->
			<!--			</div>-->
			<!--		</div>-->
			<!--	</footer>-->
			<!--</div>-->
			<!-- / Page Footer -->
		</div>
		<!-- /Main Content -->
	</div>
	<!-- /Wrapper -->
	<!-- jQuery -->
	<script src="<?= base_url() ?>assets/vendors/jquery/dist/jquery.min.js"></script>
	<!-- Bootstrap Core JS -->
	<script src="<?= base_url() ?>assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
	<!-- FeatherIcons JS -->
	<script src="<?= base_url() ?>assets/dist/js/feather.min.js"></script>
	<!-- Fancy Dropdown JS -->
	<script src="<?= base_url() ?>assets/dist/js/dropdown-bootstrap-extended.js"></script>
	<!-- Simplebar JS -->
	<script src="<?= base_url() ?>assets/vendors/simplebar/dist/simplebar.min.js"></script>
	<!-- Init JS -->
	<script src="<?= base_url() ?>assets/dist/js/init.js"></script>
	<script>
		$("#regstr").on("submit", function(event) {
			event.preventDefault();
			$.ajax({
				url: "<?php echo base_url() . 'customer-register-submit'; ?>",
				type: "post",
				data: $(this).serialize(),
				beforeSend: function() {
					$(":submit").prop("disabled", true).addClass("d-none");
					$("#spinner").removeClass("d-none");
					$("#error").addClass("d-none");
				},
				success: function(res) {
					let obj = {};
					try { obj = JSON.parse(res); } catch (e) {}
					if (obj.success) {
						toastr.success("Your <?= TRIAL_DAYS ?>-day trial has started.", "Welcome!");
						window.location = obj.redirect;
						return;
					}
					$("#error").html(obj.error || "Something went wrong. Please try again.").removeClass("d-none");
					$("#spinner").addClass("d-none");
					$(":submit").prop("disabled", false).removeClass("d-none");
					$(window).scrollTop(0);
				},
				error: function() {
					toastr.error("Could not reach the server. Please try again.", "Error");
					$("#spinner").addClass("d-none");
					$(":submit").prop("disabled", false).removeClass("d-none");
				}
			});
		});
	</script>
</body>

</html>