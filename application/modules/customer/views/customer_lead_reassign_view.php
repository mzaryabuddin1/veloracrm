<?php
$pagetab = 'Leads';
$pagename = 'Re Assign';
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
						<?= $pagename; ?>
					</h1>
				</div>
			</div>
		</div>
		<!-- /Page Header -->
		<!-- Table -->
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
								<button type="submit" class="btn btn-primary">Re Assign</button>
							</div>
						</div>
					</div>
				</div>
				<div class="card-body table-responsive">
					<table id="dtable" class="table table-bordered" width="100%">
						<thead>
							<tr>
								<th>Check <input type="checkbox" id="bantu"></th>
								<th>Project</th>
								<th>Fullname</th>
								<th>E-mail</th>
								<th>Phone</th>
							</tr>
						</thead>
						<tbody>
							<?php $i = 1; ?>
							<?php foreach ($data as $key => $value) : ?>
								<tr>
									<td><input type="checkbox" class="bulkCheckbox" name="assign[]" value="<?= $value['id'] ?>"></td>
									<td><?= ucfirst($value['project_name']) ?></td>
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
	$(document).ready(function() {
		$('#dtable').DataTable({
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
	});
	$(function() {
		$("#regstr").on("submit", function(e) {
			e.preventDefault();
			let formdata = new FormData(this);
			let agent_email = $("#agent").find(':selected').data('email');
 			formdata.append('agent_email', agent_email)
			$.ajax({
				url: "<?php echo base_url() . "customer-leads-reassign-submit"; ?>",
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
	});
</script>