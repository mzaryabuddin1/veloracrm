<?php
$pagetab = 'Getting Started';
$pagename = 'customer getting started';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/englishextra/iframe-lightbox@latest/iframe-lightbox.min.css">
<style>
.starthead {
    background: url(/assets/img/velora/header-banner.svg);
    text-align: center;
    padding: 100px 0px;
    margin-top: -25px;
    border-radius: 0px 0px 20px 20px;
    position: relative;
}
.starthead a {
    font-size: 45px;
    display: inline-block;
    transition: all .3s ease-in-out;
    position: relative;
}
.smangertext a {
    color: #2453d6;
}
.starthead h1, .starthead h2, .starthead a {
    color: #fff;
}
.starthead:hover a {
    transform: scale(1.1);
}
.starthead h1 {
    margin-bottom: 30px;
}
.dealwrap .accordion-button i {
    color: #757675;
}
.dealwrap .accordion-button:not(.collapsed) i {
    color: #2453d6;
}
.dealheading {
    font-size: 30px;
    margin: 20px 0px;
}
.dealheading.dh2 {
    margin-top: 50px;
}
.startbody .accordion-button {
    gap: 20px;
    transition: all .3s ease-in-out;
    position: relative;
    padding: 1.5rem 1.25rem;
}
.startbody .accordion-button:focus {
    border-color: transparent;
    box-shadow: none;
}
.startbody .accordion-button:not(.collapsed) {
    color: #2453d6;
    background-color: transparent;
    box-shadow: none;
}
.startbody .accordion-body {
    position: relative;
        border-bottom: 2px solid #2453d6;
}

.startbody .accordion-item:first-of-type {
    border: 0;
}
.startbody .accordion-item:not(:first-of-type) {
    border: 0;
}
.startright h5 {
    margin-bottom: 10px;
    font-size: 15px;
    color: #757675;
    padding: 10px 0px;
}
.progressbox .progress {
    max-width: 220px;
    height: 25px;
    font-size: 10px;
    border-radius: 10px;
    margin: 20px 0px;
}
.progressbox {
    margin-bottom: 10px;
    padding: 10px 20px;
    border-bottom: 1px solid #ccc;
    display: none;
}
.progressbox .progress-bar {
    background-color: #2453d6;
}
.proghelp a {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 10px;
    color: #000;
    margin-bottom: 6px;
}
.proghelp a:hover{
    color: #2453d6;
}
.proghelp a i {
    color: #2453d6;
}
.smanager img {
    max-width: 60px;
}
.smanager {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-top: 15px;
}
.startright {
    border: 1px solid #ccc;
    border-radius: 10px;
    width: 100%;
    max-width: 330px;
    margin: 0 auto;
    display: none;
}
.proghelp {
    padding: 10px 20px;
    border-bottom: 1px solid #ccc;
    margin-bottom: 10px;
}
.successmanag {
    padding: 10px 20px;
    margin-bottom: 10px;
}
.startbody {
    margin-top: 40px;
}
.smangertext {
    display: flex;
    flex-direction: column;
}
.smangertext strong {
    font-weight: 600;
    margin-bottom: 5px;
}
.smangertext a {
    font-size: 14px;
    margin-bottom: 1px;
}
.smangertext .smbutton {
    display: inline-block;
    background: #2453d6;
    color: #fff;
    border-radius: 10px;
    text-align: center;
    padding: 8px;
    margin-top: 10px;
    transition: all .3s ease-in-out;
}
.smangertext .smbutton:hover{
    background: #2453d6ba
}
.accordion-button:not(.collapsed)::after {
    filter: hue-rotate(187deg);
}

