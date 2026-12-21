<?php
$pagetab = 'Leads';
$pagename = 'SMS Logs';
?>
<style>
	.cardbtnwrap .btn-group .btn-secondary {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
	}
	.cardbtnwrap .btn-group .btn-secondary:hover, .cardbtnwrap .btn-group .btn-secondary:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
    }
    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
    }
    .pagination .page-item.active .page-link {
    background: #2453d6 !important;
    border-color: #2453d6 !important;
}
</style>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="hk-pg-header pg-header-wth-tab pt-7">
			<div class="d-flex">
				<div class="flex-1">
					<h1 class="pg-title">
						<?= $pagename; ?>
					</h1>
				</div>
			</div>
		</div>
		<!-- /Page Header -->
		<!-- Table -->
		<div class="card mt-3 cardbtnwrap">
			<div class="card-body table-responsive">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>	
							<th>SMS</th>	
							<th>Status</th>
							<th>Created at</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach ($data as $key => $value) : ?>
							<tr>
								<td><?= $i ?></td>
								<td><?= ucfirst($value['sms']) ?></td>
								<td><?= 'Delivered' ?></td>
								<td><?= ucfirst($value['created_at']) ?></td>
							</tr>
							<?php $i++; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<!-- /Table -->
		<!-- <div class="float-buttons bg-light" id="callbuttons">
			<button class="btn btn-secondary btn-lg" id="mute-btn">MUTE</button>
			<button class="btn btn-success btn-lg" id="unmute-btn">UNMUTE</button>
			<button class="btn btn-danger btn-lg" id="hangup-btn">HANGUP</button>
		</div>
		<style>
			.float-buttons {
				position: fixed;
				bottom: 20px;
				right: 20px;
				z-index: 1000;
				display: flex;
				flex-direction: row;
			}
			.float-buttons .btn {
				margin-right: 10px;
			}
		</style> -->
	</div>
</div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form id="emailer">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="staticBackdropLabel">Emailer</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<?php
						// print_r($template);
					?>
					<div class="alert alert-danger d-none" id="error" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">Template <span class="text-danger">*</span></label>
						<select class="form-control" name="template" id="template">
							<option value="">Select</option>
							<?php foreach ($template as $row) {?>
								<option value="<?= $row['id']; ?>"><?= $row['template_name']; ?></option>
							<?php }?>
						</select>
					</div>
					<div class="form-group col-md-12">
						<label class="form-label">Subject <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="subject" id="subject" required>
					</div>
					<div class="form-group col-md-12">
						<label class="form-label">Full Name <span class="text-danger">*</span></label>
						<pre><textarea class="form-control" placeholder="email text or html" name="emailer" id="emailertextarea" cols="30" rows="10" required></textarea></pre>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="spinner">
						<div class="spinner-border" role="status">
							<span class="sr-only">Loading...</span>
						</div>
					</div>
					<button type="submit" class="btn btn-primary">Send</button>
				</div>
			</div>
		</form>
	</div>
</div>
<div class="modal fade" id="SMSstaticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="SMSstaticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form id="smssend">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="SMSstaticBackdropLabel">SMS</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<?php
						// print_r($template);
					?>
					<div class="alert alert-danger d-none" id="error" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">SMS <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="sms" id="sms" required>
						<input type="hidden" class="form-control" name="phone" id="SMSphone" required>
						<input type="hidden" class="form-control" name="leadid" id="SMSleadid" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="spinner">
						<div class="spinner-border" role="status">
							<span class="sr-only">Loading...</span>
						</div>
					</div>
					<button type="submit" class="btn btn-primary">Send</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Twilio Client SDK -->
