<?php

$pagetab = 'Users';

$pagename = 'Agents';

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

		<div class="card mt-3 cardbtnwrap">

			<div class="card-header d-flex justify-content-end">

				<a href="<?= base_url() . 'customer-add-agents' ?>" class="btn btn-primary">Add More</a>

			</div>

			<div class="card-body table-responsive">

				<table id="dtable" class="table table-bordered" width="100%">

					<thead>

						<tr>

							<th>S.No</th>

							<th>E-mail</th>

							<th>Name</th>

							<th>Phone</th>

							<th>Last Login</th>

							<th>Status</th>

							<th>Action</th>

						</tr>

					</thead>

					<tbody>

						<?php $i = 1; ?>

						<?php foreach($data as $key => $value) : ?>

						<tr>

							<td><?= $i ?></td>

							<td><?= $value['email']?></td>

							<td><?= $value['fullname']?></td>

							<td><?= $value['phone_number']?></td>

							<td><?= date('d-M-Y H:i:s', strtotime($value['last_logged_in'])) ?></td>

							<td><?= ($value['status'])? "Active" : "Inactive"?></td>

							<td>

								<a href="<?= base_url() .'customer-edit-agent/'.$value['id']?>" class="btn btn-primary btn-sm">Edit</a>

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