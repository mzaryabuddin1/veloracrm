<?php

$pagetab = 'Template';

$pagename = 'Email Template Management';

?>

<?php require('common/header.php'); ?>

<?php require('common/navigation.php'); ?>

<?php require('common/sidenav.php'); ?>

<style>
    .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav > .nav-item.active > .nav-link .svg-icon{
        filter: brightness(10);
    }
	.cardbtnwrap1 > .btn {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
        max-width: 170px;
        width: 100%;
        margin-top: 20px;
	}
	.cardbtnwrap1 > .btn:hover, .cardbtnwrap1 > .btn:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
	}
</style>



<!-- Main Content -->

<div class="hk-pg-wrapper">

    <div class="container-fluid">

        <!-- Form -->

        <div class="card mt-3">

            <div class="card-header d-flex justify-content-start">

                <h6>Edit Email Template</h6>

            </div>

            <div class="card-body">

                <div class="alert alert-danger d-none" role="alert" id="error"></div>

                <div class="row">

                    <div class="col-md-12">

                        <form id="regstr">

                            <div class="form-row">

                                <div class="row">

                                    <div class="form-group col-md-4 d-none">

                                        <label class="form-label">ID <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter id" value="<?= $data->id?>" name="id" type="number" required readonly>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Template Name <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your template name" value="<?= $data->template_name?>" name="template_name" type="text" required>

                                    </div>

                                    <div class="form-group col-md-5">

                                        <label class="form-label">Subject <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter subject" name="subject" value="<?= $data->subject?>" type="text" required>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <label class="form-label">Status<span class="text-danger">*</span></label>

                                        <select class="form-control" name="status" id="">

                                            <option value="1">Active</option>

                                            <option value="0" <?= (($data->subject)?'':'selected') ?>>Inactive</option>

                                        </select>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="col-12">

                                        <label class="form-label">Content <span class="text-danger">*</span></label>
                                        <div id="div_editor1"></div>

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

<link rel="stylesheet" href="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte_theme_default.css" />
<script type="text/javascript" src="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte.js"></script>
<script type="text/javascript"
	src='<?= base_url() . "assets/richtext/" ?>richtexteditor/plugins/all_plugins.js'></script>
<script>
	var editor1 = new RichTextEditor("#div_editor1");
    editor1.setHTMLCode(`<?= htmlspecialchars_decode($data->template_html)?>`)
</script>





<script>

    $(function() {

        $("#regstr").on("submit", function(e) {

            e.preventDefault();
            var html = editor1.getHTMLCode();
            var formdata = new FormData(this);
            formdata.append('template_html', html);


            $.ajax({

                url: "<?php echo base_url() . "customer-edit-email-template-submit"; ?>",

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

                            window.location = '<?php echo base_url() . 'customer-email-template-manage' ?>';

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