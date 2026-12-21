<?php
$pagetab = 'Buy';
$pagename = 'Email Connection';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/englishextra/iframe-lightbox@latest/iframe-lightbox.min.css">
<style>
.videobox2{
    display: none;
}
		.cardbtnwrap .btn-success {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
	}
	.cardbtnwrap .btn-success:hover, .cardbtnwrap .btn-successy:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
	}
    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
    }
.input-affix-wrapper .input-suffix {
    color: #2453d6 !important;
}
.mailerwrap {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: flex-start;
    width: 100%;
}
/*== start of code for tooltips ==*/
		.tool {
			cursor: help;
			position: relative;
			margin: 0 0 0 auto;
			color: #ff0000;
		}

		.tool::after {
			left: 50%;
			opacity: 0;
			position: absolute;
			z-index: -100;
		}

		.tool:hover::before,
		.tool:focus::before,
		.tool:hover::after,
		.tool:focus::after {
			opacity: 1;
			transform: scale(1) translateY(0);
			z-index: 9999;
		}

		/*== pointer tip ==*/
		.tool:focus::before {
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26) .2s;
		}

		/*== speech bubble ==*/
		.tool::after {
			background: #fff;
			border-radius: 0.25em;
			bottom: 120%;
			left: 480%;
			color: #757675;
			content: attr(data-tip);
			margin-left: -8.75em;
			padding: 1em;
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26) .2s;
			transform: scale(.6) translateY(50%);
			width: 18.5em;
			font-size: 11px;
			box-shadow: 0px 0px 10px 0px #767575d6;
		}

		.tool:hover::after,
		.tool:focus::after {
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26);
		}

		/* emailedit css end  */
.starthead {
    background: url(/assets/img/velora/header-banner.svg);
    background-size: cover;
    background-position: center;
    text-align: center;
    padding: 140px 0px;
    border-radius: 10px;
    position: relative;
}
.starthead a {
    font-size: 45px;
    color: #fff;
    display: inline-block;
    transition: all .3s ease-in-out;
    position: relative;
}
.videobox h3 {
    font-size: 30px;
    font-weight: 500;
    margin-bottom: 25px;
}
.videobox {
    margin-top: 40px;
}
		@keyframes waves {
          0% {
            -webkit-transform: scale(0.2, 0.2);
            transform: scale(0.2, 0.2);
            opacity: 0;
          }
          50% {
            opacity: 0.9;
          }
          100% {
            -webkit-transform: scale(0.9, 0.9);
            transform: scale(0.9, 0.9);
            opacity: 0;
      }
    }
.waves {
    position: absolute;
    width: 150px;
    height: 150px;
    background: rgba(0, 0, 0, 0.3);
    opacity: 0;
    border-radius: 100%;
    right: 0;
    left: 0;
    bottom: 100px;
    animation: waves 3s ease-in-out infinite;
    margin: 0 auto;
}
        
.wave-1 {
  -webkit-animation-delay: 0s;
  animation-delay: 0s;
}

.wave-2 {
  -webkit-animation-delay: 1s;
  animation-delay: 1s;
}

.wave-3 {
  -webkit-animation-delay: 2s;
  animation-delay: 2s;
}
.btn-close {
    font: unset;
}
/*faqs css*/
.dealwrap .accordion-button i {
    color: #757675;
}
.dealwrap .accordion-button:not(.collapsed) i {
    color: #2453d6;
}
.dealwrap .accordion-button {
    gap: 20px;
    transition: all .3s ease-in-out;
    position: relative;
    padding: 1.5rem 1.25rem;
}
.dealwrap .accordion-button:focus {
    border-color: transparent;
    box-shadow: none;
}
.dealwrap .accordion-button:not(.collapsed) {
    color: #2453d6 !important;
    background-color: transparent;
    box-shadow: none;
    border: 0px !important;
}
.dealwrap .accordion-item:first-of-type, .dealwrap .accordion-item:not(:first-of-type) {
    border: 0;
}
.dealwrap .accordion-body a {
    color: #2453d6 !important;
}
.dealwrap .accordion-body {
    border-bottom: 2px solid #2453d6;
}
.videobox2 {
    margin-top: 40px;
}
.secline {
    width: 100%;
    background: #000;
    height: 2px;
    margin-top: 40px;
}
@media only screen and (max-width: 767px) {
.videobox h3 {
    margin-top: 20px;
        font-size: 22px;
}
.dealwrap .accordion-button {
    font-size: 14px;
    padding: 12px 0px;
}
.dealwrap .accordion-body {
    padding: 10px 0px;
    font-size: 14px;
}
}

</style>
<!-- Main Content -->

<?php
    if(sizeof($mailer) > 0){
        $isadded = true;
    }else{
        $isadded = false;
    }
?>

