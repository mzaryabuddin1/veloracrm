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
		border-color: #2453d6 !important;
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
        <div class="card mt-3">
            <div class="card-header d-flex">
                <h6 class="justify-content-start">Edit Task</h6>
                <?php if(!$data['is_completed']) : ?>
                    <button class="btn btn-sm btn-success justify-content-end" id="markcomplete">Mark As Complete</button>
                <?php endif ?>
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
                                        <input class="form-control" placeholder="Enter your task name" name="task_heading" value="<?= $data['task_heading'] ?>" type="text" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Task Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" placeholder="Enter your task name" name="task_description" type="text" required><?= $data['task_description'] ?></textarea>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Priority Color <span class="text-danger">*</span></label>
                                        <select name="color" id="color" class="form-control">
                                            <option value="#B81D13">Red</option>
                                            <option value="#EFB700">Yellow</option>
                                            <option value="#008450">Green</option>
                                        </select>
                                        <!-- <input class="form-control" placeholder="Enter your task name" name="color" value="<?= $data['color'] ?>" type="color" required> -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">From : <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Starting Date" name="from_date" value="<?= date('Y-m-d H:i:s' , strtotime($data['from_date'])) ?>" type="datetime-local" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">To : <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Ending Date" name="to_date" value="<?= date('Y-m-d H:i:s' , strtotime($data['to_date'])) ?>" type="datetime-local" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="0" <?= ($data['status'] == 0)? 'selected': ''?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="text-center d-none" id="spinner">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="col-12  d-flex justify-content-end cardbtnwrap1">
                                        <button type="submit" class="btn btn-success">UPDATE</button>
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
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script>
    $(function() {
        $("#regstr").on("submit", function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append('id' , <?= $this->uri->segment(2) ?>)
            $.ajax({
                url: "<?php echo base_url() . "customer-edit-admin-task-submit"; ?>",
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
                            window.location = '<?php echo base_url() . 'customer-tasks-manage-admins' ?>';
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

        $("#markcomplete").on('click', function() {
            $.ajax({
                url: "<?php echo base_url() . 'customer-task-admin-mark-completed'; ?>",
                type: "post",
                data: {
                    id: <?= $this->uri->segment(2) ?>
                },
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
                        $(":submit").prop("disabled", false);
                        $(":submit").removeClass("d-none");
                        toastr.success("Good Job!", "Task Completed!");
                        setTimeout(function() {
                            window.location = '<?php echo base_url() . 'customer-tasks-manage-admins' ?>';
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