<?php
$pagetab = 'Package';
$pagename = 'Admins';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<!-- Main Content -->
<div class="hk-pg-wrapper">
    <div class="container-xxl">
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
                                <input class="form-control" placeholder="Enter your package name" name="package_name" value="<?= $data['package_name'] ?>"   type="text" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">Package Price <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter Package Price" name="package_price" value="<?= $data['package_price'] ?>"   type="text" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">No of SMS <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of SMS" name="no_of_sms"  value="<?= $data['no_of_sms'] ?>"  type="number" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">No of Calls <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of Calls" name="no_of_calls"   value="<?= $data['no_of_calls'] ?>"  type="number" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-label">No of Emails <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of Emails" name="no_of_email"  value="<?= $data['no_of_email'] ?>"  type="number" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-label">No of Agents <span class="text-danger">*</span></label>
                                <input class="form-control" placeholder="Enter No of Agents" name="no_of_agents"  value="<?= $data['no_of_agents'] ?>"  type="number" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0" <?= $data['status'] == "0"? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea class="form-control"  name="short_desc" id="short_desc" cols="30" rows="4"><?= $data['short_desc'] ?></textarea>
                            </div>

                            <div class="form-group col-md-12">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea  class="form-control"  name="long_desc" id="long_desc" cols="30" rows="10"><?= $data['long_desc'] ?></textarea>
                            </div>
                           
                            
                        </div>
                        <div class="row">
                            <div class="col-12  d-flex justify-content-end">
                                <div class="text-center d-none" id="spinner">
                                    <div class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>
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
            formdata.append('id', <?= $this->uri->segment(2) ?>)
            $.ajax({
                url: "<?php echo base_url() . "edit-package-submit"; ?>",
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

	