<div class="hk-pg-wrapper">
    <div class="container-fluid">
        <!-- Form -->
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-start">
                <h6>Connect Email</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-danger d-none" role="alert" id="error"></div>
                <div class="row">
                    <div class="col-md-12">
                        <form id="regstr">
                            <div class="form-row">
                                <div class="row">
                                    <div class="form-group col-md-4 mailerwrap">
                                        
                                        <label class="form-label">
                                            <span class="tool" data-tip="Setup Recommendations:
                                        - For business or brand domain emails (e.g., john@yourcompanyname.com), please use PHPMailer." tabindex="1"><i class="bi bi-question-circle"></i></span> PHPMailer <span class="text-danger">*</span>
                                        <input value="phpmailer" class="radiobtn" id="phpmailer" <?= ($mailer['mail_type'] == 'phpmailer')? 'checked' : '' ?> name="type" type="radio">
                                        </label>
                                        
                                      
                                        <label class="form-label"><span class="tool" data-tip="- For popular free email providers like Gmail, Hotmail, Yahoo, and Live, we suggest configuring with SendGrid." tabindex="1"><i class="bi bi-question-circle"></i></span> SendGrid <span class="text-danger">*</span>
                                        <input value="sendgrid" class="radiobtn" id="sendgrid" <?= ($mailer['mail_type'] == 'sendgrid')? 'checked' : '' ?> name="type" type="radio">
                                        </label>
                                        
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your email" value="<?= $mailer['maileremail'] ? $mailer['maileremail'] : '' ?>" name="email" type="text">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <div class="input-group password-check">
                                            <span class="input-affix-wrapper affix-wth-text">
                                                <input class="form-control" placeholder="Enter your email password" name="password" value="<?= $mailer['password'] ? $mailer['password'] : '' ?>" type="password">
                                                <a href="#" class="input-suffix text-primary text-uppercase fs-8 fw-medium">
                                                    <span>Show</span>
                                                    <span class="d-none">Hide</span>
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- <div class="form-group col-md-4">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your email password" value="<?= $mailer['password'] ? $mailer['password'] : '' ?>" name="password" type="password">
                                        <a href="#" class="input-suffix text-primary text-uppercase fs-8 fw-medium">
                                            <span>Show</span>
                                            <span class="d-none">Hide</span>
                                        </a>
                                    </div> -->
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Port <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter port" value="<?= $mailer['port'] ? $mailer['port'] : '' ?>" name="port" type="number">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Host <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter host" value="<?= $mailer['host'] ? $mailer['host'] : '' ?>" name="host" type="text">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Security <span class="text-danger">*</span></label>
                                        <select class="form-control" name="security">
                                            
                                            <?php if($mailer['security'] != null) : ?>
                                                <option value="" selected disabled>Select</option>
                                            <?php endif; ?>
                                            <option value="tls" <?= $mailer['security'] == 'tls' ? 'selected' : '' ?>>TLS</option>
                                            <option value="ssl" <?= $mailer['security'] == 'ssl' ? 'selected' : '' ?>>SSL</option>
                                        </select>
                                    </div>
                                </div>
                                <hr class="hr" />
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Sendgrid Email <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter sendgrid email" value="<?= $mailer['email_send'] ? $mailer['email_send'] : '' ?>" name="email_send" type="text">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Sendgrid ApiKey <span class="text-danger">*</span></label>
                                        <div class="input-group password-check">
                                            <span class="input-affix-wrapper affix-wth-text">
                                                <input class="form-control" placeholder="Enter sendgrid Key" name="apikeysendgrid" value="<?= $mailer['apikeysendgrid'] ? $mailer['apikeysendgrid'] : '' ?>" type="password">
                                                <a href="#" class="input-suffix text-primary text-uppercase fs-8 fw-medium">
                                                    <span>Show</span>
                                                    <span class="d-none">Hide</span>
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- <div class="form-group col-md-4">
                                        <label class="form-label">Sendgrid ApiKey <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter sendgrid Key" value="<?= $mailer['apikeysendgrid'] ? $mailer['apikeysendgrid'] : '' ?>" name="apikeysendgrid" type="password">
                                        <a href="#" class="input-suffix text-primary text-uppercase fs-8 fw-medium">
                                            <span>Show</span>
                                            <span class="d-none">Hide</span>
                                        </a>
                                    </div> -->
                                </div>
                                <div class="row">
                                    <div class="text-center d-none" id="spinner">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="col-12  d-flex justify-content-end cardbtnwrap">
                                        <button type="submit" class="btn btn-success">Connect</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Form -->
        <div class="secline"></div>
        <section class="videobox videobox1 card-body">
            <div class="row">
                <div class="col-12 col-md-6">
                    <h3>How to Connect email with Send Grid</h3>
                    <div class="starthead">
                        <div class="box_btn">
                          <div class="waves-block">
                            <div class="waves wave-1"></div>
                            <div class="waves wave-2"></div>
                            <div class="waves wave-3"></div>
                          </div>
                          <a class="iframe-lightbox-link" href="https://www.youtube.com/embed/TnyQUfZeLx8?si=QGrTLvKB53nootUB"
                                  data-padding-bottom="56.25%"><i class="bi bi-play-circle"></i></a>
                        </div>
                     </div>
                </div>
                <div class="col-12 col-md-6">
                            <h3>FAQs</h3>
                        <div class="dealwrap">
                            <div class="accordion" id="accordionPanelsStayOpenExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><i class="bi bi-check-circle-fill"></i> Need assistance? Contact
                                    </button>
                                  </h2>
                                  <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                     support@veloracrm.com, and we'll ensure everything's set up correctly for you.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"><i class="bi bi-check-circle-fill"></i> What is the onboarding process like for new users?  
                                    </button>
                                  </h2>
                                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                     Our onboarding process ensures that new users can swiftly start managing their leads and enhancing their productivity. Admins have the flexibility to add more admins or agents to the system, allowing for seamless integration of team members.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree"><i class="bi bi-check-circle-fill"></i> Are there any prerequisites or system requirements users should be aware of?
                                      </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                       To maximize the efficiency of our CRM, we recommend a stable internet connection and access via desktop or PC.
                                      </div>
                                    </div>
                                  </div>
                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingfour">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour"><i class="bi bi-check-circle-fill"></i> How can users create an account or log in to the CRM?
                                      </button>
                                    </h2>
                                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                       Creating an account or logging in is simple. Visit our website at  <a href="https://veloracrm.com/customer-dashboard">https://veloracrm.com/customer-dashboard</a>, fill in your details, and choose your pricing plan. This is the first step in taking control of your real estate management with increased productivity.
                                      </div>
                                    </div>
                                  </div>
                              </div>
                        </div>
                </div>
            </div>
        </section>
        <section class="videobox videobox2 card-body ">
            <div class="row">
                <div class="col-12 col-md-6">
                    <h3>How to Connect email with PHP Mailer</h3>
                    <div class="starthead">
                        <div class="box_btn">
                          <div class="waves-block">
                            <div class="waves wave-1"></div>
                            <div class="waves wave-2"></div>
                            <div class="waves wave-3"></div>
                          </div>
                          <a class="iframe-lightbox-link" href=""
                                  data-padding-bottom="56.25%"><i class="bi bi-play-circle"></i></a>
                        </div>
                     </div>
                </div>
                <div class="col-12 col-md-6">
                            <h3>FAQs</h3>
                        <div class="dealwrap">
                            <div class="accordion" id="accordionPanelsStayOpenExample">
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headinga1">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsea1" aria-expanded="false" aria-controls="collapseOne"><i class="bi bi-check-circle-fill"></i> Need assistance? Contact
                                    </button>
                                  </h2>
                                  <div id="collapsea1" class="accordion-collapse collapse" aria-labelledby="headinga1" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                     support@veloracrm.com, and we'll ensure everything's set up correctly for you.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                  <h2 class="accordion-header" id="headinga2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsea2" aria-expanded="false" aria-controls="collapseTwo"><i class="bi bi-check-circle-fill"></i> What is the onboarding process like for new users?  
                                    </button>
                                  </h2>
                                  <div id="collapsea2" class="accordion-collapse collapse" aria-labelledby="headinga2" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                     Our onboarding process ensures that new users can swiftly start managing their leads and enhancing their productivity. Admins have the flexibility to add more admins or agents to the system, allowing for seamless integration of team members.
                                    </div>
                                  </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headinga3">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsea3" aria-expanded="false" aria-controls="collapsea3"><i class="bi bi-check-circle-fill"></i> Are there any prerequisites or system requirements users should be aware of?
                                      </button>
                                    </h2>
                                    <div id="collapsea3" class="accordion-collapse collapse" aria-labelledby="headinga3" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                       To maximize the efficiency of our CRM, we recommend a stable internet connection and access via desktop or PC.
                                      </div>
                                    </div>
                                  </div>
                                  <div class="accordion-item">
                                    <h2 class="accordion-header" id="headinga4">
                                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsea4" aria-expanded="false" aria-controls="collapsefour"><i class="bi bi-check-circle-fill"></i> How can users create an account or log in to the CRM?
                                      </button>
                                    </h2>
                                    <div id="collapsea4" class="accordion-collapse collapse" aria-labelledby="headinga4" data-bs-parent="#accordionExample">
                                      <div class="accordion-body">
                                       Creating an account or logging in is simple. Visit our website at  <a href="https://veloracrm.com/customer-dashboard">https://veloracrm.com/customer-dashboard</a>, fill in your details, and choose your pricing plan. This is the first step in taking control of your real estate management with increased productivity.
                                      </div>
                                    </div>
                                  </div>
                              </div>
                        </div>
                </div>
            </div>
        </section>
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
                url: "<?php echo base_url() . "customer-connect-email-submit"; ?>",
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
  <script>
    jQuery(".radiobtn")
        .change(function() {
          jQuery(".videobox2").toggle(jQuery(this).val() == "phpmailer");
          jQuery(".videobox1").toggle(jQuery(this).val() == "sendgrid"); 
    });
  </script>

<script src="https://cdn.jsdelivr.net/gh/englishextra/iframe-lightbox@latest/iframe-lightbox.min.js"></script>
<script>
    [].forEach.call(document.getElementsByClassName("iframe-lightbox-link"), function(el) {
	el.lightbox = new IframeLightbox(el);
});
</script>