<?php
$pagetab = 'Packages';
$pagename = 'Packages';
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
    .addbtn {
    display: inline-block;
    background: #2453d6;
    border-color: #2453d6;
    width: 100%;
    max-width: 120px;
}
    .addbtn:hover, .addbtn:active {
    background: #2453d6 !important;
    border-color: #2453d6 !important;
}
</style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
    <div class="container-fluid">
        <!-- Form -->
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-start">
                <h6>New Package</h6>
            </div>
            <div class="card-body">
                <div class="col-md-12">
                    <div class="alert alert-danger d-none" role="alert" id="error"></div>
                    <form id="regstr">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="form-label">Package Name <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter your package name" name="package_name" value="" type="text" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">Package Price <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter Package Price" name="package_price" value="" type="text" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">No of SMS <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of SMS" name="no_of_sms" value="" type="number" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">No of Calls <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of Calls" name="no_of_calls" value="" type="number" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">No of Emails <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of Emails" name="no_of_email" value="" type="number" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-label">No of Agents <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of Agents" name="no_of_agents" value="" type="number" required>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea class="form-control"  name="short_desc" id="short_desc" cols="30" rows="4"></textarea>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea  class="form-control"  name="long_desc" id="long_desc" cols="30" rows="10"></textarea>
                            </div>
                           
                            
                        </div>
                        <div class="row">
                            <div class="col-12  d-flex justify-content-end">
                                <div class="text-center d-none" id="spinner">
                                    <div class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success addbtn">ADD</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card mt-3">
			<div class="card-body adminusertable">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Name</th>
							<th>Price</th>
							<th>No of Calls</th>
							<th>No of SMS</th>
							<th>No of Emails</th>
							<th>No of Agents</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach($data as $key => $value) : ?>
						<tr>
							<td><?= $i ?></td>
							<td><?= $value['package_name'] ?></td>
							<td><?= $value['package_price'] ?></td>
							<td><?= $value['no_of_calls'] ?></td>
							<td><?= $value['no_of_sms'] ?></td>
							<td><?= $value['no_of_email']?></td>
							<td><?= $value['no_of_agents']?></td>
							<td><?= ($value['status'])? "Active" : "Inactive"?></td>
                            <td><a href="<?= base_url() .'edit-package/'.$value['id']?>" class="btn btn-primary btn-sm">Edit</a></td>
						</tr>
						<?php $i++; ?>
						<?php endforeach;?>
					</tbody>
				</table>
			</div>
		</div>
    </div>
    <!-- /Form -->
</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>


<script>
    $(function() {
        $("#regstr").on("submit", function(e) {
            e.preventDefault();
            var formdata = new FormData(this);

            $.ajax({
                url: "<?php echo base_url() . "add-package-submit"; ?>",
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
                            window.location = '<?php echo base_url() . 'admin-packages' ?>';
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
    })
</script>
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
	
