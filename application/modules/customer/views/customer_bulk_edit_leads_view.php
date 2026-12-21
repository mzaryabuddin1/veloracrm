<?php
$pagetab = 'Leads';
$pagename = 'Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.14.5/xlsx.full.min.js"></script>
<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-xxl">
		<form id="regstr_tbl">
			<!-- Table -->
			<div class="card mt-3">
				<div class="card-header d-flex justify-content-start">
					<h6>Edit Leads</h6>
				</div>
				<div class="card-body">
					<table id="dtable" class="table table-bordered" width="100%">
						<thead>
							<tr></tr>
							<th class="d-none">IDs</th>
							<th>Firstname</th>
							<th>Lastname</th>
							<th>Phone</th>
							<th>E-mail</th>
							</tr>
						</thead>
						<tbody id="tablebody">
							<?php foreach ($leads as $key => $value) : ?>
								<tr>
									<td class="d-none"><input class="form-control" type="hidden" readonly value="<?= $value['id'] ?>" name="id[]" required></td>
									<td><input class="form-control" type="text" value="<?= $value['first_name'] ?>" name="first_name[]" required></td>
									<td><input class="form-control" type="text" value="<?= $value['last_name'] ?>" name="last_name[]" required></td>
									<td><input class="form-control" type="text" value="<?= $value['phone_number'] ?>" name="phone_number[]" required></td>
									<td><input class="form-control" type="text" value="<?= $value['email'] ?>" name="email[]" required></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<div class="row">
						<div class="text-center d-none" id="spinner">
							<div class="spinner-border" role="status"><span class="sr-only">Loading...</span></div>
						</div>
						<div class="col-12  d-flex justify-content-end"><button type="submit" class="btn btn-success">UPDATE</button></div>
					</div>
				</div>
			</div>
			<!-- /Table -->
		</form>
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>

<script>
	$(function() {
		$("#regstr_tbl").on("submit", function(e) {
			e.preventDefault();
			var formdata = new FormData(this);

			$.ajax({
				url: "<?php echo base_url() . "customer-bulk-edit-leads-submit"; ?>",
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