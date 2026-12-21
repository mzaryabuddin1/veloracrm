<?php

$pagetab = 'Property';

$pagename = 'Property Management';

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

        <div class="card mt-3">

            <div class="card-header d-flex justify-content-start">

                <h6>Add Property</h6>

            </div>

            <div class="card-body">

                <div class="alert alert-danger d-none" role="alert" id="error"></div>

                <div class="row">

                    <div class="col-md-12">

                        <form id="regstr">

                            <div class="form-row">

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Title <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property title" name="title" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Price <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property price" name="price" type="number" required></input>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Area <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property area" name="area" type="text" required>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Rooms <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property rooms" name="rooms" type="number" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Type <span class="text-danger">*</span></label>

                                        <select name="type" class="form-control" required>

                                            <option value="" selected disabled>Select</option>

                                            <?php foreach($property_type as $row) : ?>

                                                <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>

                                            <?php endforeach ?>

                                        </select>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">status <span class="text-danger">*</span></label>

                                        <select name="status_prop" class="form-control" required>

                                            <option value="" selected disabled>Select</option>

                                            <option value="Rent">Rent</option>

                                            <option value="Sale">Sale</option>

                                        </select>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Address <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property address" name="address" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">City <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property city" name="city" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">State <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property state" name="state" type="text" required>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">ZIP <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter your property zip" name="zip" type="text" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Image Order on Property Listing <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Select images" name="imgaes[]" multiple type="file" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Description <span class="text-danger">*</span></label>

                                        <textarea class="form-control" name="desc" cols="30" rows="2" placeholder="Enter property description" required></textarea>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Bedrooms <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter no of bedrooms" name="bedrooms" type="number" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Bathrooms <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter no of bathrooms" name="bathrooms" type="number" required>

                                    </div>

                                    <div class="form-group col-md-4">

                                        <label class="form-label">Garages <span class="text-danger">*</span></label>

                                        <input class="form-control" placeholder="Enter no of garages" name="garages" type="number" required>

                                    </div>

                                </div>

                                <hr />

                                <div class="row">

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Air conditioning" />

                                        <label class="form-label">Air conditioning</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Microwave" />

                                        <label class="form-label">Microwave</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Iron" />

                                        <label class="form-label">Iron</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Bedding" />

                                        <label class="form-label">Bedding</label>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Smoking allowed" />

                                        <label class="form-label">Smoking allowed</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Hi-Fi" />

                                        <label class="form-label">Hi-Fi</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Heating" />

                                        <label class="form-label">Heating</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Terrace" />

                                        <label class="form-label">Terrace</label>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Beach" />

                                        <label class="form-label">Beach</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Internet" />

                                        <label class="form-label">Internet</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Balcony" />

                                        <label class="form-label">Balcony</label>

                                    </div>

                                    <div class="form-group col-md-3">

                                        <input class="checkbox checkbox-primary" type="checkbox" name="checkboxgroup" value="Parking" />

                                        <label class="form-label">Parking</label>

                                    </div>

                                </div>

                                <div class="row">

                                    <div class="text-center d-none" id="spinner">

                                        <div class="spinner-border" role="status">

                                            <span class="sr-only">Loading...</span>

                                        </div>

                                    </div>

                                    <div class="col-12  d-flex justify-content-end cardbtnwrap1">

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

<!-- /Main Content -->

<?php require('common/footer.php'); ?>





<script>

    $(function() {

        $("#regstr").on("submit", function(e) {

            e.preventDefault();

            var selectedCheckboxes = $("input[name='checkboxgroup']:checked").map(function() {

                return $(this).val();

            }).get();

            var formdata = new FormData(this);

            formdata.append('facilities', JSON.stringify(selectedCheckboxes))



            $.ajax({

                url: "<?php echo base_url() . "customer-add-property-submit"; ?>",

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

                            window.location = '<?php echo base_url() . 'customer-property-manage' ?>';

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