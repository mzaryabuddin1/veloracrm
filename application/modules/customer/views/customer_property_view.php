<?php

$pagetab = 'Property';

$pagename = 'Property Management';

?>

<?php require('common/header.php'); ?>

<?php require('common/navigation.php'); ?>

<?php require('common/sidenav.php'); ?>

<style>

	.switch {

		position: relative;

		display: inline-block;

		width: 60px;

		height: 34px;

	}



	.switch input {

		opacity: 0;

		width: 0;

		height: 0;

	}



	.slider {

		position: absolute;

		cursor: pointer;

		top: 0;

		left: 0;

		right: 0;

		bottom: 0;

		background-color: #ccc;

		-webkit-transition: .4s;

		transition: .4s;

	}



	.slider:before {

		position: absolute;

		content: "";

		height: 26px;

		width: 26px;

		left: 4px;

		bottom: 4px;

		background-color: white;

		-webkit-transition: .4s;

		transition: .4s;

	}



	input:checked+.slider {

		background-color: #2196F3;

	}



	input:focus+.slider {

		box-shadow: 0 0 1px #2196F3;

	}



	input:checked+.slider:before {

		-webkit-transform: translateX(26px);

		-ms-transform: translateX(26px);

		transform: translateX(26px);

	}



	/* Rounded sliders */

	.slider.round {

		border-radius: 34px;

	}



	.slider.round:before {

		border-radius: 50%;

	}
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

		<div class="card mt-3 cardbtnwrap">

			<div class="card-header d-flex justify-content-end">

				<a href="<?= base_url() . 'customer-add-property-view' ?>" class="btn btn-primary m-2">Add More</a>

			</div>

			<div class="card-body table-responsive">

				<div class="text-center d-none" id="spinner2">

					<div class="lds-ellipsis">

						<div></div>

						<div></div>

						<div></div>

						<div></div>

					</div>

				</div>

				<div class="alert alert-danger d-none" id="error2" role="alert"></div>

				<table id="dtable" class="table table-bordered" width="100%">

					<thead>

						<tr>

							<th>S.No</th>

							<th>Product Name</th>

							<th>Price</th>

							<th>Area</th>

							<th>Rooms</th>

							<th>Type</th>

							<th>Description</th>


							<th>Action</th>

						</tr>

					</thead>

					<tbody>

						<?php $i = 1; ?>

						<?php foreach ($data as $key => $value) : ?>

							<tr>

								<td><?= $i ?></td>

								<td><?= $value['title'] ?></td>

								<td><?= $value['price'] ?></td>

								<td><?= $value['area'] ?></td>

								<td><?= $value['rooms'] ?></td>

								<td><?= $value['type_name'] ?></td>

								<td><?= $value['desc'] ?></td>

								<td>

									<a href="<?= base_url() . 'customer-edit-property-view/' . $value['id'] ?>" class="btn btn-primary btn-sm">Edit</a>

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



