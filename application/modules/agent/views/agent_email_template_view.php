<?php
$pagetab = 'Template';
$pagename = 'Email Template Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
	 .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav > .nav-item.active > .nav-link .svg-icon{
        filter: brightness(10);
    }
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
		<div class="card mt-3">
			<div class="card-header d-flex justify-content-end">
				<a href="<?= base_url() . 'agent-connect-email' ?>" class="btn btn-primary m-2 d-none">Connect Email</a>
				<a href="<?= base_url() . 'agent-add-email-template-view' ?>" class="btn btn-primary m-2">Create Template</a>
			</div>
			<div class="card-body cardbtnwrap table-responsive">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Name</th>
							<th>Subject</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach ($data as $key => $value) : ?>
							<tr>
								<td><?= $i ?></td>
								<td><?= ucfirst($value['template_name']) ?></td>
								<td><?= ucfirst($value['subject']) ?></td>
								<td><?= (($value['status'])?'Active':'Inactive') ?></td>
								<?php if(isset($value['agent_id']) && $value['agent_id'] == $_SESSION['agent_id']) : ?>
								<td>
									<a href="<?= base_url() . 'agent-edit-email-template-view/' . $value['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
								</td>
								<?php else : ?>
									<td> You can't edit this </td>
								<?php endif ?>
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