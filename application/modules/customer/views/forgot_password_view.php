<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Velora CRM</title>
	<?= favicon_tags() ?>
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/style.css?v=velora">
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/responsive.css?v=velora">
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
        .agentbtn {
    background: #2453d6;
    color: #fff;
    border-color: #2453d6;
    min-height: 45px;
    line-height: 2;
        border-radius: 8px;
    font-size: 15px;
}
    .agentbtn:focus, .agentbtn:hover {
    box-shadow: none !important;
        background: #2453d6db !important;
        border-color:  #2453d6;
}
</style>
	
</head>

<body>
	<div class="loginwrap">
		<div class="row">
			<div class="col-12 col-md-12 col-lg-6 p-0">
				<div class="login_formwrap">
					<div class="formhead">
						<div class="formlogowrap">
							<img src="<?= base_url() ?>assets/img/brand/logo.png" alt="logo" class="img-fluid">
						</div>
						<h1>Recover your Account</h1>
					</div>
					<div class="alert alert-danger d-none" role="alert" id="error"></div>
					<?php
					if (isset($_GET['msg'])) {
						echo '<div class="alert alert-success" role="alert" id="error">' . html_escape($_GET['msg']) . '</div>';
					}
					?>
					<div class="formcontent">
						<form id="regstr">
							<div class="mb-4 emailbox">
								<i class="bi bi-envelope mailicon"></i>
								<input type="email" class="form-control" name="email" placeholder="Email" aria-describedby="emailHelp" required>
							</div>
							<div class="mb-3 passbox">
								<i class="bi bi-lock plock"></i>
								<input type="password" class="form-control" id="exampleInputPassword1" placeholder="Reset Password" name="password" required>
								<i class="showicon bi bi-eye "></i>
							</div>
							<div class="mb-3 form-check inputinfo">
								<div class="rememberbox">
									<!-- <input type="checkbox" class="form-check-input" id="exampleCheck1"> -->
									<!-- <label class="form-check-label" for="exampleCheck1">Remember me</label> -->
								</div>
								<div class="forgotlink">
									<a href="#" class="d-none">Forgot Password?</a>
									<a href="<?= base_url() . 'customer-login' ?>">login an account?</a>
								</div>
							</div>
							<div class="text-center d-none" id="spinner">
								<div class="spinner-border" role="status">
									<!-- <span class="sr-only">Loading...</span> -->
								</div>
							</div>
							<button type="submit" class="btn btn-primary loginbtn mt-3">Reset</button>

							<a href="<?= base_url() . 'agent-login'?>" class="btn agentbtn btn-outline-dark  mt-3">Go To Agent Portal</a>
						</form>

						<div class="newacc">
							<p>Don't have an account?<a href="<?= base_url() . 'customer-register' ?>"> Create an account</a></p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-12 col-lg-6 p-0">
				<div class="loginright">
					<img src="assets/img/velora/login-art.svg" alt="loginbanner" class="img-fluid">
					<div class="sliderwrap">
						<div class="owl-carousel loginslider owl-theme">
							<div class="item">
								<div class="owlinner">
									<h4>Connect with every application</h4>
									<p>Everything you need in an easy customizable dashboard.</p>
								</div>
							</div>
							<div class="item">
								<div class="owlinner">
									<h4>Connect with every application</h4>
									<p>Everything you need in an easy customizable dashboard.</p>
								</div>
							</div>
							<div class="item">
								<div class="owlinner">
									<h4>Connect with every application</h4>
									<p>Everything you need in an easy customizable dashboard.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	<script src="<?= base_url() ?>assets/js/bootstrap.min.js"></script>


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
	</script>

	<script>
		let passwordInput = document.getElementById('exampleInputPassword1'),
			icon = document.querySelector('.showicon');

		function togglePassword() {
			if (passwordInput.type === 'password') {
				passwordInput.type = 'text';
				icon.classList.remove("bi-eye-slash");
				icon.classList.add("bi-eye");
			} else {
				passwordInput.type = 'password';
				icon.classList.add("bi-eye-slash");
				icon.classList.remove("bi-eye");
			}
		}

		// function checkInput() {
		// if (passwordInput.value === '') {
		// toggle.style.display = 'none';
		//  passwordInput.type = 'password';
		// } else {
		//  toggle.style.display = 'block';
		// }
		// }
		icon.addEventListener('click', togglePassword, false);
		// passwordInput.addEventListener('keyup', checkInput, false);
		// owl slider 
		$('.loginslider').owlCarousel({
			loop: true,
			margin: 0,
			autoplay: true,
			autoplayHoverPause: true,
			autoplayTimeout: 3000,
			smartSpeed: 1500,
			nav: false,
			dots: true,
			responsive: {
				0: {
					items: 1
				},
				600: {
					items: 1
				},
				1000: {
					items: 1
				}
			}
		})
	</script>


	<script>
		$(function() {
			$("#regstr").on("submit", function(e) {
				e.preventDefault();
				var formdata = new FormData(this);

				$.ajax({
					url: "<?php echo base_url() . "customer-forgot-password-submit"; ?>",
					type: "post",
					data: formdata,
					processData: false, // tell jQuery not to process the data
					contentType: false, // tell jQuery not to set contentType
					cache: false,
					beforeSend: function() {
						$(":submit").prop("disabled", true);
						$(":submit").addClass("d-none");
						$("#spinner").removeClass("d-none");
						$("#error").addClass("d-none");
					},
					success: function(res) {

						let obj = JSON.parse(res);


						if (obj.error) {
							$("#error").html(obj.error);
							$("#error").removeClass("d-none");
							$("#spinner").addClass("d-none");
							$(":submit").removeClass("d-none");
							toastr.error("Please check errors list!", "Error");
							$(window).scrollTop(0);
						} else if (obj.success) {
							$("#spinner").addClass("d-none");
							toastr.success("Email Sent!", "Reset link sent to your email Valid for 05 Minutes.!");

							// setTimeout(function() {
							// 	window.location = '<?php echo base_url() . 'customer-login' ?>';
							// }, 1000);
						} else {
							$("#spinner").addClass("d-none");
							$(":submit").prop("disabled", false);
							$(":submit").removeClass("d-none");
							toastr.error("Something bad happened!", "Error");
							$(window).scrollTop(0);
						}

						$(":submit").prop("disabled", false);
					},
					error: function(error) {
						toastr.error("Error while sending request to server!", "Error");
						$(window).scrollTop(0);

						$("#spinner").addClass("d-none");
						$(":submit").prop("disabled", false);
						$(":submit").removeClass("d-none");
					}
				})
			})
		})
	</script>

	<div class="auth-credit"><?= maker_credit() ?></div>
	<style>
		.auth-credit { font-size: 12px; color: #6b7385; padding: 14px 24px; }
		.auth-credit a { color: #2453d6; font-weight: 600; text-decoration: none; }
		@media (min-width: 992px) { .auth-credit { position: fixed; left: 0; bottom: 0; z-index: 5; } }
	</style>
</body>

</html>