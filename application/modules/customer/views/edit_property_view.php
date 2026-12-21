<?php
$pagetab = 'Property';
$pagename = 'Property Management';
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
                <h6>Update Property</h6>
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
                                        <input value="<?= $data['title'] ?>" class="form-control" placeholder="Enter your property title" name="title" type="text" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Price <span class="text-danger">*</span></label>
                                        <input value="<?= $data['price'] ?>" class="form-control" placeholder="Enter your property price" name="price" type="number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Area <span class="text-danger">*</span></label>
                                        <input value="<?= $data['area'] ?>" class="form-control" placeholder="Enter your property area" name="area" type="text" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Rooms <span class="text-danger">*</span></label>
                                        <input value="<?= $data['rooms'] ?>" class="form-control" placeholder="Enter your property rooms" name="rooms" type="number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Type <span class="text-danger">*</span></label>
                                        <select name="type" class="form-control" required>
                                            <option value="" disabled>Select</option>
                                            <?php foreach($property_type as $row) : ?>
                                                <option <?= ($data['type'] == $row['id'])? 'selected' : '' ?> value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">status <span class="text-danger">*</span></label>
                                        <select name="status_prop" class="form-control" required>
                                            <option value="" disabled>Select</option>
                                            <option value="Rent" <?= ($data['status_prop'] == 'Rent')? 'selected' : '' ?>>Rent</option>
                                            <option value="Sale" <?= ($data['status_prop'] == 'Sale')? 'selected' : '' ?>>Sale</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Address <span class="text-danger">*</span></label>
                                        <input value="<?= $data['address'] ?>" class="form-control" placeholder="Enter your property address" name="address" type="text" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">City <span class="text-danger">*</span></label>
                                        <input value="<?= $data['city'] ?>" class="form-control" placeholder="Enter your property city" name="city" type="text" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">State <span class="text-danger">*</span></label>
                                        <input value="<?= $data['state'] ?>" class="form-control" placeholder="Enter your property state" name="state" type="text" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">ZIP <span class="text-danger">*</span></label>
                                        <input value="<?= $data['zip'] ?>" class="form-control" placeholder="Enter your property zip" name="zip" type="text" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Replace Images<span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Select images" name="imgaes[]" multiple type="file">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Add Image <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Select images" name="addimgaes[]" multiple type="file">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Bedrooms <span class="text-danger">*</span></label>
                                        <input value="<?= $data['bedrooms'] ?>" class="form-control" placeholder="Enter no of bedrooms" name="bedrooms" type="number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Bathrooms <span class="text-danger">*</span></label>
                                        <input value="<?= $data['bathrooms'] ?>" class="form-control" placeholder="Enter no of bathrooms" name="bathrooms" type="number" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Garages <span class="text-danger">*</span></label>
                                        <input value="<?= $data['garages'] ?>" class="form-control" placeholder="Enter no of garages" name="garages" type="number" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="form-label">Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="desc" cols="30" rows="2" placeholder="Enter property description" required><?= $data['desc'] ?></textarea>
                                    </div>
                                </div>
                                <hr />
                                <?php
                                    $faciliti = json_decode((string) $data['facilities'], true) ?: array();
                                ?>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Air conditioning',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Air conditioning" />
                                        <label class="form-label">Air conditioning</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Microwave',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Microwave" />
                                        <label class="form-label">Microwave</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Iron',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Iron" />
                                        <label class="form-label">Iron</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Bedding',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Bedding" />
                                        <label class="form-label">Bedding</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Smoking allowed',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Smoking allowed" />
                                        <label class="form-label">Smoking allowed</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Hi-Fi',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Hi-Fi" />
                                        <label class="form-label">Hi-Fi</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Heating',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Heating" />
                                        <label class="form-label">Heating</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Terrace',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Terrace" />
                                        <label class="form-label">Terrace</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Beach',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Beach" />
                                        <label class="form-label">Beach</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Internet',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Internet" />
                                        <label class="form-label">Internet</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Balcony',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Balcony" />
                                        <label class="form-label">Balcony</label>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input class="checkbox checkbox-primary" type="checkbox" <?= (in_array('Parking',$faciliti))? 'checked' : '' ?> name="checkboxgroup" value="Parking" />
                                        <label class="form-label">Parking</label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="text-center d-none" id="spinner">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="col-12  d-flex justify-content-end">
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
            var selectedCheckboxes = $("input[name='checkboxgroup']:checked").map(function() {
                return $(this).val();
            }).get();
            var formdata = new FormData(this);
            formdata.append('facilities', JSON.stringify(selectedCheckboxes))
            formdata.append('id', <?= $data['id'] ?>)
            formdata.append('images', <?= json_encode($data['images']) ?>)

            $.ajax({
                url: "<?php echo base_url() . "customer-edit-property-submit"; ?>",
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