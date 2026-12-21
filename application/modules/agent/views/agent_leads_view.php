<?php
$pagetab = 'Leads';
$pagename = 'Management';
?>
<style>
	.btnstyle .btn-group .btn-secondary {
		background: #2453d6 !important;
		border: 1px solid #2453d6 !important;
		color: #fff !important;
		font-size: 15px;
		height: 45px;
	}

	.btnstyle .btn-group .btn-secondary:hover,
	.btnstyle .btn-group .btn-secondary:active {
		background: transparent !important;
		color: #2453d6 !important;
	}

	.form-control:focus,
	.form-select:focus,
	.form-control:hover {
		border-color: #2453d6 !important;
	}

	.btn-outline-primary:hover,
	.btn-outline-primary:focus {
		color: #fff !important;
		background-color: #2453d6 !important;
		border-color: #2453d6 !important;
	}

	.btn-outline-primary {
		color: #2453d6 !important;
		border-color: #2453d6 !important;
	}

	.pagination .page-item.active .page-link {
		background: #2453d6 !important;
		border-color: #2453d6 !important;
	}
	.btn-primary, .btn-primary:hover, .btn-primary:focus {
    background-color: #2453d6 !important;
    border-color: #2453d6 !important;
}
.btn-primary:hover, .btn-primary:focus {
    background-color: #2453d6db !important;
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
		<div class="card mt-3">
			<div class="card-header d-flex justify-content-end">
				<div class="leadbtns">
					<!-- <button id="bulkEditButton" class="btn btn-danger m-2">Bulk Edit</button> -->
					<a href="<?= base_url() . 'agent-add-leads-view' ?>" class="btn btn-primary m-2">Add Lead</a>
					<a href="<?= base_url() . 'agent-import-leads' ?>" class="btn btn-primary m-2">Bulk Upload Leads</a>
				</div>
			</div>
			<div class="card-body table-responsive btnstyle">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Project</th>
							<th>Fullname</th>
							<th>E-mail</th>
							<th>Phone</th>
							<th>Assign</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach ($data as $key => $value) : ?>
							<tr>
								<td><?= $i ?></td>
								<td><?= ucfirst($value['project_name']) ?></td>
								<td><?= ucfirst($value['first_name']) . ' ' . ucfirst($value['last_name']) ?></td>
								<td><?= $value['email'] ?></td>
								<td><?= $value['phone_number'] ?></td>
								<td><?= (($value['agentname']) ? $value['agentname'] : '-') ?></td>
								<td>
									<a href="<?= base_url() . 'agent-edit-leads-view/' . $value['id'] ?>" class="btn btn-primary btn-sm mx-1">View</a>
									<a href="<?= base_url() . 'agent-sms-log-view/' . $value['id'] ?>" class="btn btn-outline-primary btn-sm sms">SMS Log</a>
									<hr>
									<div class="btn-group" role="group" aria-label="Basic example">
										<button type="button" class="btn btn-outline-primary btn-sm call" data-phoneNumber="<?= $value['phone_number'] ?>" data-leadid="<?= $value['id'] ?>"><i class="bi bi-telephone-fill"></i></button>
										<button type="button" class="btn btn-outline-primary btn-sm sms" onclick="document.getElementById('SMSphone').value = '<?= $value['phone_number'] ?>';document.getElementById('SMSleadid').value = '<?= $value['id'] ?>'" data-bs-toggle="modal" data-bs-target="#SMSstaticBackdrop"><i class="bi bi-chat-left-text"></i></button>
										<button type="button" class="btn btn-outline-primary btn-sm email" onclick="document.getElementById('div_editor1').setAttribute('data-senderemail', '<?= $value['email'] ?>'); document.getElementById('div_editor1').setAttribute('data-leadid', '<?= $value['id'] ?>')" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="init bi bi-envelope"></i></button>
										<a href="<?= base_url() . 'agent-leads-track/' . $value['id'] ?>" type="button" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-up-right"></i></a>
									</div>
								</td>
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
<!-- /Main Content -->

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl">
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
					<div class="alert alert-danger d-none" id="error3" role="alert"></div>

					<div class="form-group col-md-12">
						<label class="form-label">Template <span class="text-danger">*</span></label>
						<select class="form-control" name="template" id="template">
							<option value="">Select</option>
							<?php foreach ($template as $row) { ?>
								<option value="<?= $row['id']; ?>"><?= $row['template_name']; ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="form-group col-md-12">
						<label class="form-label">Subject <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="subject" id="subject" required>
					</div>
					<div class="form-group col-md-12">
						<label class="form-label">HTML <span class="text-danger">*</span></label>
						<span>Use: </span> <span class="text-dark">
							<a id="fullnameBtn" href="javascript:void(0)">{{fullname}}</a>
							<a id="emailBtn" href="javascript:void(0)">{{email}}</a>
							<a id="phoneBtn" href="javascript:void(0)">{{phone}}</a>
							<a id="projectBtn" href="javascript:void(0)">{{project}}</a>
						</span>
						<div id="div_editor1"></div>
						<!-- <pre><textarea class="form-control" placeholder="email text or html" name="emailer" id="emailertextarea" cols="30" rows="10" required></textarea></pre> -->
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
					<div class="alert alert-danger d-none" id="error2" role="alert"></div>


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

<?php require('common/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Twilio Client SDK -->
<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>

<link rel="stylesheet" href="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte_theme_default.css" />
<script type="text/javascript" src="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte.js"></script>
<script type="text/javascript" src='<?= base_url() . "assets/richtext/" ?>richtexteditor/plugins/all_plugins.js'></script>
<script>
	var editor1 = new RichTextEditor("#div_editor1");
</script>

<script>
	$("#template").on("focusout", function() {
		let selected_template = $('#template').find(":selected").val()
		$("#subject").val("")
		editor1.setHTMLCode("")
		if (selected_template) {
			$.ajax({
				url: '<?= base_url() ?>agent-get-email-template-by-id',
				data: {
					id: selected_template
				},
				method: "post",
				success: function(data) {
					let obj = JSON.parse(data);
					$("#subject").val(obj[0].subject)
					let decodedHTML = $("<div>").html(obj[0].template_html).text();
					editor1.setHTMLCode(decodedHTML)
					// $("#emailertextarea").html(obj[0].template_html)
				}
			})
		}

	})

	let cc = 0
	$('.init').on('click', function () {
		if(cc != 1){
			$("#fullnameBtn").on('click', function () {
				let existingHTML = editor1.getHTMLCode();
				let lastIndex = existingHTML.lastIndexOf('</p>');
				if (lastIndex !== -1) {
					existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
				}
				let newHTML = '<span>{{fullname}}</span>';
				editor1.setHTMLCode(existingHTML + newHTML);
			});
			$("#emailBtn").on('click', function () {
				let existingHTML = editor1.getHTMLCode();
				let lastIndex = existingHTML.lastIndexOf('</p>');
				if (lastIndex !== -1) {
					existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
				}
				let newHTML = '<span>{{email}}</span>';
				editor1.setHTMLCode(existingHTML + newHTML);
			});
			$("#phoneBtn").on('click', function () {
				let existingHTML = editor1.getHTMLCode();
				let lastIndex = existingHTML.lastIndexOf('</p>');
				if (lastIndex !== -1) {
					existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
				}
				let newHTML = '<span>{{phone}}</span>';
				editor1.setHTMLCode(existingHTML + newHTML);
			});
			$("#projectBtn").on('click', function () {
				let existingHTML = editor1.getHTMLCode();
				let lastIndex = existingHTML.lastIndexOf('</p>');
				if (lastIndex !== -1) {
					existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
				}
				let newHTML = '<span>{{project}}</span>';
				editor1.setHTMLCode(existingHTML + newHTML);
			});
			cc++
		}
	});

	$("#callbuttons").hide();
	$("#unmute-btn").hide();

	$(document).ready(function() {
		$(".call").on("click", function() {
			var phoneNumber = $(this).data('phonenumber')
			var leadid = $(this).data('leadid')
			var url = "<?= base_url(); ?>agent-make-call-lead?leadid=" + leadid + "&phone=" + phoneNumber;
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
		})
	})

	//SMS
	$("#smssend").on("submit", function(e) {
		e.preventDefault();
		var phone = $("#SMSphone").val();
		var sms = $("#sms").val();
		var leadid = $("#SMSleadid").val();

		$.ajax({
			url: "<?php echo base_url() . "agent-send-sms-submit"; ?>",
			type: "post",
			data: {
				phone: phone,
				sms: sms,
				leadid: leadid
			},
			beforeSend: function() {
				$(":submit").prop("disabled", true);
				$(":submit").addClass("d-none");
				$("#spinner").removeClass("d-none");
				$("#error2").addClass("d-none");
			},
			success: function(res) {

				let obj = JSON.parse(res);


				if (obj.error) {
					$("#error2").html(obj.error);
					$("#error2").removeClass("d-none");
					$("#spinner").addClass("d-none");
					$(":submit").removeClass("d-none");
					toastr.error("Please check errors list!", "Error");
					$(window).scrollTop(0);
				} else if (obj.success) {
					$("#spinner").addClass("d-none");
					toastr.success("Sent!", "Message Successfully Sent!");

					setTimeout(function() {
						window.location = '<?php echo base_url() . 'agent-leads-view' ?>';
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
		var html = editor1.getHTMLCode();
		var email = $("#div_editor1").data("senderemail");
		var leadid = $("#div_editor1").data("leadid");

		$.ajax({
			url: "<?php echo base_url() . "agent-send-email-submit"; ?>",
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
				$("#error3").addClass("d-none");
			},
			success: function(res) {

				let obj = JSON.parse(res);


				if (obj.error) {
					$("#error3").html(obj.error);
					$("#error3").removeClass("d-none");
					$("#spinner").addClass("d-none");
					$(":submit").removeClass("d-none");
					toastr.error("Please check errors list!", "Error");
					$(window).scrollTop(0);
				} else if (obj.success) {
					$("#spinner").addClass("d-none");
					toastr.success("Welcome!", "On Board!");

					setTimeout(function() {
						window.location = '<?php echo base_url() . 'agent-leads-view' ?>';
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