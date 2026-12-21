<!DOCTYPE html>
<html>

<head>
	<title>Make an Outbound Call</title>
	<?= favicon_tags() ?>
	<!-- jQuery CDN -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<!-- Twilio Client SDK -->
	<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<!-- Bootstrap CSS CDN -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" />

</head>

<body>
	<h1 id="pleasewait" class="d-none" >Please Wait</h1>
	<input type="text" id="phone-number" class="d-none" placeholder="Enter phone number" value="<?= html_escape(isset($_GET['phone']) ? $_GET['phone'] : '') ?>" />
	<button id="make-call-btn" class="btn btn-primary" >Make Call</button>

	<!-- Call popup window -->
	<div id="call-popup" class="modal fade" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">Call in Progress</h4>
				</div>
				<div class="modal-body">
					<div id="call-status">Connecting...</div>
					<button id="mute-btn" class="btn btn-primary">Mute</button>
					<button id="unmute-btn" class="btn btn-primary" style="display: none">
						Unmute
					</button>
					<button id="accept-btn" class="btn btn-success" style="display: none">
						Accept
					</button>
					<button id="reject-btn" class="btn btn-danger" style="display: none">
						Reject
					</button>
					<button id="hangup-btn" class="btn btn-danger">Hang Up</button>
				</div>
			</div>
		</div>
	</div>
	

	<script>
		$(document).ready(function() {

			// Swal.fire({
			// 	title: 'Are you sure?',
			// 	text: "You won't be able to revert this!",
			// 	icon: 'warning',
			// 	showCancelButton: true,
			// 	confirmButtonColor: '#3085d6',
			// 	cancelButtonColor: '#d33',
			// 	confirmButtonText: 'Yes, Call!'
			// }).then((result) => {
			// 	if (result.isConfirmed) {
			// 		$("#make-call-btn").click()
			// 	}else{
			// 		$("#pleasewait").text("Disconnected")
			// 	}
			// })


			// Route AJAX call to get Twilio capability token
			$.ajax({
				url: "<?= base_url()?>agent-capability-token", // Replace with the server-side URL to generate token
				success: function(data) {
					// Initialize Twilio client with capability token
					Twilio.Device.setup(data);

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
						getAudioDevices();
						showCallPopup();
					});
					Twilio.Device.disconnect(function(connection) {
						console.log("Twilio.Device Disconnect: " + connection);
						window.close();
						hideCallPopup();
					});
					Twilio.Device.cancel(function(connection) {
						console.log("Twilio.Device Cancel: " + connection);
					});
					Twilio.Device.incoming(function(connection) {
						console.log("Twilio.Device Incoming: " + connection);
						showIncomingCallPopup(connection);
					});

					// Make an outbound call when "Make Call" button is clicked
					$("#make-call-btn").click(function() {
						var phoneNumber = $("#phone-number").val();
						if (phoneNumber.length > 0) {
							var params = {
								To: phoneNumber,
							};
							Twilio.Device.connect(params);
						}
					});

					// Handle call control events
					$("#mute-btn").click(function() {
						Twilio.Device.activeConnection().mute(true);
						$("#mute-btn").hide();
						$("#unmute-btn").show();
					});
					$("#unmute-btn").click(function() {
						Twilio.Device.activeConnection().mute(false);
						$("#unmute-btn").hide();
						$("#mute-btn").show();
					});
					$("#accept-btn").click(function() {
						Twilio.Device.activeConnection().accept();
						$("#accept-btn").hide();
						$("#reject-btn").hide();
					});
					$("#reject-btn").click(function() {
						Twilio.Device.activeConnection().reject();
						$("#accept-btn").hide();
						$("#reject-btn").hide();
					});
					$("#hangup-btn").click(function() {
						Twilio.Device.disconnectAll();
						window.close()
					});
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(
						"Error getting Twilio capability token: " + errorThrown
					);
				},
			});

			// Display call popup window
			function showCallPopup() {
				$.ajax({
						url: '<?= base_url(); ?>agent-update-call-lead',
						data: {
							id: '<?= html_escape(isset($_GET['leadid']) ? $_GET['leadid'] : '') ?>'
						},
						type: 'POST',
						success: function(res) {
							let obj = JSON.parse(res);
							if (obj.error) {
								// alert("Error while updating call log!");
								window.close();
							}
						}
					})
				$("#call-popup").modal({
					backdrop: "static",
					keyboard: false,
					show: true,
				});
				$("#pleasewait").hide()
				$("#mute-btn").show();
				$("#unmute-btn").hide();
				$("#accept-btn").hide();
				$("#reject-btn").hide();
			}

			// Display incoming call popup window
			function showIncomingCallPopup(connection) {
				$("#call-popup").modal({
					backdrop: "static",
					keyboard: false,
					show: true,
				});
				$("#call-status").text(
					"Incoming Call from " + connection.parameters.From
				);
				$("#mute-btn").hide();
				$("#unmute-btn").hide();
				$("#accept-btn").show();
				$("#reject-btn").show();
			}

			// Hide call popup window
			function hideCallPopup() {
				$("#call-popup").modal("hide");
			}

			// Get a list of available audio devices
			function getAudioDevices() {
				Twilio.Device.audio.availableOutputDevices.forEach(function(
					device,
					index
				) {
					console.log("Output Device #" + index + ": " + device.label);
				});
				Twilio.Device.audio.availableInputDevices.forEach(function(
					device,
					index
				) {
					console.log("Input Device #" + index + ": " + device.label);
				});
			}

			// setTimeout(() => {  }, 1000);

			// $("#make-call-btn").click()
			// $( "#make-call-btn" ).trigger( "click" )

		});
	</script>
</body>

</html>