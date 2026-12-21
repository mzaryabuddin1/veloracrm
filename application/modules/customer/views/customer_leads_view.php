<?php

$pagetab = 'Leads';
$pagename = 'Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
	.cardbtnwrap {
		cursor: ew-resize;
	}
	.cardbtnwrap .btn-group .btn-secondary,
	.cardbtnwrap1 .btn {
		background: #2453d6 !important;
		border: 1px solid #2453d6 !important;
		color: #fff !important;
	}

	.cardbtnwrap .btn-group .btn-secondary:hover,
	.cardbtnwrap .btn-group .btn-secondary:active,
	.cardbtnwrap1 .btn:hover,
	.cardbtnwrap1 .btn:active {
		background: transparent !important;
		border-color: #2453d6 !important;
		color: #2453d6 !important;
	}

	.btn-primary,
	.pagination .page-item.active .page-link {
		background-color: #2453d6 !important;
		box-shadow: none !important;
		border-color: #2453d6 !important;
	}

	.btn-primary:hover {
		background-color: #2453d6bd !important;
	}

	.btn-primary:focus,
	#myTable_filter input:hover,
	.btn-primary {
		border-color: #2453d6 !important;
	}

	.form-control:focus,
	.form-select:focus,
	.form-control:hover {
		border-color: #2453d6 !important;
	}

	.btn-outline-primary {
		color: #2453d6;
		border-color: #2453d6;
	}

	.btn-outline-primary:hover,
	.btn-outline-primary:focus {
		color: #fff;
		background-color: #2453d6;
		border-color: #2453d6;
	}

	.btn-danger {
		color: #fff;
		background-color: #2453d6 !important;
		border-color: #2453d6 !important;
	}

	.btn-danger:hover {
		color: #2453d6 !important;
		background-color: transparent !important;
	}

	.btn-outline-primary:not(:disabled):not(.disabled).active,
	.btn-outline-primary:not(:disabled):not(.disabled):active {
		background-color: #2453d6;
		border-color: #2453d6;
	}
	.sortwrap p {
    max-width: 70px;
    width: 100%;
}
.sortwrap {
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 260px;
    width: 100%;
}
.form-control:hover:not(:disabled):not([readonly]), .form-select:hover:not(:disabled):not([readonly]), .wizard > .content > .body input:hover:not(:disabled):not([readonly]), .dd-handle:hover:not(:disabled):not([readonly]) {
    border-color: #2453d6;
}
.actBtns {
    margin-right: 30px;
}
.singleleadbtns a:last-child {
    width: 100%;
    max-width: 144px;
    margin-left: 4px;
    margin-top: 10px;
}
.singleleadbtns {
    margin-bottom: 30px;
        display: flex;
    flex-wrap: wrap;
}
</style>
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
			<div class="card-body">
				<form id="filter">
					<div class="form-row">
						<div class="row">
							<div class="form-group col-md-4">
								<label class="form-label">From Date <span class="text-danger d-none">*</span></label>
								<input class="form-control" name="from_date" type="date">
							</div>
							<div class="form-group col-md-4">
								<label class="form-label">To Date <span class="text-danger d-none">*</span></label>
								<input class="form-control" name="to_date" type="date">
							</div>
							<div class="form-group col-md-4">
								<label class="form-label">Customer Name <span
										class="text-danger d-none">*</span></label>
								<input class="form-control" placeholder="Name" name="customer_name" type="text">
							</div>
						</div>
						<div class="row">
							<div class="form-group col-md-4">
								<label class="form-label">Phone <span class="text-danger d-none">*</span></label>
								<input class="form-control" placeholder="xxxxxxxxx" name="phone" type="text">
							</div>
							<div class="form-group col-md-4">
								<label class="form-label">Email <span class="text-danger d-none">*</span></label>
								<input class="form-control" placeholder="example@gmail.com" name="email" type="email">
							</div>
							<div class="form-group col-md-4">
								<label class="form-label">Project Name <span class="text-danger d-none">*</span></label>
								<select name="lead_project_id" id="lead_project_id" class="form-control">
									<option value="" selected>Select</option>
									<?php foreach ($projects as $project): ?>
										<option value="<?= $project->id; ?>">
											<?= $project->name; ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="form-group col-md-4">
								<label class="form-label">Lead Status <span class="text-danger d-none">*</span></label>
								<select name="lead_status_id" id="lead_status_id" class="form-control">
									<option value="" selected>Select</option>
									<?php foreach ($lead_statuses as $row): ?>
										<option value="<?= $row['id'] ?>">
											<?= $row['name'] ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="form-group col-md-4">
								<label class="form-label">Lead Source <span class="text-danger d-none">*</span></label>
								<select name="lead_source" id="lead_source" class="form-control">
									<option value="" selected>Select</option>
									<option value="FACEBOOK">FACEBOOK</option>
									<option value="Google">Google</option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="text-center d-none" id="spinner">
							<div class="spinner-border" role="status">
								<span class="sr-only">Loading...</span>
							</div>
						</div>
						<div class="col-12  d-flex justify-content-end cardbtnwrap1">
							<button type="submit" class="btn btn-success">SEARCH</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="card mt-3">

		<div class="card-header d-flex justify-content-between flex-wrap">
		    <div class="sortwrap">
		        <p>Sort By:</p>
		        <select class="form-select" id="sorter" aria-label="Default select example" >
					<option value="desc" selected>Date, new to old</option>
                    <option value="asc">Date, old to new</option>
                </select>
		    </div>
			<div class="leadbtns">
				<button id="bulkEmailButton" class="btn btn-danger m-2">Bulk Email</button>
				<button id="bulkEditButton" class="btn btn-danger m-2">Bulk Edit</button>
				<a href="<?= base_url() . 'customer-add-leads-view' ?>" class="btn btn-primary m-2">Add Lead</a>
				<a href="<?= base_url() . 'customer-import-leads' ?>" class="btn btn-primary m-2">Bulk Upload Leads</a>
			</div>

		</div>

		<div class="card-body cardbtnwrap table-responsive" id="items-container">
			<table id="dtable" class="table table-bordered" width="100%">
				<thead>
					<tr>
						<th>Bulk <input type="checkbox" id="bantu"></th>
						<!--<th>S.No</th>-->
						<th>Created At</th>
						<th>Project</th>
						<th>Source</th>
						<th>Fullname</th>
						<th>E-mail</th>
						<th>Phone</th>
						<th>Verifications</th>
						<th>Assign</th>
						<th>Lead Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<?php $i = 1; ?>
				<tbody id="tablebody">
					<?php foreach ($data as $key => $value): ?>
						<tr>
							<td><input type="checkbox" class="bulkCheckbox" value="<?= $value['id'] ?>"
									data-email="<?= $value['email'] ?>" data-fullname="<?= ucfirst($value['first_name']) . ' ' . ucfirst($value['last_name']) ?>" data-phone="<?= $value['phone_number'] ?>" data-project="<?= $value['project_name'] ?>"></td>
							<!--<td>-->
							<!--	<?= $i ?>-->
							<!--</td>-->
							<td>
								<?= date('d/m/Y', strtotime($value['created_at'])) ?>
							</td>
							<td>
								<?= (!empty($value['project_name']) ) ? ucfirst($value['project_name']) : 'N/A' ?>
							</td>
							<td>
								<?= (!empty($value['lead_source']) ) ? ucfirst($value['lead_source']) : 'N/A'  ?>
							</td>
							<td>
								<?= ucfirst($value['first_name']) . ' ' . ucfirst($value['last_name']) ?>
							</td>
							<td>
								<?= $value['email'] ?>
							</td>
							<td>
								<?= $value['phone_number'] ?>
							</td>
							<td>
								<?php
								echo (($value['is_sms_verified']) ? "<span class='text-success'>SMS <i class='bi bi-check-circle-fill'></i></span>" : "<span class='text-danger'>SMS <i class='bi bi-x-circle-fill'></i></span>") . "<br>";
								echo (($value['is_call_verified']) ? "<span class='text-success'>CALL <i class='bi bi-check-circle-fill'></i></span>" : "<span class='text-danger'>CALL <i class='bi bi-x-circle-fill'></i></span>") . "<br>";
								echo (($value['is_email_verified']) ? "<span class='text-success'>EMAIL <i class='bi bi-check-circle-fill'></i></span>" : "<span class='text-danger'>EMAIL <i class='bi bi-x-circle-fill'></i></span>") . "<br>";
								?>
							</td>
							<td>
								<?= (($value['agentname']) ? $value['agentname'] : '-') ?>
							</td>
							<td>
								<?= $value['lead_status_name'] ?>
							</td>
							<td>
							    <div class="singleleadbtns">
								<a href="<?= base_url() . 'customer-lead-detail/' . $value['id'] ?>"
									class="btn btn-primary btn-sm mx-1">View</a>
								<a href="<?= base_url() . 'customer-sms-log-view/' . $value['id'] ?>"
									class="btn btn-outline-primary btn-sm sms">SMS Log</a>
								<a href="<?= base_url() . 'customer-add-lead-task-view/' . $value['id'] ?>"
									class="btn btn-outline-primary btn-sm sms">Add Task</a>
							    </div>
								<div class="btn-group actBtns" role="group" aria-label="Basic example">
									<button <?php if ($balance[0]['call_balance'] > 0): ?> type="button" id="callmodal"
											data-phoneNumber="<?= $value['phone_number'] ?>" data-leadid="<?= $value['id'] ?>"
											class="btn btn-outline-primary btn-sm call" <?php else: ?>
											onclick="showcallbalancetoast()" class="btn btn-outline-primary btn-sm" <?php endif ?>><i class="bi bi-telephone-fill"></i></button>
									<button <?php if ($balance[0]['sms_balance'] > 0): ?> type="button"
											onclick="document.getElementById('SMSphone').value = '<?= $value['phone_number'] ?>';document.getElementById('SMSleadid').value = '<?= $value['id'] ?>'"
											data-bs-toggle="modal" data-bs-target="#SMSstaticBackdrop"
											class="btn btn-outline-primary btn-sm sms" <?php else: ?>
											onclick="showsmsbalancetoast()" class="btn btn-outline-primary btn-sm" <?php endif ?>><i class="bi bi-chat-left-text"></i></button>
									<button <?php if ($balance[0]['email_balance'] > 0): ?> type="button" 
											onclick="document.getElementById('div_editor1').setAttribute('data-senderemail', '<?= $value['email'] ?>'); document.getElementById('div_editor1').setAttribute('data-leadid', '<?= $value['id'] ?>'); document.getElementById('div_editor1').setAttribute('data-fullname', '<?= ucfirst($value['first_name']) . ' ' . ucfirst($value['last_name']) ?>'); document.getElementById('div_editor1').setAttribute('data-phone', '<?= $value['phone_number'] ?>'); document.getElementById('div_editor1').setAttribute('data-projectname', '<?= ucfirst($value['project_name']) ?>');"
											data-bs-toggle="modal" data-bs-target="#staticBackdrop"
											class="btn btn-outline-primary btn-sm email init" <?php else: ?>
											onclick="showemailbalancetoast()" class="btn btn-outline-primary btn-sm init" <?php endif ?>><i class="bi bi-envelope"></i></button>
									<a href="<?= base_url() . 'customer-leads-track/' . $value['id'] ?>" type="button"
										class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-up-right"></i></a>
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
</div>
</div>
<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<form id="emailer">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="staticBackdropLabel">Send Email</h5>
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
								<option value="<?= $row['id']; ?>">
									<?= $row['template_name']; ?>
								</option>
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
					<button type="button" class="btn btn-info" data-bs-toggle="modal"
						data-bs-target="#gptmodalemail">Chat GPT</button>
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
<div class="modal fade" id="SMSstaticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="SMSstaticBackdropLabel" aria-hidden="true">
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
						<textarea type="text" class="form-control modaltextarea" name="sms" id="sms" maxlength="160"
							required></textarea>
						<div id="charCount">0/160</div>
						<input type="hidden" class="form-control" name="phone" id="SMSphone" required>
						<input type="hidden" class="form-control" name="leadid" id="SMSleadid" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#gptmodal">Chat
						GPT</button>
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
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<!-- GPT Modal -->
<div class="modal fade" id="gptmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="gptmodalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form id="gptmodalForm">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="gptmodalLabel">Chat GPT</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="alert alert-danger d-none" id="gptmodalError" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">Prompt<span class="text-danger">*</span></label>
						<textarea type="text" class="form-control modaltextarea" name="gptmodalPrompt"
							id="gptmodalPrompt" required></textarea>
						<label class="form-label">Response<span class="text-danger">*</span></label><button
							type="button" id="copyBtn" class="btn btn-primart d-none"><i
								class="fa-solid fa-clipboard"></i> Copy</button>
						<textarea type="text" class="form-control modaltextarea" name="gptmodalContent"
							id="gptmodalContent" disabled></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="gptmodalSpinner">
						<button class="btn btn-primary" type="button" disabled>
							<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
							Generating Response...
						</button>
					</div>
					<button type="button" id="generateresponse" class="btn btn-primary">Generate</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- GPT Email Modal -->