.box_btn {
    position: relative;
    width: 150px;
    margin: 0 auto;
    margin-top: 30px;
}
.gs_wrap .accordion-body a:hover {
    text-decoration: underline;
}
.gs_wrap .accordion-body a {
    color: #2453d6;
}
.gs_wrap .accordion-body ul ul {
    font-weight: 400;
    list-style: none;
    margin: 8px 0px;
    line-height: 1.5;
    font-size: 15px;
}
.gs_wrap .accordion-body ul {
    margin: 12px 0px;
    list-style: lower-alpha;
    font-weight: 500;
}
.gs_wrap .accordion .accordion-button:not(.collapsed) {
    background: transparent !impoetant;
    border-bottom: transparent !important;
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
        /*background: rgb(36 83 214 / 53%);*/
    opacity: 0;
    border-radius: 100%;
    right: 0;
    left: 0;
    bottom: -40px;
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
@media only screen and (max-width: 575px) {
.starthead {
    background: #2453d6;
}
.starthead h1 {
    margin-bottom: 20px;
    font-size: 22px;
}
.starthead h2 {
    font-size: 20px;
}
.startright {
    max-width: 500px;
}
}
@media only screen and (max-width: 375px) {
.starthead h1 {
    font-size: 20px;
}
.smanager {
    flex-wrap: wrap;
    justify-content: flex-start;
}
.startbody .accordion-button {
    font-size: 13px;
}
.startbody .accordion-body {
    font-size: 13px;
}
}
.proghelp .thumb {
    color: #ffbb1b !important;
}
.proghelp .checks {
    color: #67c967!important;
}
.proghelp .youtube {
    color: #ff0000!important;
}




.accbtnswrap {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 20px;
}
.accbtnswrap a {
    background: #2453d6;
    color: #fff !important;
    border-radius: 7px;
    padding: 8px;
    display: inline-block;
    width: 100%;
    max-width: 120px;
    text-align: center;
    transition: all .3s ease-in-out;
}
.accbtnswrap a:hover {
    background: #2453d6cf;
    text-decoration: none !important;
}
.acciframerwrap i {
    position: absolute;
    top: 35%;
    left: 0;
    right: 0;
    margin: 0 auto;
    color: #fff;
    font-size: 40px;
    width: 60px;
    height: 60px;
    background: #2453d6b5;
    border-radius: 50%;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
}
.acciframerwrap {
    position: relative;
    border-radius: 20px;
    max-width: 300px;
    margin: 0 auto;
    overflow: hidden;
        margin-bottom: 20px;
}
</style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<section class="gs_wrap">
                    <div class="starthead">
                        <h1>You'r 6 Steps Closer to More Deals!</h1>
                        <h2>Getting Started</h2>
                        <div class="box_btn">
                          <div class="waves-block">
                            <div class="waves wave-1"></div>
                            <div class="waves wave-2"></div>
                            <div class="waves wave-3"></div>
                          </div>
                          <a class="iframe-lightbox-link" href="https://www.youtube.com/embed/BnKGKlv52FQ?si=2dnwQ5MZdlo0CggP"
                                  data-padding-bottom="56.25%"><i class="bi bi-play-circle"></i></a>
                        </div>
                    </div>
                    <div class="startbody">
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-8">
                                <div class="dealheading tempsec">
                                    <h4>Starting Your Account on the Path to Success</h4>
                                </div>
                                 <!-- Demo section -->
                                <div class="dealwrap tempsec">
                                    <div class="accordion" id="accordionPanelsStayOpenExample">
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                                <i class="bi bi-check-circle-fill"></i> Add Existing or Import Links
                                            </button>
                                          </h2>
                                          <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             <div class="row">
                                                 <div class="col-12 col-md-6 align-self-center">
                                                    <div class="accinner">
                                                         <p>
                                                             Begin adding and keeping track of your contacts right away. You can easily bring in your contacts to Velora CRM! To start, just upload a CSV file.
                                                         </p>
                                                         <div class="accbtnswrap">
                                                             <a href="https://veloracrm.com/customer-add-leads-view">Add Lead</a><a href="https://veloracrm.com/customer-import-leads">Import</a>
                                                         </div>
                                                    </div>
                                                 </div>
                                                 <div class="col-12 col-md-6">
                                                     <div class="acciframerwrap">
                                         <a class="iframe-lightbox-link" href="https://www.youtube.com/embed/KK9bwTlAvgo?autoplay=0"
                                  data-padding-bottom="56.25%">
                                             <img src="/assets/img/velora/article-growth.svg" alt="thumbnail" class="img-fluid acciframeimg"/>
                                             <i class="bi bi-play-circle"></i>
                                         </a>                
                                                     </div>
                                                 </div>
                                             </div>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                <i class="bi bi-check-circle-fill"></i> Add and Manage Tasks  
                                            </button>
                                          </h2>
                                          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                 Effortlessly manage your to-do list with Velora CRM. Easily add tasks to your CRM, ensuring you stay organized and never miss an important deadline. Get started with just a few clicks and stay on top of your workflow from day one.
                                                 <div class="accbtnswrap">
                                                             <a href="https://veloracrm.com/customer-tasks-manage">Add Tasks</a>
                                                         </div>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingThree">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                  <i class="bi bi-check-circle-fill"></i> Setup your Phone Number
                                              </button>
                                            </h2>
                                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               You can select from a list of phone numbers.
                                                <div class="accbtnswrap">
                                                             <a href="https://veloracrm.com/customer-contact-number-manage">Add Number</a>
                                                         </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingThree">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefiv" aria-expanded="false" aria-controls="collapsefiv">
                                                  <i class="bi bi-check-circle-fill"></i> Setup your Email
                                              </button>
                                            </h2>
                                            <div id="collapsefiv" class="accordion-collapse collapse" aria-labelledby="headingfiv" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               You can Setup your Email Here.
                                                <div class="accbtnswrap">
                                                             <a href="https://veloracrm.com/customer-connect-email">Add Email</a>
                                                         </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingfour">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                                  <i class="bi bi-check-circle-fill"></i>  Plan Selected
                                              </button>
                                            </h2>
                                            <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               Welcome to Velora CRM!
                                              </div>
                                            </div>
                                          </div>
                                      </div>
                                </div>
                                <!-- /Demo section -->
                                
                                
                                
                                
                                <div class="dealheading d-none">
                                    <h4>Getting Started</h4>
                                </div>
                                <div class="dealwrap d-none">
                                    <div class="accordion" id="accordionPanelsStayOpenExample">
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                                <i class="bi bi-check-circle-fill"></i> 1. What are the key features of your CRM that users need to know when getting started?
                                            </button>
                                          </h2>
                                          <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             Our CRM is designed to help you drive efficiency in your real estate operations. As an admin, you can easily manage your projects, team's performance, assign leads, and track metrics. For individual agents, it's a powerful tool to manage leads, boosting productivity and performance. Once leads are added, you can quickly call, message, or email them, making lead management a breeze.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                <i class="bi bi-check-circle-fill"></i> 2. What is the onboarding process like for new users?  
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
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                  <i class="bi bi-check-circle-fill"></i> 3. Are there any prerequisites or system requirements users should be aware of?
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
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">
                                                  <i class="bi bi-check-circle-fill"></i>   4. How can users create an account or log in to the CRM?
                                              </button>
                                            </h2>
                                            <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               Creating an account or logging in is simple. Visit our website at  <a href="https://veloracrm.com/customer-dashboard">https://veloracrm.com/customer-dashboard</a>, fill in your details, and choose your pricing plan. This is the first step in taking control of your real estate management with increased productivity.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingfive">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">
                                                  <i class="bi bi-check-circle-fill"></i>   5. Is there a mobile app available, and how can users access it?
                                              </button>
                                            </h2>
                                            <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               At the moment, we do not offer a mobile app.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingsix">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                                                  <i class="bi bi-check-circle-fill"></i> 6. Are there any introductory tutorials or guides available for new users?
                                              </button>
                                            </h2>
                                            <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               While we don't currently provide introductory tutorials or guides, our intuitive platform is designed to help you quickly get started and increase your efficiency.
                                              </div>
                                            </div>
                                          </div>
                                      </div>
                                </div>
                                <div class="dealheading dh2 d-none">
                                    <h4>Get Support</h4>
                                </div>
                                <div class="dealwrap d-none">
                                    <div class="accordion" id="accordionPanelsStayOpenExample">
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingnin">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsenin" aria-expanded="false" aria-controls="collapsenin">
                                                <i class="bi bi-check-circle-fill"></i> 1. What types of support options do you offer ?
                                            </button>
                                          </h2>
                                          <div id="collapsenin" class="accordion-collapse collapse" aria-labelledby="headingnin" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             Our support options through email and phone are here to assist you in managing your leads and increasing efficiency.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingten">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseten" aria-expanded="false" aria-controls="collapseten">
                                                <i class="bi bi-check-circle-fill"></i> 2. What are your support hours or availability?  
                                            </button>
                                          </h2>
                                          <div id="collapseten" class="accordion-collapse collapse" aria-labelledby="headingten" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             Our support team is available from 10 AM to 7 PM to ensure you get the assistance you need to enhance your productivity.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingelev">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseelev" aria-expanded="false" aria-controls="collapseelev">
                                                  <i class="bi bi-check-circle-fill"></i> 3. Is there a knowledge base or documentation available for self-help?
                                              </button>
                                            </h2>
                                            <div id="collapseelev" class="accordion-collapse collapse" aria-labelledby="headingelev" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                              For self-help and learning how to maximize the system for efficient lead management, check our FAQ section.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingtwel">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwel" aria-expanded="false" aria-controls="collapsetwel">
                                                  <i class="bi bi-check-circle-fill"></i> 4. How can users contact your support team in case of issues or questions?
                                              </button>
                                            </h2>
                                            <div id="collapsetwel" class="accordion-collapse collapse" aria-labelledby="headingtwel" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               For any issues or questions related to lead management and productivity, don't hesitate to reach out to our support team via email or phone.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingthirt">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethirt" aria-expanded="false" aria-controls="collapsethirt">
                                                  <i class="bi bi-check-circle-fill"></i> 5. Do you offer any premium support plans?  
                                              </button>
                                            </h2>
                                            <div id="collapsethirt" class="accordion-collapse collapse" aria-labelledby="headingthirt" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               Yes, we offer explosive plan to further enhance your experience and increase your efficiency. Explore our pricing menu for more details. Visit <a href="https://veloracrm.com/pricing/">https://veloracrm.com/pricing/</a>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingfourt">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefourt" aria-expanded="false" aria-controls="collapsefourt">
                                                  <i class="bi bi-check-circle-fill"></i> 6. Are there community forums or user groups where users can seek help from peers?  
                                              </button>
                                            </h2>
                                            <div id="collapsefourt" class="accordion-collapse collapse" aria-labelledby="headingfourt" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               While we don't have community forums, our support team is always available to assist you in managing leads efficiently.
                                              </div>
                                            </div>
                                          </div>
                                      </div>
                                </div>
                                <div class="dealheading dh2 d-none">
                                    <h4>Teams & Billing</h4>
                                </div>
                                <div class="dealwrap d-none">
                                    <div class="accordion" id="accordionPanelsStayOpenExample">
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingeigt">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseeigt" aria-expanded="false" aria-controls="collapseeigt">
                                                <i class="bi bi-check-circle-fill"></i> 1. How can users add team members or collaborators to their CRM account
                                            </button>
                                          </h2>
                                          <div id="collapseeigt" class="accordion-collapse collapse" aria-labelledby="headingeigt" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             Admins have the power to add team members to drive efficiency in lead management. Visit the "Users" section on your dashboard, add the details, and expand your team's productivity. Remember, limitations vary based on your chosen pricing plan.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingnint">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsenint" aria-expanded="false" aria-controls="collapsenint">
                                                <i class="bi bi-check-circle-fill"></i> 2. What are the different user roles or permissions available? 
                                            </button>
                                          </h2>
                                          <div id="collapsenint" class="accordion-collapse collapse" aria-labelledby="headingnint" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             We offer two user roles, admin and agent, to help you manage your leads easily. Admins have full access to the team, while agents focus on individual lead management and productivity.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingtwet">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwet" aria-expanded="false" aria-controls="collapsetwet">
                                                  <i class="bi bi-check-circle-fill"></i> 3. How is billing structured, and what are the pricing plans?
                                              </button>
                                            </h2>
                                            <div id="collapsetwet" class="accordion-collapse collapse" aria-labelledby="headingtwet" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                              Our billing plans are designed to suit your needs and increase your efficiency:
                                              <ul>
                                                  <li>Starter  
                                                        <ul>
                                                            <li>- Price: $49/Month per user</li>
                                                            <li>- Features: Lead management, task automation, call logs, reporting, and more.</li>
                                                        </ul>
                                                </li>
                                              </ul>
                                              <ul>
                                                  <li>Business Growth  
                                                        <ul>
                                                            <li>- Price: $399/Month per user</li>
                                                            <li>- Features: All Starter features, unlimited calls and texts, advanced reporting, and customized setup to drive productivity.</li>
                                                        </ul>
                                                </li>
                                              </ul>
                                             <ul>
                                                  <li>Explosive   
                                                        <ul>
                                                            <li>- Customizable pricing for larger teams.</li>
                                                            <li>- Features: All Starter features, unlimited calls and texts, advanced reporting, and customized setup to drive productivity.</li>
                                                        </ul>
                                                </li>
                                              </ul>
                                            
                                            Explore our pricing menu for more details. Visit <a href="https://veloracrm.com/pricing/">https://veloracrm.com/pricing/</a>

                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingtwon">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwon" aria-expanded="false" aria-controls="collapsetwon">
                                                  <i class="bi bi-check-circle-fill"></i> 4. Can users upgrade or downgrade their subscription?  
                                              </button>
                                            </h2>
                                            <div id="collapsetwon" class="accordion-collapse collapse" aria-labelledby="headingtwon" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               Yes, you have the flexibility to upgrade or downgrade your subscription based on your lead management and productivity requirements.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingtone">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetone" aria-expanded="false" aria-controls="collapsetone">
                                                  <i class="bi bi-check-circle-fill"></i> 5. How can users update their billing information or payment methods?  
                                              </button>
                                            </h2>
                                            <div id="collapsetone" class="accordion-collapse collapse" aria-labelledby="headingtone" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               To ensure a seamless experience in managing leads, reach out to our support team via email for updating billing information or payment methods.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingttwo">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsettwo" aria-expanded="false" aria-controls="collapsettwo">
                                                  <i class="bi bi-check-circle-fill"></i> 6. What happens if a user needs to cancel their subscription?    
                                              </button>
                                            </h2>
                                            <div id="collapsettwo" class="accordion-collapse collapse" aria-labelledby="headingttwo" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                              You can cancel your subscription at any time, but we recommend migrating any necessary data to continue managing leads efficiently.
                                              </div>
                                            </div>
                                          </div>
                                      </div>
                                </div>
                                <div class="dealheading dh2 d-none">
                                    <h4>Troubleshooting</h4>
                                </div>
                                <div class="dealwrap d-none">
                                    <div class="accordion" id="accordionPanelsStayOpenExample">
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingtthree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetthree" aria-expanded="false" aria-controls="collapsetthree">
                                                <i class="bi bi-check-circle-fill"></i> 1. What should users do if they encounter login issues
                                            </button>
                                          </h2>
                                          <div id="collapsetthree" class="accordion-collapse collapse" aria-labelledby="headingtthree" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             If you face login issues, it's essential to address them promptly. Ensure your account is created and double-check your login ID and password. Clearing cookies and cache can also help you log in more efficiently.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="headingffour">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseffour" aria-expanded="false" aria-controls="collapseffour">
                                                <i class="bi bi-check-circle-fill"></i> 2. How can users resolve common data entry or import problems?  
                                            </button>
                                          </h2>
                                          <div id="collapseffour" class="accordion-collapse collapse" aria-labelledby="headingffour" data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                             Efficient lead management starts with proper data entry. Follow the field requirements and utilize the provided sample templates to avoid errors. If issues persist, reach out to our support team for assistance.
                                            </div>
                                          </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingffive">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseffive" aria-expanded="false" aria-controls="collapseffive">
                                                  <i class="bi bi-check-circle-fill"></i> 3. What steps should users follow if the CRM is running slowly?  
                                              </button>
                                            </h2>
                                            <div id="collapseffive" class="accordion-collapse collapse" aria-labelledby="headingffive" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                              To maintain productivity, verify your internet speed and close data-intensive tabs or windows to optimize system performance.

                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingssix">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsessix" aria-expanded="false" aria-controls="collapsessix">
                                                  <i class="bi bi-check-circle-fill"></i> 4. How can users reset their password if they forget it?  
                                              </button>
                                            </h2>
                                            <div id="collapsessix" class="accordion-collapse collapse" aria-labelledby="headingssix" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               In the event you forget your password, visit the login page and click on "reset password." Enter your email ID and create a new password, ensuring it adheres to our password policy. This helps in keeping your account secure and productive.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingssev">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsessev" aria-expanded="false" aria-controls="collapsessev">
                                                  <i class="bi bi-check-circle-fill"></i> 5. What to do if users experience errors or bugs in the CRM?
                                              </button>
                                            </h2>
                                            <div id="collapsessev" class="accordion-collapse collapse" aria-labelledby="headingssev" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                               While we rigorously test our product, we understand that issues can arise. To maintain efficiency, please report any errors or bugs to our support team via email or phone.
                                              </div>
                                            </div>
                                          </div>
                                          <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingeeigt">
                                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseeeigt" aria-expanded="false" aria-controls="collapseeeigt">
                                                  <i class="bi bi-check-circle-fill"></i> 6. Are there any best practices for optimizing CRM performance?
                                              </button>
                                            </h2>
                                            <div id="collapseeeigt" class="accordion-collapse collapse" aria-labelledby="headingeeigt" data-bs-parent="#accordionExample">
                                              <div class="accordion-body">
                                              To ensure your lead management system operates efficiently, regularly update leads, add tasks and activities, and monitor your dashboard for key insights that can help increase your productivity.
                                              </div>
                                            </div>
                                          </div>
                                      </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-12 col-lg-4">
                                <div class="startright">
                                    <div class="progressbox">
                                        <h5>Launch Progress</h5>
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" style="width: 55%;" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100">55%</div>
                                          </div>
                                    </div>
                                    <div class="proghelp">
                                        <h5>Get Help</h5>
                                        <a href="#"><i class="bi bi-hand-thumbs-up-fill thumb"></i> Getting Started Webinars</a>
                                        <a href="#"><i class="bi bi-check-square-fill checks"></i> Getting Started Guides</a>
                                        <a href="#"><i class="bi bi-question-square-fill ques"></i> Help Center</a>
                                        <a href="#"><i class="bi bi-youtube youtube"></i> Youtube Channel</a>
                                    </div>
                                    <div class="successmanag">
                                        <h5>Your Success Manager</h5>
                                        <div class="smanager">
                                            <img src="assets/img/velora/default-avatar.svg" alt="" class="img-fluid">
                                            <div class="smangertext">
                                                <strong>Elizebeth Simpson</strong>
                                                <a href="tel:+1 888 315 2726">+1 888 315 2726</a>
                                                <a href="mailto:hello@veloracrm.com">hello@veloracrm.com</a>
                                                <a href="https://calendly.com/usman-sheikh-wwl/asan-demo?month=2023-10" target="_blank" class="smbutton">Schedule a Meeting</a>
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








<script src="https://cdn.jsdelivr.net/gh/englishextra/iframe-lightbox@latest/iframe-lightbox.min.js"></script>
<script>
    [].forEach.call(document.getElementsByClassName("iframe-lightbox-link"), function(el) {
	el.lightbox = new IframeLightbox(el);
});
</script>

<!-- /Main Content -->
<?php require('common/footer.php'); ?>
