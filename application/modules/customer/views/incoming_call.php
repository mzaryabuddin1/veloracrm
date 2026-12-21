	<!-- jQuery CDN -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<!-- Twilio Client SDK -->
	<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<!-- Bootstrap CSS CDN -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" />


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
	<button id="asdas">ASDAS</button>

	<script>
		$("#asdas").on("click", function() {
			$.ajax({
				url: "<?= base_url() ?>customer-capability-token", // Replace with the server-side URL to generate token
				success: function(data) {
					// Initialize Twilio Device

					// Initialize Twilio Device
					const device = new Twilio.Device(data);

					// Event listener for incoming connections
					device.on('incoming', (connection) => {
						console.log('Incoming connection from ' + connection.parameters.From);

						// Show the call popup
						$('#call-popup').modal('show');

						// Set up event listeners for the call controls
						$('#mute-btn').click(() => {
							connection.mute(true);
							$('#mute-btn').hide();
							$('#unmute-btn').show();
						});

						$('#unmute-btn').click(() => {
							connection.mute(false);
							$('#mute-btn').show();
							$('#unmute-btn').hide();
						});

						$('#accept-btn').click(() => {
							connection.accept();
							$('#accept-btn').hide();
							$('#reject-btn').hide();
						});

						$('#reject-btn').click(() => {
							connection.reject();
							$('#call-popup').modal('hide');
						});

						$('#hangup-btn').click(() => {
							connection.disconnect();
							$('#call-popup').modal('hide');
						});

						// Update call status
						$('#call-status').text('Incoming call from ' + connection.parameters.From);
						$('#accept-btn').show();
						$('#reject-btn').show();
					});

					// Event listener for successful connection
					device.on('connect', (connection) => {
						console.log('Connected to ' + connection.parameters.From);
						$('#call-status').text('Connected');
						$('#mute-btn').show();
						$('#hangup-btn').show();
					});

					// Event listener for device errors
					device.on('error', (error) => {
						console.error('Twilio Device Error: ' + error.message);
						$('#call-status').text('Error: ' + error.message);
					});

					// Event listener for device offline
					device.on('offline', () => {
						console.log('Device is offline');
						$('#call-status').text('Offline');
					});

					// Event listener for successful device initialization
					device.on('ready', () => {
						console.log('Twilio Device is ready');
						$('#call-status').text('Ready');
					});

					// Event listener for canceled connection
					device.on('cancel', (connection) => {
						console.log('Incoming connection canceled');
						$('#call-popup').modal('hide');
					});

					// Event listener for disconnection
					device.on('disconnect', (connection) => {
						console.log('Disconnected from ' + connection.parameters.From);
						$('#call-status').text('Disconnected');
						$('#mute-btn').hide();
						$('#unmute-btn').hide();
						$('#hangup-btn').hide();
					});
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(
						"Error getting Twilio capability token: " + errorThrown
					);
				},
			});
		})
	</script>