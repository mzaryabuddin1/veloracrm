</div>
<!-- /Wrapper -->
<!-- Page Footer -->
<div class="hk-footer border-0 d-none">
	<footer class="container-xxl footer">
		<div class="row">
			<div class="col-xl-8 text-center">
				<p class="footer-text pb-0"><span class="copy-text">&copy; <?= date('Y') ?> <?= APP_NAME ?>.</span> <?= maker_credit() ?></p>
			</div>
		</div>
	</footer>
</div>
<!-- / Page Footer -->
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
</script>
<!-- Bootstrap Core JS -->
<script src="<?= base_url() ?>assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- FeatherIcons JS -->
<script src="<?= base_url() ?>assets/dist/js/feather.min.js"></script>
<!-- Fancy Dropdown JS -->
<script src="<?= base_url() ?>assets/dist/js/dropdown-bootstrap-extended.js"></script>
<!-- Simplebar JS -->
<script src="<?= base_url() ?>assets/vendors/simplebar/dist/simplebar.min.js"></script>
<!-- Data Table JS -->
<!-- <script src="<?= base_url() ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="<?= base_url() ?>assets/vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
	<script src="<?= base_url() ?>assets/vendors/datatables.net-select/js/dataTables.select.min.js"></script> -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>
<!-- Daterangepicker JS -->
<script src="<?= base_url() ?>assets/vendors/moment/min/moment.min.js"></script>
<script src="<?= base_url() ?>assets/vendors/daterangepicker/daterangepicker.js"></script>
<script src="<?= base_url() ?>assets/dist/js/daterangepicker-data.js"></script>
<!-- Amcharts Maps JS -->
<!-- <script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4/core.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4/maps.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4-geodata/worldLow.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4-geodata/worldHigh.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4/themes/animated.js"></script> -->
<script src="<?= base_url() ?>assets/vendors/sweetalert2/dist/sweetalert2.min.js"></script>
<!-- Init JS -->
<script src="<?= base_url() ?>assets/dist/js/init.js"></script>
<script src="<?= base_url() ?>assets/dist/js/chips-init.js"></script>

<?php // Browser calling: only for paid accounts that have bought a number.
$canCall = isset($_SESSION['customer_plan']) && $_SESSION['customer_plan'] === 'paid'
	&& !empty($_SESSION['customer_phone']) && !empty($_SESSION['customer_phone_appsid']); ?>
<?php if ($canCall) : ?>
<!-- Twilio Client SDK -->
<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>
<?php endif; ?>
<script>const VELORA_CAN_CALL = <?= $canCall ? 'true' : 'false' ?>;</script>

<!--<div id="myModalx">-->
<!--	<div id="myModalContentx">-->
<!--		<p>Incoming Call</p>-->
<!--		 Add Accept and Hangup buttons -->
<!--		<button id="acceptBtnx">Accept</button>-->
<!--		<button id="hangupBtnx">Hangup</button>-->
<!--	</div>-->
<!--</div>-->

<script>
	$(document).ready(function() {

		// Route AJAX call to get Twilio capability token
		if (VELORA_CAN_CALL) $.ajax({
			url: "<?= base_url() ?>customer-capability-token", // Replace with the server-side URL to generate token
			success: function(data) {

				Twilio.Device.setup(data);


				// Event handler for incoming connections
				Twilio.Device.incoming((connection) => {
					console.log("connection", connection)
					// Display the modal
					document.getElementById('myModalx').style.display = 'block';

					// Assign click handlers to Accept and Hangup buttons
					document.getElementById('acceptBtnx').onclick = function() {
						// Automatically accept the incoming connection
						connection.accept();

						// Hide the modal after accepting the call
						document.getElementById('myModalx').style.display = 'none';
					};

					document.getElementById('hangupBtnx').onclick = function() {
						// Reject the incoming connection
						connection.reject();

						// Hide the modal after rejecting the call
						document.getElementById('myModalx').style.display = 'none';
					};
				});

				// Handle Twilio client errors
				Twilio.Device.error(function(error) {
					console.log("Twilio.Device Error: " + error.message);
				});

				Twilio.Device.offline(function(device) {
					console.log("Twilio.Device Offline: " + device);
				});
				Twilio.Device.ready(function(device) {
					console.log("Twilio.Device Ready: " + device);
				});

				Twilio.Device.connect(function(connection) {
					console.log("Twilio.Device Connect: " + connection);
				});

				Twilio.Device.disconnect(function(connection) {
					console.log("Twilio.Device Disconnect: " + connection);
				});

			
			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(
					"Error getting Twilio capability token: " + errorThrown
				);
			},
		});


	});
</script>


</body>

</html>