<?php
$pagetab = 'Leads';
$pagename = 'Twilio Call Logs';
// echo "<pre>";
// print_r($data);
// exit;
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
								<th>Date</th>
								<th>From</th>
								<th>To</th>
								<th>Call Duration</th>
								<th>Status</th>
								<th class="d-none">Price</th>
								<th>Direction</th>
								<!-- <th>psid</th> -->
								<th>Recording</th>
							</tr>
						</thead>
						<tbody>
						
							<?php foreach ($data as $key => $value) : ?>
								<tr>
									<td><?php print_r($value['startTime']->format('Y-m-d H:i:s')) ?></td>
									<td><?= $value['from'] ?></td>
									<td><?= $value['to'] ?></td>
									<td><?= $value['duration'] ?> sec.</td>
									<td><?= $value['status'] ?></td>
									<td class="d-none"><?= $value['price'] ?></td>
									<td><?= $value['direction'] ?></td>
									<!-- <td><? //= ($value['parentCallSid']!='')?$value['parentCallSid']:$value['sid'] ?></td> -->
										<?php if( $value['parentCallSid'] !='' && $value['duration']):?>
									<td><a href="<?= base_url()?>open-recording/<?= $value['parentCallSid'] ?>/<?= $value['startTime']->format('Y-m-d H')?>/psid" target="_blank">Recording</a> </td>
									<?php  elseif($value['sid'] !='' && $value['duration']):?>
									<td><a href="<?= base_url()?>open-recording/<?= $value['sid'] ?>/<?= $value['startTime']->format('Y-m-d H')?>/sid" target="_blank">Recording</a> </td>

										<?php else:?>
										<td></td>
										<?php  endif ?>
								</tr>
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