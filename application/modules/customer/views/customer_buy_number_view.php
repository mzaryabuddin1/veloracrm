<?php
$pagetab = 'Buy';
$pagename = 'Contact Number Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
	.cardbtnwrap .btn-group .btn-secondary {
		background: #2453d6 !important;
		border: 1px solid #2453d6 !important;
		color: #fff !important;
	}

	.cardbtnwrap .btn-group .btn-secondary:hover,
	.cardbtnwrap .btn-group .btn-secondary:active {
		background: transparent !important;
		border-color: #2453d6 !important;
		color: #2453d6 !important;
	}

	.btn-primary,
	.pagination .page-item.active .page-link {
		background-color: #2453d6 !important;
		box-shadow: none !important;
		border-color: #2453d6 !important;
	}

	.btn-primary:hover {
		background-color: #2453d6bd !important;
	}

	.btn-primary:focus,
	#myTable_filter input:hover,
	.btn-primary {
		border-color: #2453d6 !important;
	}

	.form-control:focus,
	.form-select:focus,
	.form-control:hover {
		border-color: #2453d6 !important;
	}
	.instext{
	    font-weight: 500;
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
							<select name="region" class="form-control" id="region" required>
								<option value="">Select</option>
								<?php
								$regions = array(
									"United States" => "US",
									"Canada" => "CA",
									// "United Kingdom" => "GB",
									// "Australia" => "AU",
									// "Germany" => "DE",
									// "France" => "FR",
									// "India" => "IN",
									// "Japan" => "JP"
								);
								?>

								<?php foreach ($regions as $regionName => $regionCode) : ?>
									<option value="<?= $regionCode ?>" data-region="<?= $regionName ?>"><?= $regionName . " - " . $regionCode ?></option>
								<?php endforeach; ?>
							</select>

							<div class="input-group-append ms-2">
								<div class="text-center d-none" id="spinner">
									<div class="spinner-border" role="status">
										<span class="sr-only">Loading...</span>
									</div>
								</div>
								<button type="submit" class="btn btn-primary">Load</button>
							</div>
						</div>
						<small class="instext">If you can't find your desired area code, please refresh the page for new numbers. We're actively developing methods to help you select numbers from your preferred locations.</small>
					</div>
				</div>
				<div class="card-body table-responsive">
					<div class="alert alert-danger d-none" role="alert" id="error1"></div>
					<div class="text-center d-none" id="spinner1">
						<div class="spinner-border" role="status">
							<span class="sr-only">Loading...</span>
						</div>
					</div>
					<table id="dtable" class="table table-bordered" width="100%">
						<thead>
							<tr>
								<th>Region</th>
								<th>Contact Number</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody id="tablebody">

							<?php foreach ($data as $row) { ?>
								<tr>
									<td>US</td>
									<td><?= $row['phone'] ?></td>
									<td><button class="btn btn-primary buybtn" type="button" data-number="<?= $row['phone'] ?>">BUY</button></td>
								</tr>
							<?php } ?>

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
	// $(document).ready(function() {
	// 	$('#dtable').DataTable({
	// 		dom: 'Bfrtip',
	// 		language: {
	// 			search: '',
	// 			searchPlaceholder: "Search..."
	// 		},
	// 		paging: false,
	// 		responsive: true,
	// 		buttons: [
	// 			'copy',
	// 			'excel',
	// 			'csv'
	// 		],
	// 		order: [
	// 			[1, 'asc']
	// 		]
	// 	});
	// });
	$(function() {
		$("#regstr").on("submit", function(e) {
			e.preventDefault();
			let formdata = new FormData(this);
			$.ajax({
				url: "<?php echo base_url() . "customer-contact-number-suggest"; ?>",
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
						const data = JSON.parse(obj.suggestions)
						let html = ""
						data.map((row) => {
							html += "<tr>"
							html += "<td>" + obj.region + "</td>"
							html += "<td>" + row.phone + "</td>"
							html += "<td><button class='btn btn-primary buybtn' type='button' data-number='"+row.phone+"'>BUY</button></td>"
							html += "</td>"
						})
						$("#tablebody").html(html)
						$("#spinner").addClass("d-none");
						$(":submit").prop("disabled", false);
						$(":submit").removeClass("d-none");

						toastr.success("You can buy now!", "Loaded");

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

	$(document).on("click", ".buybtn", function(e) {
		let number = $(this).data("number");


		$.ajax({
			url: "<?php echo base_url() . "customer-contact-number-buy-submit"; ?>",
			type: "post",
			data: {
				number: number
			},
			beforeSend: function() {
				$(":button").prop("disabled", true);
				$(":button").addClass("d-none");
				$("#spinner1").removeClass("d-none");
				$("#error1").addClass("d-none");
			},
			success: function(res) {
				let obj = JSON.parse(res);
				if (obj.error) {
					$("#error1").html(obj.error);
					$("#error1").removeClass("d-none");
					$("#spinner1").addClass("d-none");
					$(":button").removeClass("d-none");
					toastr.error("Please check errors list!", "Error");
					$(window).scrollTop(0);
				} else if (obj.success) {
					console.log(obj)
					$("#spinner1").addClass("d-none");
					toastr.success("Success!", "Hurray");
					setTimeout(function() {
						window.location = '<?php echo base_url() . 'customer-leads-manage' ?>';
					}, 1000);
				} else {
					$("#spinner1").addClass("d-none");
					$(":button").prop("disabled", false);
					$(":button").removeClass("d-none");
					toastr.error("Something bad happened!", "Error");
					$(window).scrollTop(0);
				}
				$(":button").prop("disabled", false);
			},
			error: function(error) {
				toastr.error("Error while sending request to server!", "Error");
				$(window).scrollTop(0);
				$("#spinner1").addClass("d-none");
				$(":button").prop("disabled", false);
				$(":button").removeClass("d-none");
			}
		});
	});
</script>