<div class="modal fade" id="gptmodalemail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="gptmodalLabelemail" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form id="gptmodalForm">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="gptmodalLabelemail">Chat GPT</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="alert alert-danger d-none" id="gptmodalErroremail" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">Prompt<span class="text-danger">*</span></label>
						<textarea type="text" class="form-control modaltextarea" name="gptmodalPromptemail"
							id="gptmodalPromptemail" required></textarea>
						<label class="form-label">Response<span class="text-danger">*</span></label><button
							type="button" id="copyBtnemail" class="btn btn-primart d-none"><i
								class="fa-solid fa-clipboard"></i> Copy</button>
						<textarea type="text" class="form-control modaltextarea" name="gptmodalContentemail"
							id="gptmodalContentemail" disabled></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="gptmodalSpinneremail">
						<button class="btn btn-primary" type="button" disabled>
							<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
							Generating Response...
						</button>
					</div>
					<button type="button" id="generateresponseemail" class="btn btn-primary">Generate</button>
				</div>
			</div>
		</form>
	</div>
</div>


<!-- BULK Modal -->
<div class="modal fade" id="BULKstaticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="BULKstaticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl">
		<form id="BULKemailer">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="BULKstaticBackdropLabel">Send Emails</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<?php
					// print_r($template);
					?>
					<div class="alert alert-danger d-none" id="error3" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">Template <span class="text-danger">*</span></label>
						<select class="form-control" name="template2" id="template2">
							<option value="">Select</option>
							<?php foreach ($template as $row) { ?>
								<option value="<?= $row['id']; ?>">
									<?= $row['template_name']; ?>
								</option>
							<?php } ?>
						</select>
					</div>
					<div class="form-group col-md-12">
						<label class="form-label">Subject <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="subject2" id="subject2" required>
					</div>
					<div class="form-group col-md-12">
						<label class="form-label">HTML <span class="text-danger">*</span></label>
						<span>Use: </span> <span class="text-dark">
							<a id="fullnameBtn2" href="javascript:void(0)">{{fullname}}</a>
							<a id="emailBtn2" href="javascript:void(0)">{{email}}</a>
							<a id="phoneBtn2" href="javascript:void(0)">{{phone}}</a>
							<a id="projectBtn2" href="javascript:void(0)">{{project}}</a>
						</span>
						<div id="div_editor2"></div>
						<!-- <pre><textarea class="form-control" placeholder="email text or html" name="emailer" id="emailertextarea" cols="30" rows="10" required></textarea></pre> -->
					</div>
				</div>
				<div class="modal-footer">
					<!-- <button type="button" class="btn btn-info" data-bs-toggle="modal"
						data-bs-target="#gptmodalemail">Chat GPT</button> -->
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="Spinneremail">
						<button class="btn btn-primary" type="button" disabled>
							<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
							Sending Emails...
						</button>
					</div>
					<button type="submit" class="btn btn-primary">Send</button>
				</div>
			</div>
		</form>
	</div>
