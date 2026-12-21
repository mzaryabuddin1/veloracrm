<?php
$pagetab = 'Users';
$pagename = 'Customer Settings';

// print_r($package);
// exit;

?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
    .cardbtnwrap2 {
        background:  #2453d6 !important;
        border: 1px solid  #2453d6 !important;
        color: #fff !important;
        margin-top: 30px;
    }
    .cancelsubmodalbtn{
        margin-top: 0px!important;
    }

    .cardbtnwrap2:hover,
    .cardbtnwrap2:active {
        background: transparent !important;
        border-color:  #2453d6 !important;
        color:  #2453d6 !important;
    }
    .form-control:hover, .form-control:focus {
    border-color: #2453d6 !important;
    box-shadow: none;
}
.input-affix-wrapper .input-suffix {
    color: #2453d6 !important;
}
.buybtnwrap button {
    width: 100%;
    max-width: 150px;
}
/*tab css*/
.settingTabs .nav-link.active {
    color: #fff;
    border-bottom: 3px solid #19bb72!important;
}
.settingTabs .nav-link{
color: #fff;
   border: 0px;
   padding: 0.7rem 1.2rem;
}
.settingTabs {
    background: #2453d6;
    gap: 40px;
}
.canceltop {
    text-align: end;
    padding: 0px 20px;
}
.canceltop a {
    color: #000!important;
    font-size: 17px;
    font-weight: 500;
    border-bottom: 1px solid #000;
}
.canceltop a:hover{
    color: #2453d6!important;
    border-color: #2453d6!important;
}
.Headingwrap h2 {
    color: #ccc;
    text-align: center;
    font-size: 42px;
    margin: 20px 0px 45px;
}
.headbtns {
    display: flex;
    justify-content: center;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
}
.headbtns a {
    text-align: center;
    background: #2453d6;
    padding: 13px;
    border-radius: 30px;
    color: #fff;
    width: 100%;
    max-width: 270px;
    display: inline-block;
    transition: all .3s ease-in-out;
}
.headbtns .downbtn {
    background: #0f1e3d;
}
.headbtns .downbtn:hover {
background: #0f1e3dbf;
}
.headbtns .upgradebtn:hover {
background: #2453d6bf;
}
.pricehead {
    color: #fff;
    background: #0f1e3d;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    transition: all .3s ease-in-out;
}
.teams .pricehead {
    background: #2453d6;
}
.enterprise .pricehead {
    background: #19bb72;
}
.pricingbox:hover .pricehead {
    background: #2453d6;
    box-shadow: 0px 0px 10px 1px #00000075;
    transform: scale(1.03);
}
.pricingbox:hover .pricingBody{
    background: #2453d6;
    color: #fff;
    box-shadow: 0px 0px 15px 2px #00000087;
    transform: scale(1.03);
}
.pricingbox {
    width: 100%;
    max-width: 350px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    transition: all .3s ease-in-out;
    cursor:pointer;
}
.pricingBody {
    background: #f7f7f7;
    padding: 20px 25px;
    border-radius: 20px;
    color: #0f1e3d;
    transition: all .3s ease-in-out;
}
.pricingBody p {
    font-weight: 600;
    font-size: 16px;
}
.pricingBody ul {
    padding-left: 30px;
    margin-top: 20px;
}
.pricingBody ul li {
    margin-bottom: 15px;
    position: relative;
    font-size: 15px;
}
.pricingBody ul li:before {
    content: "\f00c";
    position: absolute;
    font-weight: 900;
    font-size: 18px;
    left: -30px;
    top: 0;
    font-family: "Font Awesome 5 Free";
}
.pricingBox-Wrap {
    display: flex;
    justify-content: center;
    align-items: baseline;
    gap: 40px;
    padding: 50px 0px;
}
</style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
    
    <ul class="nav nav-tabs settingTabs" id="myTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Account Details</button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Plan</button>
  </li>
