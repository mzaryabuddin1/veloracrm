<?php
$pagetab = 'Users';
$pagename = 'Customers';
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
.tableBtns a:first-child {
    margin-bottom: 10px;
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
			<div class="card-header d-flex justify-content-end">
				<!-- <a href="<?= base_url() . 'add-customer' ?>" class="btn btn-primary">Add More</a> -->
			</div>
			<div class="card-body table-responsive adminusertable">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Type</th>
							<th>Username</th>
							<th>E-mail</th>
							<th>Plan</th>
							<th>Created At</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach($data as $key => $value) : ?>
						<tr>
							<td><?= $i ?></td>
							<td><?= $value['role'] ?></td>
							<td><?= $value['fullname']?></td>
							<td><?= $value['email']?></td>
							<td>
								<?php $st = plan_state($value); $left = plan_days_left($value); ?>
								<span class="badge <?= plan_is_active($st) ? ($st === 'paid' ? 'bg-success' : 'bg-primary') : 'bg-danger' ?>"><?= plan_label($st) ?></span>
								<?php if ($st === 'paid' && $value['package_name']) : ?><div class="small text-muted"><?= html_escape($value['package_name']) ?></div><?php endif; ?>
								<?php if ($left !== null && plan_is_active($st)) : ?><div class="small text-muted"><?= $left ?> day(s) left</div><?php endif; ?>
							</td>
							<td><?= date('d-M-Y', strtotime($value['created_at']))?></td>
							<td><?= ($value['status'])? "Active" : "Inactive"?></td>
							<td>
								<div class="tableBtns">
								    <a href="<?= base_url() .'admin-customer-plan/'.$value['id']?>" class="btn btn-success btn-sm">Plan</a>
								    <a href="<?= base_url() .'edit-customer/'.$value['id']?>" class="btn btn-primary btn-sm">Edit</a>
								<a href="<?= base_url() .'assign-leads-to-customer/'.$value['id']?>" class="btn btn-secondary btn-sm">Assign Leads</a>
								</div>
                            </td>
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