</div>


<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script>
	//168 Char restriction
	$(document).ready(function () {
		$('#sms').on('input', function () {
			let text = $(this).val();
			if (text.length > 168) {
				$(this).val(text.slice(0, 160));
			}
			$('#charCount').text(text.length + '/168');
		});
	});

	function showcallbalancetoast() {
		toastr.error("Your call balance has been ended.", "Sorry!")
	}
	function showsmsbalancetoast() {
		toastr.error("Your sms balance has been ended.", "Sorry!")
	}
	function showemailbalancetoast() {
		toastr.error("Your email balance has been ended.", "Sorry!")
	}

	//SMS GPT

	$('#gptmodal').on('hidden.bs.modal', function (e) {
		$('#SMSstaticBackdrop').modal('show');
	});
	let cc = 0
	$('.init').on('click', function () {
		cc++
		if(cc == 1){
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
		}
	});
	$("#generateresponse").click(function () {
		var userMessage = $("#gptmodalPrompt").val();
		var data = {
			'model': 'gpt-3.5-turbo',
			'messages': [
				{ 'role': 'system', 'content': 'hi' },
				{ 'role': 'user', 'content': 'Instead of [Your name] ' + '<?= $_SESSION['customer_fullname'] ?> dont include [Your profession] ' + userMessage + ' \n make it very professional  but finish it in only 168 characters please dont go up then that' }
			],
			'temperature': 1,
			'max_tokens': 256,
			'top_p': 1,
			'frequency_penalty': 0,
			'presence_penalty': 0
		};
		$.ajax({
			url: 'https://api.openai.com/v1/chat/completions',
			type: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Authorization': 'Bearer <?= OPENAI_API_KEY ?>' // Replace with your actual OpenAI API key
			},
			data: JSON.stringify(data),
			beforeSend: function () {
				$("#generateresponse").prop("disabled", true);
				$("#gptmodalContent").prop("disabled", true);
				$("#generateresponse").addClass("d-none");
				$("#gptmodalSpinner").removeClass("d-none");
				$("#error").addClass("d-none");
				$("#copyBtn").addClass("d-none");
			},
			success: function (result) {
				var apiResponse = result.choices[0].message.content;
				$("#gptmodalContent").text("")
				$("#gptmodalContent").text(apiResponse)
				$("#gptmodalContent").prop("disabled", false);
				$("#gptmodalSpinner").addClass("d-none");
				$("#generateresponse").prop("disabled", false);
				$("#generateresponse").removeClass("d-none");
				$("#copyBtn").removeClass("d-none");
				initcopy()
			},
			error: function (xhr, status, error) {
				$("#gptmodalError").html('<p>GPT Error</p>');
				$("#gptmodalSpinner").addClass("d-none");
			}
		});
	});

	function initcopy() {
		$('#copyBtn').on('click', function () {
			$('#gptmodalContent').select();
			try {
				document.execCommand('copy');
				toastr.success("Successfully", "Copied!")
			} catch (err) {
				console.error('Unable to copy to clipboard', err);
			}
		});
	}

	//Email GPT

	$('#gptmodalemail').on('hidden.bs.modal', function (e) {
		$('#staticBackdrop').modal('show');
	});
	$("#generateresponseemail").click(function () {
		var userMessage = $("#gptmodalPromptemail").val();
		var data = {
			'model': 'gpt-3.5-turbo',
			'messages': [
				{ 'role': 'system', 'content': 'hi' },
				{ 'role': 'user', 'content': 'Instead of [Your name] ' + '<?= $_SESSION['customer_fullname'] ?> dont include [Your profession] ' + userMessage + ' \n make it very professional email dont include subject finish it in only 300 characters please dont go up then that' }
			],
			'temperature': 1,
			'max_tokens': 256,
			'top_p': 1,
			'frequency_penalty': 0,
			'presence_penalty': 0
		};
		$.ajax({
			url: 'https://api.openai.com/v1/chat/completions',
			type: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'Authorization': 'Bearer <?= OPENAI_API_KEY ?>' // Replace with your actual OpenAI API key
			},
			data: JSON.stringify(data),
			beforeSend: function () {
				$("#generateresponseemail").prop("disabled", true);
				$("#gptmodalContentemail").prop("disabled", true);
				$("#generateresponseemail").addClass("d-none");
				$("#gptmodalSpinneremail").removeClass("d-none");
				$("#erroremail").addClass("d-none");
				$("#copyBtnemail").addClass("d-none");
			},
			success: function (result) {
				var apiResponse = result.choices[0].message.content;
				$("#gptmodalContentemail").text("")
				$("#gptmodalContentemail").text(apiResponse)
				$("#gptmodalContentemail").prop("disabled", false);
				$("#gptmodalSpinneremail").addClass("d-none");
				$("#generateresponseemail").prop("disabled", false);
				$("#generateresponseemail").removeClass("d-none");
				$("#copyBtnemail").removeClass("d-none");
				initcopyemail()
			},
			error: function (xhr, status, error) {
				$("#gptmodalErroremail").html('<p>GPT Error</p>');
				$("#gptmodalSpinneremail").addClass("d-none");
			}
		});
	});

	function initcopyemail() {
		$('#copyBtnemail').on('click', function () {
			$('#gptmodalContentemail').select();
			try {
				document.execCommand('copy');
				toastr.success("Successfully", "Copied!")
			} catch (err) {
				console.error('Unable to copy to clipboard', err);
			}
		});
	}

	function modaldeclare() {
		$(".call").on("click", function () {
			var phoneNumber = $(this).data('phonenumber')
			var leadid = $(this).data('leadid')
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

		})
	}