<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>
<script>
	$("#template").on("focusout", function(){
		let selected_template = $('#template').find(":selected").val()
		$("#subject").val("123")
		$("#emailertextarea").html("Hello [Prospect],<br><br>Thanks for your interest in the property at [address]. It was a pleasure meeting you. As you\u2019ve probably heard, this house is currently under contract.<br><br>I know that can be disappointing, but I have good news! Several other homes in the area are coming soon, and I\u2019d be happy to arrange a private or early showing just for you.<br><br>[Neighborhood] is a competitive area right now, but with my expertise, I\u2019m sure we can find the perfect home for you.<br><br>Regards,<br><br>[Your name]")
		// if(selected_template){
		// 	$.ajax({
		// 		url : '<?= base_url() ?>get-email-template-by-id',
		// 		data: {id : selected_template},
		// 		success: function(data){
		// 			$("#subject").html()
		// 			$("#emailertextarea").html()
		// 		}
		// 	})
		// }
	})
	$("#callbuttons").hide();
	$("#unmute-btn").hide();
	$(document).ready(function() {
		// Route AJAX call to get Twilio capability token
		$.ajax({
			url: "https://jet-dogfish-6047.twil.io/capability-token-1", // Replace with the server-side URL to generate token
			success: function(data) {
				// Initialize Twilio client with capability token
				Twilio.Device.setup(data.token);
				console.log("Token", data.token)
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
					// showCallPopup();
				});
				Twilio.Device.disconnect(function(connection) {
					console.log("Twilio.Device Disconnect: " + connection);
					// hideCallPopup();
				});
				Twilio.Device.cancel(function(connection) {
					console.log("Twilio.Device Cancel: " + connection);
				});
				Twilio.Device.incoming(function(connection) {
					console.log("Twilio.Device Incoming: " + connection);
					showIncomingCallPopup(connection);
				});
				$(".call").on("click", function() {
					var phoneNumber = $(this).data('phonenumber')
					var leadid = $(this).data('leadid')
					Swal.fire({
						title: 'Are you sure?',
						text: "You won't be able to revert this!",
						icon: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Yes, Call!'
					}).then((result) => {
						if (result.isConfirmed && phoneNumber && leadid) {
							var url = "<?= base_url(); ?>customer-make-call-lead?leadid=" + leadid + "&phone=" + phoneNumber;
							var width = 500;
							var height = 300;
							var left = (screen.width - width) / 2;
							var top = (screen.height - height) / 2;
							var popupWindow = window.open(url, "PopupWindow", "width=" + width + ",height=" + height + ",left=" + left + ",top=" + top);
							if (popupWindow) {
								popupWindow.focus();
							} else {
								alert("Popup window could not be opened. Please check your browser settings.");
							}
						}
					})
				})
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
				$("#hangup-btn").click(function() {
					$("#unmute-btn").hide();
					$("#mute-btn").show();
					$("#callbuttons").hide();
					Twilio.Device.disconnectAll();
				});
			},
			error: function(jqXHR, textStatus, errorThrown) {
				console.log(
					"Error getting Twilio capability token: " + errorThrown
				);
			},
		});
	});
	//SMS
	$("#smssend").on("submit", function(e) {
		e.preventDefault();
		var phone = $("#SMSphone").val();
		var sms = $("#sms").val();
		var leadid = $("#SMSleadid").val();
		$.ajax({
			url: "<?php echo base_url() . "customer-send-sms-submit"; ?>",
			type: "post",
			data: {
				phone: phone,
				sms: sms,
				leadid:leadid
			},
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
					toastr.success("Welcome!", "On Board!");
					setTimeout(function() {
						window.location = '<?php echo base_url() . 'customer-leads-manage' ?>';
					}, 1000);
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
	// EMAIL
	$("#emailer").on("submit", function(e) {
		e.preventDefault();
		var html = $("#emailertextarea").val();
		var email = $("#emailertextarea").data("senderemail");
		var leadid = $("#emailertextarea").data("leadid");
		$.ajax({
			url: "<?php echo base_url() . "customer-send-email-submit"; ?>",
			type: "post",
			data: {
				email: email,
				html: html,
				leadid: leadid
			},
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
					toastr.success("Welcome!", "On Board!");
					setTimeout(function() {
						window.location = '<?php echo base_url() . 'customer-leads-manage' ?>';
					}, 1000);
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
</script>
<script>
	$(document).ready(function() {
		$('#dtable').DataTable({
			dom: 'Bfrtip',
			language: {
				search: '',
				searchPlaceholder: "Search..."
			},
			pageLength: 25,
			responsive: true,
			buttons: [
				'copy',
				'excel',
				'csv'
			],
			// order: [
			// 	[0, 'asc']
			// ]
		});
	});
</script>