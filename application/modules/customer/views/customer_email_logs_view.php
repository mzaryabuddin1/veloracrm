<?php
$pagetab = 'Leads';
$pagename = 'Email Logs';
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
				
				<div class="card-body table-responsive">
					<table id="dtable" class="table table-bordered" width="100%">
						<thead>
							<tr>
								<th>Fullname</th>
								<th>E-mail</th>
								<th>Phone</th>
								<th>Message</th>
								<th>Datetime</th>
								<th>Full Message</th>
							</tr>
						</thead>
						<tbody>
							<?php $i = 1; $data = $data->result_array(); ?>
							<?php foreach ($data as $key => $value) : ?>
								<tr>
									<td><?= ucfirst($value['first_name']) . ' ' . ucfirst($value['last_name']) ?></td>
									<td><?= $value['lead_email'] ?></td>
									<td><?= $value['phone_number'] ?></td>
									<td><?php 
										$email = strip_tags($value['email']);
										if (strlen($email) > 20) {
											echo substr($email, 0, 20) . "...";
										}else{
											echo $email;
										} ?></td>
									<td><?= $value['created_at'] ?></td>
									<td><button type="button" class="btn btn-primary modal-pop" data-id="<?= $value['id'] ?>" >View</button></td>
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


<div class="modal fade bd-example-modal-lg" tabindex="-1" id="myModal" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="exampleModalLongTitle">Email</h5>
       </div>
	   <div class="modal-body" id="message">
      </div>
    </div>
  </div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script>
	
	$(".modal-pop").click(function () { 
		var id = $(this).data("id");
		$.ajax({
			url: "<?= base_url() ?>getemaillogbyid",
			type: "POST",
			data: {id: id},
			success: function (response) {
				let result = JSON.parse(response)
				$("#message").html(result.message)
				$('#myModal').modal('show')
			}
		})
	})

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
	});
</script>