</script>
<script>
	$(document).ready(function () {
		$("#bantu").change(function () {
			if (this.checked) {
				$(".bulkCheckbox").prop("checked", true);
			} else {
				$(".bulkCheckbox").prop("checked", false);
			}
		});
	});
</script>

<link rel="stylesheet" href="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte_theme_default.css" />
<script type="text/javascript" src="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte.js"></script>
<script type="text/javascript"
	src='<?= base_url() . "assets/richtext/" ?>richtexteditor/plugins/all_plugins.js'></script>
<script>
	var editor1 = new RichTextEditor("#div_editor1");
	var editor2 = new RichTextEditor("#div_editor2");
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Twilio Client SDK -->
<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>

<script>
	$(function () {
		var table = $('#dtable').DataTable({
			dom: 'Bfrtip',
			language: {
				search: '',
				searchPlaceholder: "Search..."
			},
			pageLength: 25,
			paging: true,
			responsive: true,
			buttons: [
				'copy',
				'excel',
				'csv'
			],

		});
		$('#sorter').on('change', function () {
            var selectedValue = $(this).val();
            table.order([2, selectedValue]).draw(); // Change the index to 2 for the third column
        });

		function ucfirst(str) {
			return str.charAt(0).toUpperCase() + str.slice(1);
		}
		function formatDateToYMD(dateString) {
			// Create a Date object from the input string
			const date = new Date(dateString);

			// Check if the conversion was successful
			if (isNaN(date)) {
				throw new Error('Invalid date string');
			}

			// Get year, month, and day components
			const year = date.getFullYear().toString();
			const month = (date.getMonth() + 1).toString().padStart(2, '0'); // Months are zero-based
			const day = date.getDate().toString().padStart(2, '0');

			// Return formatted date string
			// return `${year}-${month}-${day}`;
			return `${day}/${month}/${year}`;
		}
		$("#filter").on("submit", function (e) {
			e.preventDefault();
			var formdata = new FormData(this);
			$.ajax({
				url: "<?php echo base_url() . "customer-leads-filter-submit"; ?>",
				type: "post",
				data: formdata,
				processData: false, // tell jQuery not to process the data
				contentType: false, // tell jQuery not to set contentType
				cache: false,
				beforeSend: function () {
					$(":submit").prop("disabled", true);
					$(":submit").addClass("d-none");
					$("#spinner").removeClass("d-none");
					$("#error").addClass("d-none");
				},
				success: function (res) {
					let obj = JSON.parse(res);
					var filteredRowCount = obj.length;
					console.log("filteredRowCount", filteredRowCount);

					// Set the page length to the desired value
					table.page.len(25);

					// Calculate the page number based on the filtered row count
					var pageNumber = Math.max(0, Math.floor((filteredRowCount - 1) / 25));

					// Go to the calculated page with filtered data
					table.page(pageNumber).draw();
					let i = 1;
					let html = ''
					function ucfirst(str) {
						return str.charAt(0).toUpperCase() + str.slice(1);
					}	
					$.each(obj, function (key, value) {
						var date = formatDateToYMD(value.created_at)
						// console.log(key, value);
						html += '<tr>'
						html += '<td> <input type="checkbox" class="bulkCheckbox" value="' + value.id + '" data-email="' + value.email + '" data-fullname="' + ucfirst(value.first_name) + ' ' + ucfirst(value.last_name) + '" data-phone="' + value.phone_number + '" data-project="' + value.project_name + '"> </td>'
						// html += '<td>' + i + '</td>'
						html += '<td>' + date + '</td>'
						html += '<td>' + ((value.project_name) ? value.project_name : 'N/A') + '</td>'
						html += '<td>' + ((value.lead_source) ? value.lead_source : 'N/A') + '</td>'
						html += '<td>' + ucfirst(value.first_name) + ' ' + ucfirst(value.last_name) + '</td>'
						html += '<td>' + value.email + '</td>'
						html += '<td>' + value.phone_number + '</td>'
						console.log(value.is_sms_verified, ",", value.is_call_verified, ",", value.is_email_verified)
						html +=
							'<td>' +
							((parseInt(value.is_sms_verified)) ? "<span class='text-success'>SMS <i class='bi bi-check-circle-fill'></i></span>" : "<span class='text-danger'>SMS <i class='bi bi-x-circle-fill'></i></span>") + "<br>" +
							((parseInt(value.is_call_verified)) ? "<span class='text-success'>CALL <i class='bi bi-check-circle-fill'></i></span>" : "<span class='text-danger'>CALL <i class='bi bi-x-circle-fill'></i></span>") + "<br>" +
							((parseInt(value.is_email_verified)) ? "<span class='text-success'>EMAIL <i class='bi bi-check-circle-fill'></i></span>" : "<span class='text-danger'>EMAIL <i class='bi bi-x-circle-fill'></i></span>") + "<br>" +
							'</td>'
						html += '<td>' + ((value.agentname) ? value.agentname : '-') + '</td>'
						html += '<td>' + ((value.lead_status_name) ? value.lead_status_name : '-') + '</td>'
						html += '<td>'
						html += '<a href="<?= base_url() . 'customer-lead-detail/' ?>' + value.id + '" class="btn btn-primary btn-sm ">Edit</a>'
						html += '<a href="<?= base_url() . 'customer-sms-log-view/' ?>' + value.id + '" class="btn btn-outline-primary btn-sm sms ml-2">SMS Log</a>'
						html += '<hr>'
						html += '<div class="btn-group" role="group" aria-label="Basic example">'
						html += '<button type="button" class="btn btn-outline-primary btn-sm call" data-phoneNumber="' + value.phone_number + '" data-leadid="' + value.id + '"><i class="bi bi-telephone-fill"></i></button>'
						// html += '<button type="button" id="callmodal" class="btn btn-outline-primary btn-sm call" data-phoneNumber="' + value.phone_number + '" data-leadid="' + value.id + '"><i class="bi bi-telephone-fill"></i></button>'
						html += '<button type="button" class="btn btn-outline-primary btn-sm sms" onclick="document.getElementById(\'SMSphone\').value = ' + value.phone_number + ';document.getElementById(\'SMSleadid\').value = ' + value.id + ' " data-bs-toggle="modal" data-bs-target="#SMSstaticBackdrop"><i class="bi bi-chat-left-text"></i></button>'
						html += '<button type="button" class="btn btn-outline-primary btn-sm email" onclick="document.getElementById(\'div_editor1\').setAttribute(\'data-senderemail\', \'' + value.email + '\'); document.getElementById(\'div_editor1\').setAttribute(\'data-leadid\', \'' + value.id + '\'); document.getElementById(\'div_editor1\').setAttribute(\'data-fullname\', \'' + value.first_name + ' ' + value.last_name + '\'); document.getElementById(\'div_editor1\').setAttribute(\'data-phone\', \'' + value.phone_number + '\'); document.getElementById(\'div_editor1\').setAttribute(\'data-projectname\', \'' + value.project_name + '\');" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bi bi-envelope"></i></button>'
						// html += '<button type="button" class="btn btn-outline-primary btn-sm email" onclick="document.getElementById(\'div_editor1 \').setAttribute(\'data-senderemail\', \'' + value.email + '\'); document.getElementById(\'div_editor1 \').setAttribute(\'data-leadid\',\'' + value.id + '\')" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bi bi-envelope"></i></button>'
						html += '<a href="<?= base_url() . 'customer-leads-track/' ?>' + value.id + '" type="button" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-up-right"></i></a>'
						html += '</div>'
						html += '</td>'
						html += '</tr>'
						i++
					});
					$("#tablebody").html('');
					$("#tablebody").html(html);
					
					$("#spinner").addClass("d-none");
					$(":submit").prop("disabled", false);
					$(":submit").removeClass("d-none");
					modaldeclare()
				},
				error: function (error) {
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
<script>
	$(document).ready(function () {
		$('#bulkEditButton').click(function () {
			const selectedIds = [];
			$('.bulkCheckbox:checked').each(function () {
				selectedIds.push($(this).val());
			});
			if (selectedIds.length > 0) {
				const form = $('<form>').attr({
					method: 'post',
					action: '<?= base_url() ?>customer-bulk-edit-leads'
				});
				$.each(selectedIds, function (index, id) {
					$('<input>').attr({
						type: 'hidden',
						name: 'selectedIds[]',
						value: id
					}).appendTo(form);
				});
				form.appendTo('body').submit();
			} else {
				toastr.error("Please select leads to edit!", "Error");
			}
		});

		var selectedEmail = [];
		var selectedIds = [];
		var selectedPhones = [];
		var selectedFullnames = [];
		var selectedprojectname = [];
		var cd = 0
		$('#bulkEmailButton').click(function () {
			cd++
			$('.bulkCheckbox:checked').each(function () {
				selectedEmail.push($(this).data('email'));
			});
			if (selectedEmail.length > 0) {
				$('.bulkCheckbox:checked').each(function () {
					selectedIds.push($(this).val());
				});
				$('.bulkCheckbox:checked').each(function () {
					selectedPhones.push($(this).data('phone'));
				});
				$('.bulkCheckbox:checked').each(function () {
					selectedFullnames.push($(this).data('fullname'));
				});
				$('.bulkCheckbox:checked').each(function () {
					selectedprojectname.push($(this).data('project'));
				});
				$("#BULKstaticBackdrop").modal('show')

				if(cd == 1){
					$("#fullnameBtn2").on('click', function () {
						let existingHTML = editor2.getHTMLCode();
						let lastIndex = existingHTML.lastIndexOf('</p>');
						if (lastIndex !== -1) {
							existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
						}
						let newHTML = '<span>{{fullname}}</span>';
						editor2.setHTMLCode(existingHTML + newHTML);
					});
					$("#emailBtn2").on('click', function () {
						let existingHTML = editor2.getHTMLCode();
						let lastIndex = existingHTML.lastIndexOf('</p>');
						if (lastIndex !== -1) {
							existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
						}
						let newHTML = '<span>{{email}}</span>';
						editor2.setHTMLCode(existingHTML + newHTML);
					});
					$("#phoneBtn2").on('click', function () {
						let existingHTML = editor2.getHTMLCode();
						let lastIndex = existingHTML.lastIndexOf('</p>');
						if (lastIndex !== -1) {
							existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
						}
						let newHTML = '<span>{{phone}}</span>';
						editor2.setHTMLCode(existingHTML + newHTML);
					});
					$("#projectBtn2").on('click', function () {
						let existingHTML = editor2.getHTMLCode();
						let lastIndex = existingHTML.lastIndexOf('</p>');
						if (lastIndex !== -1) {
							existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
						}
						let newHTML = '<span>{{project}}</span>';
						editor2.setHTMLCode(existingHTML + newHTML);
					});
				}
			} else {
				toastr.error("Please select leads to send email!", "Error");
			}
		});

		$("#BULKemailer").on("submit", function (e) {
			if(selectedIds.length > <?= $balance[0]['email_balance'] ?>){
				toastr.error("You don`t have enough balance!", "Error")
				return false
			}
			e.preventDefault();
			var html = editor2.getHTMLCode();
			var email = selectedEmail
			var leadid = selectedIds
			var phone = selectedPhones
			var fullname = selectedFullnames
			var projectname = selectedprojectname
			var subject = $("#subject2").val()
			
			$.ajax({
				url: "<?php echo base_url() . "customer-send-bulk-email-submit"; ?>",
				type: "post",
				data: {
					html: html,
					leadid: leadid,
					email: email,
					phone: phone,
					fullname: fullname,
					projectname: projectname,
					subject: subject
				},
				beforeSend: function () {
					$(":submit").prop("disabled", true);
					$(":submit").addClass("d-none");
					$("#Spinneremail").removeClass("d-none");
					$("#error3").addClass("d-none");
				},
				success: function (res) {
					let obj = JSON.parse(res);
					if (obj.error) {
						$("#error3").html(obj.error);
						$("#error3").removeClass("d-none");
						$("#Spinneremail").addClass("d-none");
						$(":submit").removeClass("d-none");
						toastr.error("Please check errors list!", "Error");
						$(window).scrollTop(0);
					} else if (obj.success) {
						$("#Spinneremail").addClass("d-none");
						toastr.success("Success!", "All emails have been sent Successfully!");
						setTimeout(function () {
							window.location = '<?php echo base_url() . 'customer-leads-manage' ?>';
						}, 1000);
					} else {
						$("#Spinneremail").addClass("d-none");
						$(":submit").prop("disabled", false);
						$(":submit").removeClass("d-none");
						toastr.error("Something bad happened!", "Error");
						$(window).scrollTop(0);
					}
					$(":submit").prop("disabled", false);
				},
				error: function (error) {
					toastr.error("Error while sending request to server!", "Error");
					$(window).scrollTop(0);
					$("#Spinneremail").addClass("d-none");
					$(":submit").prop("disabled", false);
					$(":submit").removeClass("d-none");
				}
			})
		})
	});
</script>
<script>
	$("#template").on("focusout", function () {
		let selected_template = $('#template').find(":selected").val()
		$("#subject").val("")
		editor1.setHTMLCode("")
		if (selected_template) {
			$.ajax({
				url: '<?= base_url() ?>customer-get-email-template-by-id',
				data: {
					id: selected_template
				},
				method: "post",
				success: function (data) {
					let obj = JSON.parse(data);
					$("#subject").val(obj[0].subject)
					let decodedHTML = $("<div>").html(obj[0].template_html).text();
					editor1.setHTMLCode(decodedHTML);
					// $("#emailertextarea").html(obj[0].template_html)
				}
			})
		}
	})
	$("#template2").on("focusout", function () {
		let selected_template = $('#template2').find(":selected").val()
		$("#subject2").val("")
		editor2.setHTMLCode("")
		if (selected_template) {
			$.ajax({
				url: '<?= base_url() ?>customer-get-email-template-by-id',
				data: {
					id: selected_template
				},
				method: "post",
				success: function (data) {
					let obj = JSON.parse(data);
					$("#subject2").val(obj[0].subject)
					let decodedHTML = $("<div>").html(obj[0].template_html).text();
					editor2.setHTMLCode(decodedHTML);
					// $("#emailertextarea").html(obj[0].template_html)
				}
			})
		}
	})
	$("#callbuttons").hide();
	$("#unmute-btn").hide();
	$(document).ready(function () {
		$(".call").on("click", function () {
			var phoneNumber = $(this).data('phonenumber')
			var leadid = $(this).data('leadid')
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

		})
	});
	//SMS
	$("#smssend").on("submit", function (e) {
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
				leadid: leadid
			},
			beforeSend: function () {
				$(":submit").prop("disabled", true);
				$(":submit").addClass("d-none");
				$("#spinner").removeClass("d-none");
				$("#error2").addClass("d-none");
			},
			success: function (res) {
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
					toastr.success("Welcome!", "On Board!");
					setTimeout(function () {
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
			error: function (error) {
				toastr.error("Error while sending request to server!", "Error");
				$(window).scrollTop(0);
				$("#spinner").addClass("d-none");
				$(":submit").prop("disabled", false);
				$(":submit").removeClass("d-none");
			}
		})
	})
	// EMAIL
	$("#emailer").on("submit", function (e) {
		e.preventDefault();
		var html = editor1.getHTMLCode();
		var email = $("#div_editor1").data("senderemail");
		var leadid = $("#div_editor1").data("leadid");
		var phone = $("#div_editor1").data("phone");
		var fullname = $("#div_editor1").data("fullname");
		var projectname = $("#div_editor1").data("projectname");
		$.ajax({
			url: "<?php echo base_url() . "customer-send-email-submit"; ?>",
			type: "post",
			data: {
				html: html,
				leadid: leadid,
				email: email,
				phone: phone,
				fullname: fullname,
				projectname: projectname
			},
			beforeSend: function () {
				$(":submit").prop("disabled", true);
				$(":submit").addClass("d-none");
				$("#spinner").removeClass("d-none");
				$("#error3").addClass("d-none");
			},
			success: function (res) {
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
					setTimeout(function () {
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
			error: function (error) {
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
	const container = document.querySelector('#items-container');

	let startY;
	let startX;
	let scrollLeft;
	let scrollTop;
	let isDown;

	container.addEventListener('mousedown', e => mouseIsDown(e));
	container.addEventListener('mouseup', e => mouseUp(e))
	container.addEventListener('mouseleave', e => mouseLeave(e));
	container.addEventListener('mousemove', e => mouseMove(e));

	function mouseIsDown(e) {
		isDown = true;
		startY = e.pageY - container.offsetTop;
		startX = e.pageX - container.offsetLeft;
		scrollLeft = container.scrollLeft;
		scrollTop = container.scrollTop;
	}
	function mouseUp(e) {
		isDown = false;
	}
	function mouseLeave(e) {
		isDown = false;
	}
	function mouseMove(e) {
		if (isDown) {
			e.preventDefault();
			//Move vertcally
			const y = e.pageY - container.offsetTop;
			const walkY = y - startY;
			container.scrollTop = scrollTop - walkY;

			//Move Horizontally
			const x = e.pageX - container.offsetLeft;
			const walkX = x - startX;
			container.scrollLeft = scrollLeft - walkX;

		}
	}
</script>