</ul>
<div class="tab-content" id="myTabContent">
  <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
          <div class="container-fluid">
        <!-- Form -->
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-start">
                <h6>Settings</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-danger d-none" role="alert" id="error"></div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-danger d-none" role="alert" id="error"></div>
                        <form id="regstr">
                            <div class="form-row">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <div class="form-group col-md-10">
                                        <label class="form-label">Fullname <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your name" name="fullname" value="<?= $data[0]['fullname'] ?>" type="text" required>
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your phone number" value="<?= $data[0]['phone_number'] ?>" name="phone_number" type="tel" required>
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Password</label>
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
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Replace Profile Picture</label>
                                        <input class="form-control" name="logo" type="file">
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Replace Software Picture</label>
                                        <input class="form-control" name="logo_software" type="file">
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Plan</label>
                                        <input disabled class="form-control text-dark" value="<?= html_escape(plan_label($_SESSION['customer_plan']) . (!empty($data[0]['package_name']) && $_SESSION['customer_plan'] === 'paid' ? ' - ' . $data[0]['package_name'] : '')) ?>" type="text">
                                    </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-group col-md-10">
                                        <label class="form-label">Bought Number</label>
                                        <input disabled class="form-control text-dark" value="<?= $_SESSION['customer_phone'] ? $_SESSION['customer_phone'] : 'Not bought yet' ?>" type="text">
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Remaining Emails</label>
                                        <input disabled class="form-control text-dark" value="<?= $balance['email_balance'] ?>" type="text">
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Remaining Calls</label>
                                        <input disabled class="form-control text-dark" value="<?= $balance['call_balance'] ?>" type="text">
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Remaining SMS</label>
                                        <input disabled class="form-control text-dark" value="<?= $balance['sms_balance'] ?>" type="text">
                                    </div>
                                    <div class="form-group col-md-10">
                                        <label class="form-label">Remaining Agents</label>
                                        <input disabled class="form-control text-dark" value="<?= $balance['no_of_agents'] ?>" type="text">
                                    </div>
                                    <div class="form-group col-md-12 d-flex align-items-end">
                                        <div class="text-center d-none" id="spinner">
                                            <div class="spinner-border" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-success cardbtnwrap2 ">UPDATE</button>
                                    </div>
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

  </div>
  <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
      <div class="container-fluid">
          <div class="card mt-3">
              <div class="card-body">
                  <h5 class="mb-1"><?= html_escape(plan_label($_SESSION['customer_plan'])) ?><?= $_SESSION['customer_plan'] === 'paid' && !empty($data[0]['package_name']) ? ': ' . html_escape($data[0]['package_name']) : '' ?></h5>
                  <?php if ($_SESSION['customer_plan'] === 'trial') : ?>
                      <p class="text-muted"><?= (int) $_SESSION['customer_plan_days_left'] ?> day(s) left in your free trial. Calls, SMS and phone numbers come with a paid plan.</p>
                  <?php elseif ($balance['plan_expires_at']) : ?>
                      <p class="text-muted">Valid until <?= date('j M Y', strtotime($balance['plan_expires_at'])) ?>.</p>
                  <?php else : ?>
                      <p class="text-muted">Your plan is active.</p>
                  <?php endif; ?>
                  <p>Plans are set up by our team and paid directly with us. To upgrade, renew or add balance, contact us and we'll update your account.</p>
                  <a class="btn btn-primary" href="<?= base_url() ?>customer-plan">View plan details</a>
                  <a class="btn btn-outline-primary ms-2" href="mailto:<?= SUPPORT_EMAIL ?>?subject=<?= rawurlencode('Plan for my ' . APP_NAME . ' account') ?>">Contact <?= SUPPORT_EMAIL ?></a>
              </div>
          </div>
      </div>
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
                url: "<?php echo base_url() . "customer-update-settings"; ?>",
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
                            window.location = '<?php echo base_url() . 'customer-settings' ?>';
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
