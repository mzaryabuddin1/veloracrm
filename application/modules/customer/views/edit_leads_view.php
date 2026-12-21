<?php

$pagetab = 'Leads';

$pagename = 'Management';

?>

<?php require('common/header.php'); ?>

<?php require('common/navigation.php'); ?>

<?php require('common/sidenav.php'); ?>

<style>
		.cardbtnwrap2 {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
	}
	.cardbtnwrap2:hover, .cardbtnwrap2:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
	}
    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
    }
</style>

<!-- Main Content -->

<div class="hk-pg-wrapper">

    <div class="container-fluid">

        <!-- Form -->

        <div class="card mt-3">

            <div class="card-header d-flex justify-content-start">

                <h6>Edit Lead</h6>

            </div>

            <div class="card-body">

                <div class="alert alert-danger d-none" role="alert" id="error"></div>

                <div class="row">

                    <div class="col-md-12">

                        <form id="regstr">

                            <div class="form-row">

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">First Name <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your name" name="first_name" value="<?= $data->first_name ?>" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Last Name <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your name" name="last_name" value="<?= $data->last_name ?>" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Phone <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="+1XXXXXXX" name="phone_number" value="<?= $data->phone_number ?>" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Email <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your email id" value="<?= $data->email ?>" name="email" type="email" required>

                                    </div>
                                   
                                    <div class="form-group col-md-4">

                                        <label class="form-label">Lead Project <span class="text-danger">*</span></label>
                                        <select name="lead_project_id" id="lead_project_id" class="form-control">
                                        <option disabled selected>Select</option>
                                            <?php foreach ($projects as $project) : ?>
                                                <option <?= $data->lead_project_id == $project->id ? 'selected' : '' ?> value="<?= $project->id; ?>"><?= $project->name; ?></option>
                                            <?php endforeach; ?>
                                        </select>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Lead Status <span class="text-danger">*</span></label>
                                        <select name="lead_status" id="lead_status" class="form-control">
                                            <?php foreach ($lead_statuses as $key => $value) : ?>
                                                <option <?= $data->lead_status_id == $value['id'] ? 'selected' : '' ?> value="<?= $value['id'] ?>"><?= $value['name'] ?></option>
                                            <?php endforeach ?>
                                        </select>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="text-center d-none" id="spinner">

                                        <div class="spinner-border" role="status">

                                            <span class="sr-only">Loading...</span>

                                        </div>

                                    </div>

                                    <div class="col-12  d-flex justify-content-end  cardbtnwrap">

                                        <button type="submit" class="btn btn-success cardbtnwrap2">UPDATE</button>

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



            formdata.append('id', <?= $data->id ?>)



            $.ajax({

                url: "<?php echo base_url() . "customer-edit-leads-submit"; ?>",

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

                            window.location = '<?php echo base_url() . 'customer-leads-manage' ?>';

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