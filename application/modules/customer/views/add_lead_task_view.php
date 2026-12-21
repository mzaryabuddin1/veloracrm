<?php
$pagetab = 'Tasks';
$pagename = 'Tasks Management';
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
</style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
    <div class="container-fluid">
        <!-- Form -->
        <div class="card mt-3 ">
            <div class="card-header d-flex justify-content-start">
                <h6>Add Project</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-danger d-none" role="alert" id="error"></div>
                <div class="row">
                    <div class="col-md-12">
                        <form id="regstr">
                            <div class="form-row">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Task Name <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your project name" name="task_heading" type="text" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Task Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" placeholder="Enter your project name" name="task_description" type="text" required></textarea>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Priority Color <span class="text-danger">*</span></label>
                                        <select name="color" id="color" class="form-control">
                                            <option value="#B81D13">Red</option>
                                            <option value="#EFB700">Yellow</option>
                                            <option value="#008450">Green</option>
                                        </select>
                                        <!-- <input class="form-control" placeholder="Enter your project name" name="color" type="color" required> -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">From : <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your project name" name="from_date" value="<?= date('Y-m-d') ?>" type="datetime-local" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">To : <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your project name" name="to_date" value="<?= date('Y-m-d') ?>" type="datetime-local" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="text-center d-none" id="spinner">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="col-12  d-flex justify-content-end  cardbtnwrap1">
                                        <button type="submit" class="btn btn-success">ADD</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Form -->
    </div>
</div>

<!-- Table -->
<div class="card mt-3 cardbtnwrap">
			<div class="card-body table-responsive">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>From</th>
							<th>To</th>
							<th>Task</th>
							<th>Description</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach ($tasks as $key => $value) : ?>
							<tr>
								<td><?= $i ?></td>
								<td><?= date('Y-m-d H:i:s' , strtotime($value['from_date'])) ?></td>
								<td><?= date('Y-m-d H:i:s' , strtotime($value['to_date'])) ?></td>
								<td><?= ucfirst($value['task_heading']) ?></td>
								<td><?= ucfirst($value['task_description']) ?></td>
								<td><?= (($value['status'])?'Active':'Inactive') ?></td>
								<td>
									<button class="btn btn-md btn-danger" id="deltask" data-id="<?= $value['id'] ?>">Delete</button>
								</td>
							</tr>
							<?php $i++; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<!-- /Table -->
<!-- /Main Content -->
<?php require('common/footer.php'); ?>

</script>

<script>
    $(function() {
        var table = $('#dtable').DataTable({
			dom: 'Bfrtip',
			language: {
				search: '',
				searchPlaceholder: "Search..."
			},
			pageLength: 25,
			responsive: true,
			buttons: [],
		});

        $("#deltask").on('click', function(e){
            e.preventDefault();
            let id = $(this).data('id')
            var row = $(this).closest('tr');

            $.ajax({
                url: "<?php echo base_url() . "customer-delete-lead-task"; ?>",
                type: "post",
                data: {id},
                success: function(res){
                    let obj = JSON.parse(res);
                    if (obj.success) {
                        table.row(row).remove().draw();
                        toastr.success("Deleted!", "Successfully", "error");
                    }
                }
            })
        })

        $("#regstr").on("submit", function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
 			formdata.append('lead_id', '<?= $this->uri->segment(2) ?>')
            $.ajax({
                url: "<?php echo base_url() . "customer-add-lead-task-submit"; ?>",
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
                            window.location = '<?php echo base_url() . 'customer-add-lead-task-view/' . $this->uri->segment(2) ?>';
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