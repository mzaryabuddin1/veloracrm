<?php
$pagetab = 'Packages';
$pagename = 'Sales';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
            .adminusertable .dt-buttons button, .adminusertable .dt-buttons button:focus {
        background: #2453d6 !important;
        background-color: #2453d6c4;
        border-color: #2453d6c4;
    }
    .adminusertable .dt-buttons button:hover {
        background-color: #2453d6c4 !important;
    }
    .form-control:focus, .form-select:focus, .form-control:hover {
    border-color: #2453d6 !important;
}
.btn-primary:focus, #myTable_filter input:hover, .btn-primary {
    border-color: #2453d6 !important;
}
.btn-primary, .pagination .page-item.active .page-link {
    background-color: #2453d6 !important;
    box-shadow: none !important;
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
		<div class="card mt-3">
			<div class="card-body table-responsive adminusertable">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Customer</th>
							<th>Package</th>
							<th>Username</th>
							<th>Amount</th>
							<th>Calls</th>
							<th>Sms</th>
							<th>Email</th>
							<th>Agents</th>
							<th>Valid until</th>
							<th>Payment note</th>
							<th>Datetime</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach($data as $key => $value) : ?>
						<tr>
							<td><?= $i ?></td>
							<td><?= $value['buyed_by'] ?></td>
							<td><?= $value['package_name'] ?></td>
							<td><?= $value['fullname']?></td>
							<td><?= $value['amount']?></td>
							<td><?= $value['no_of_calls']?></td>
							<td><?= $value['no_of_sms']?></td>
							<td><?= $value['no_of_email']?></td>
							<td><?= $value['no_of_agents']?></td>
							<td><?= $value['valid_until'] ? date('d-M-Y', strtotime($value['valid_until'])) : '-' ?></td>
							<td><?= html_escape((string) $value['note']) ?></td>
							<td><?= $value['created_at'] ?></td>
						</tr>
						<?php $i++; ?>
						<?php endforeach;?>
					</tbody>
				</table>
			</div>
		</div>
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
	
