<?php

$pagetab = 'Users';

$pagename = 'Admins';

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
    .password-check span {
        color: #2453d6;
    }
</style>

<!-- Main Content -->

<div class="hk-pg-wrapper">

    <div class="container-fluid">

        <!-- Form -->

        <div class="card mt-3">

            <div class="card-header d-flex justify-content-start">

                <h6>New Admin</h6>

            </div>

            <div class="card-body">

                <div class="alert alert-danger d-none" role="alert" id="error"></div>

                <div class="row">

                    <div class="col-md-12">

                        <div class="alert alert-danger d-none" role="alert" id="error"></div>

                        <form id="regstr">

                            <div class="form-row">

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your name" name="fullname" value="" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Email <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your email id" value="" name="email" type="email" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Password <span class="text-danger">*</span></label>

                                        <div class="input-group password-check">

                                            <span class="input-affix-wrapper affix-wth-text">

                                                <input class="form-control" placeholder="6+ characters" name="password" value="" type="password">

                                                <a href="#" class="input-suffix text-primary text-uppercase fs-8 fw-medium">

                                                    <span>Show</span>

                                                    <span class="d-none">Hide</span>

                                                </a>

                                            </span>

                                        </div>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Phone <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your phone number" name="phone_number" value="" type="text" required>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="text-center d-none" id="spinner">

                                        <div class="spinner-border" role="status">

                                            <span class="sr-only">Loading...</span>

                                        </div>

                                    </div>

                                    <div class="col-12  d-flex justify-content-end">

                                        <button type="submit" class="btn btn-success cardbtnwrap2">ADD</button>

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



            $.ajax({

                url: "<?php echo base_url() . "customer-add-admin-submit"; ?>",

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

                            window.location = '<?php echo base_url() . 'customer-admins' ?>';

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