<?php

$pagetab = 'Users';

$pagename = 'Agents';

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
	.form-control:hover, .form-control:focus{
	    border-color: #2453d6 !important;
	    box-shadow: none;
	}
</style>

<!-- Main Content -->

<div class="hk-pg-wrapper">

    <div class="container-fluid">

        <!-- Form -->

        <div class="card mt-3">

            <div class="card-header d-flex justify-content-start">

                <h6>Edit Agent</h6>

            </div>

            <div class="card-body">

                <div class="alert alert-danger d-none" role="alert" id="error"></div>

                <div class="row">

                    <div class="col-md-12">

                        <div class="alert alert-danger d-none" role="alert" id="error"></div>

                        <form id="regstr">

                            <div class="form-row">

                                <div class="row">

                                    <div class="form-group col-md-4 d-none">

                                        <label for="inputEmail4">ID <span class="text-danger">*</span></label>

                                        <input type="number" name="id" id="id" placeholder="id" value="<?= $data['id'] ?>" class="form-control" required="">

                                    </div>

                                    <div class="form-group col-md-3">

                                        <label for="inputEmail4">Fullname <span class="text-danger">*</span></label>

                                        <input type="text" name="fullname" id="fullname" placeholder="Username" value="<?= $data['fullname'] ?>" class="form-control" required="">

                                    </div>

                                    <div class="form-group col-md-3">

                                        <label for="inputEmail4">E-mail <span class="text-danger">*</span></label>

                                        <input disabled type="email" name="email" id="email" placeholder="example@gmail.com" value="<?= $data['email'] ?>" class="form-control" required="">

                                    </div>

                                    <div class="form-group col-md-3">

                                        <label for="inputEmail4">Password </label>

                                        <input type="password" name="password" id="password" placeholder="xxxxxxxxx" class="form-control" >

                                    </div>

                                    <div class="form-group col-md-3">

                                        <label for="inputEmail4">Phone <span class="text-danger">*</span></label>

                                        <input type="text" name="phone_number" id="phone_number" placeholder="Enter your phone number" value="<?= $data['phone_number'] ?>" class="form-control" required >

                                    </div>

                                    <div class="form-group col-md-3">

                                        <label for="inputEmail4">Status <span class="text-danger">*</span></label>

                                        <select name="status" id="status" class="form-control">

                                            <option value="1">Active</option>

                                            <option <?= ($data['status'] == 0)?"selected":"" ?> value="0">Inactive</option>

                                        </select>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-12  d-flex justify-content-end">

                                        <div class="text-center d-none" id="spinner">

                                            <div class="spinner-border" role="status">

                                                <span class="sr-only">Loading...</span>

                                            </div>

                                        </div>

                                        <button type="submit" class="btn btn-success  cardbtnwrap2">UPDATE</button>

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

                url: "<?php echo base_url() . "customer-edit-agent-submit"; ?>",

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

                            window.location = '<?php echo base_url() . 'customer-agents' ?>';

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