<?php
$pagetab = 'Leads';
$pagename = 'Assign';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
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
	.btn-primary, .pagination .page-item.active .page-link{
        background-color: #2453d6 !important;
        box-shadow: none !important;
        border-color: #2453d6 !important;
    }
    .btn-primary:hover{
        background-color: #2453d6bd !important;
    }
    .btn-primary:focus, #myTable_filter input:hover, .btn-primary  {
        border-color: #2453d6 !important;
    }
    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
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
						Select the Agent You Want to Assign the Lead To...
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
		<form id="regstr">
			<div class="card mt-3  cardbtnwrap">
				<div class="card-header">
					<div class="form-group col-md-12">
						<div class="alert alert-danger d-none" role="alert" id="error"></div>
						<div class="input-group">
							<select name="agent" class="form-control" id="agent" required>
								<option value="">Select</option>
								<?php foreach ($agents as $key => $value) : ?>
									<option value="<?= $value['id'] ?>" data-email="<?= $value['email'] ?>"><?= $value['fullname'] ?></option>
								<?php endforeach; ?>
							</select>
							<div class="input-group-append ms-2">
								<div class="text-center d-none" id="spinner">
									<div class="spinner-border" role="status">
										<span class="sr-only">Loading...</span>
									</div>
								</div>
								<button type="submit" class="btn btn-primary">Assign</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body table-responsive">
					<table id="dtable" class="table table-bordered" width="100%">
						<thead>
							<tr>
								<th>Check <input type="checkbox" id="bantu"></th>
								<th>Created At</th>
								<th>Project</th>
								<th>Source</th>
								<th>Fullname</th>
								<th>E-mail</th>
								<th>Phone</th>
							</tr>
						</thead>
						<tbody id="tablebody">
							<?php $i = 1; ?>
							<?php foreach ($data as $key => $value) : ?>
								<tr>
									<td><input type="checkbox" class="bulkCheckbox" name="assign[]" value="<?= $value['id'] ?>"></td>
									<td><?= date('d/m/Y', strtotime($value['created_at'])) ?></td>
									<td><?= (!empty($value['project_name']) ) ? ucfirst($value['project_name']) : 'N/A' ?></td>
									<td><?= (!empty($value['lead_source']) ) ? ucfirst($value['lead_source']) : 'N/A'  ?></td>
									<td><?= ucfirst($value['first_name']) . ' ' . ucfirst($value['last_name']) ?></td>
									<td><?= $value['email'] ?></td>
									<td><?= $value['phone_number'] ?></td>
								</tr>
								<?php $i++; ?>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</form>
		<!-- /Table -->
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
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
<script>
	$(function() {
		var table = $('#dtable').DataTable({
			dom: 'Bfrtip',
			language: {
				search: '',
				searchPlaceholder: "Search..."
			},
			paging: false,
			responsive: true,
			buttons: [
				'copy',
				'excel',
				'csv'
			],
			order: [
				[1, 'asc']
			]
		});

		$("#regstr").on("submit", function(e) {
			e.preventDefault();
			let formdata = new FormData(this);
			let agent_email = $("#agent").find(':selected').data('email');
 			formdata.append('agent_email', agent_email)
			$.ajax({
				url: "<?php echo base_url() . "customer-leads-assign-submit"; ?>",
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
						toastr.success("Success!", "Hurray");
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
			formdata.append('page', 'assign')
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
					let html = ''
					function ucfirst(str) {
						return str.charAt(0).toUpperCase() + str.slice(1);
					}	
					$.each(obj, function (key, value) {
						var date = formatDateToYMD(value.created_at)
						html += '<tr>'
						html += '<td> <input type="checkbox" class="bulkCheckbox" name="assign[]" value="' + value.id + '"> </td>'
						html += '<td>' + date + '</td>'
						html += '<td>' + ((value.project_name) ? value.project_name : 'N/A') + '</td>'
						html += '<td>' + ((value.lead_source) ? value.lead_source : 'N/A') + '</td>'
						html += '<td>' + ucfirst(value.first_name) + ' ' + ucfirst(value.last_name) + '</td>'
						html += '<td>' + value.email + '</td>'
						html += '<td>' + value.phone_number + '</td>'
					});
					$("#tablebody").html('');
					$("#tablebody").html(html);
					
					$("#spinner").addClass("d-none");
					$(":submit").prop("disabled", false);
					$(":submit").removeClass("d-none");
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
	});
</script>