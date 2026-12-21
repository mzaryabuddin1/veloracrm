<?php
$pagetab = 'Leads';
$pagename = 'Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
    	.cardbtnwrap1 > .btn {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
	}
	.cardbtnwrap1 > .btn:hover, .cardbtnwrap1 > .btn:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
	}
	    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
        box-shadow: none;
    }
    .input-group {
        gap: 20px;
    }
    .impinpwrap p {
       text-align: end;
    margin-top: 10px;
    font-size: 12px;
    font-weight: 700;
    color: red;
    font-style: italic;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.14.5/xlsx.full.min.js"></script>
<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<form id="regstr_tbl">
			<!-- Form -->
			<div class="card mt-3">
				<div class="card-header d-flex justify-content-start">
					<h6>Assign Leads</h6>
				</div>
				<div class="card-body">
					<div class="alert alert-danger d-none" role="alert" id="error"></div>
					<div class="row">
						<div class="col-md-12">
							<div class="alert alert-danger d-none" role="alert" id="error"></div>
							<div class="form-row">
								<div class="row">
									<div class="form-group col-md-12 impinpwrap">
										<label for="inputEmail4">File <span class="text-danger">*</span></label>
										<div class="input-group">
											<input type="file" class="form-control" id="thefile" required>
											<div class="input-group-append cardbtnwrap1">
												<a href="<?= base_url() . 'uploads/SampleLeads.xlsx'?>" class="btn btn-primary" download><i class="fa-solid fa-download"></i> Sample File</a>
											</div>
										</div>
										<p>Use the sample to insert data and upload</p>
									</div>
								</div>
								<div class="row d-none">
									<p id="countimpleads" style="color:#2453d6">84 Items...</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- /Form -->
			<!-- Table -->
			<div class="card mt-3">
				<div class="card-body">
					<table id="atable" class="table table-bordered" width="100%">
						<thead>
							<tr>
								<th>Firstname</th>
								<th>Lastname</th>
								<th>Phone</th>
								<th>E-mail</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody id="tablebody">
						</tbody>
					</table>
				</div>
			</div>
			<!-- /Table -->
		</form>
		<div class="card mt-3">
			<div class="card-header d-flex justify-content-start">
				<h6>Already Assigned</h6>
			</div>
			<div class="card-body">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>Firstname</th>
							<th>Lastname</th>
							<th>Phone</th>
							<th>E-mail</th>
							<th>Assigned to</th>
							<th>Assigned at</th>
						</tr>
					</thead>
					<tbody id="tablebody">


						<?php foreach($leads as $key => $value) : ?>
							<tr>
								<td><?= $value['first_name'] ?></td>
								<td><?= $value['last_name'] ?></td>
								<td><?= $value['phone_number'] ?></td>
								<td><?= $value['email'] ?></td>
								<td><?= $value['customer_name'] ?></td>
								<td><?= date('d-M-Y', strtotime($value['created_at'])) ?></td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
		</div>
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
	$("#thefile").on("change", function(e) {
		var file = e.target.files[0];
		// input canceled, return
		if (!file) return;
		var FR = new FileReader();
		FR.onload = function(e) {
			var data = new Uint8Array(e.target.result);
			var workbook = XLSX.read(data, {
				type: 'array'
			});
			var firstSheet = workbook.Sheets[workbook.SheetNames[0]];
			// header: 1 instructs xlsx to create an 'array of arrays'
			var result = XLSX.utils.sheet_to_json(firstSheet, {
				header: 1
			});
			// data preview
			var output = JSON.stringify(result, null, 2);
			parsedArray = JSON.parse(output);
			var html = ''
			for (let index = 1; index < parsedArray.length; index++) {
				html += '<tr>'
				html += '<td><input class="form-control" type="text"  value="' + parsedArray[index][0] + '" name="first_name[]" required></td>'
				html += '<td><input class="form-control" type="text"  value="' + parsedArray[index][1] + '" name="last_name[]" required></td>'
				html += '<td><input class="form-control" type="text"  value="' + parsedArray[index][2] + '" name="phone_number[]" required></td>'
				html += '<td><input class="form-control" type="email"  value="' + parsedArray[index][3] + '" name="email[]" required></td>'
				html += '<td><button class="btn btn-danger">Remove</button></td>'
				html += '</tr>'
			}
			$("#tablebody").append(html)
			$(".btn-danger").on('click', function(){
				$(this).closest('tr').remove()
				let count = parseFloat($("#countimpleads").text()) - 1
				$("#countimpleads").text(count + ' Items...')
			})
			var btn;
			btn = '<div class="row"><div class="text-center d-none" id="spinner"><div class="spinner-border" role="status"><span class="sr-only">Loading...</span></div></div><div class="col-12  d-flex justify-content-end"><button type="button" id="cancel_button" onclick="cancel_btn()" class="btn btn-danger">CANCEL</button><button type="submit" id="add_button" class="btn btn-success">ADD</button></div></div>'
			$("#regstr_tbl").append(btn)
			$("#countimpleads").text((parsedArray.length - 1) + ' Items...')
			$("#countimpleads").parent().removeClass('d-none')
			return false;
		};
		FR.readAsArrayBuffer(file);
	});
	$(function() {
		$("#regstr_tbl").on("submit", function(e) {
			e.preventDefault();
			var formdata = new FormData(this);
			formdata.append('customer_id', '<?= $this->uri->segment(2) ?>')
			$.ajax({
				url: "<?php echo base_url() . "admin-import-leads-submit"; ?>",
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
							window.location = '<?php echo base_url() . 'admin-customers' ?>';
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

	function cancel_btn() {
		$("#tablebody").html('')
		$("#cancel_button").remove()
		$("#add_button").remove()
		$("#countimpleads").text('0 Items...')
		$("#countimpleads").parent().addClass('d-none')
		$("#thefile").val('')
	}
</script>