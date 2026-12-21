<?php
$pagetab = 'Users';
$pagename = 'Admins';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
    .addbtn {
    display: inline-block;
    background: #0e8fa6;
    border-color: #0e8fa6;
    width: 100%;
    max-width: 120px;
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
                                        <label for="inputEmail4">Username <span class="text-danger">*</span></label>
                                        <input type="text" name="username" id="username" placeholder="Username" class="form-control" required="">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inputEmail4">E-mail <span class="text-danger">*</span></label>
                                        <input type="email" name="email" id="email" placeholder="example@gmail.com" class="form-control" required="">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inputEmail4">Password <span class="text-danger">*</span></label>
                                        <input type="password" name="password" id="password" placeholder="xxxxxxxxx" class="form-control" required="">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="text-center d-none" id="spinner">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="col-12  d-flex justify-content-end">
                                        <button type="submit" class="btn btn-success addbtn">ADD</button>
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
                url: "<?php echo base_url() . "add-admin-submit"; ?>",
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
                            window.location = '<?php echo base_url() . 'admin-users' ?>';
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