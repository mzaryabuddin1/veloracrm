<?php
$pagetab = 'Help';
$pagename = 'customer faq';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <style>
 .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav > .nav-item.active > .nav-link svg {
    filter: invert(1);
}
.faqhead h1:before {
    position: absolute;
    content: "";
    bottom: -3px;
    left: 0;
    width: 22%;
    background: #2453d6;
    height: 2px;
}
    .faqhead h1 {
        position: relative;
    }
    .faqwrap {
    margin: 70px 0px;
}
.faqhead p {
    margin-top: 30px;
    display: inline-block;
}
@media only screen and (max-width: 767px) {
.supportboxinner {
    margin-bottom: 10px !important;
}
.articlehead p {
    margin-bottom: 20px;
}
.articlebox {
    margin: 0 auto;
    margin-bottom: 30px;
}
.startbody .accordion-button {
    font-size: 14px;
    padding: 10px 0px;
}
.startbody .accordion-body {
    font-size: 14px;
    padding: 20px 0px;
}
}
/*.faqbody .accordion-button:not(.collapsed)::after, .faqbody .accordion-button::after{*/
/*    display: none;*/
/*}*/
/*.faqbody .accordion-button .minus, .faqbody .accordion-button:not(.collapsed) .plus{*/
/*    display: none;*/
/*}*/
/*.faqbody .accordion-button .plus,.faqbody .accordion-button:not(.collapsed) .minus{*/
/*    display: block;*/
/*}*/
/*.faqbody .accordion-button:not(.collapsed) .minus{*/
/*   border-color: #2453d6;*/
/*}*/
/*.faqbody .accordion-button:focus {*/
/*    border-color: transparent !important;*/
/*    box-shadow: none;*/
/*}*/
/*.faqbody .accordion-item {*/
/*    border: 0 !important;*/
/*}*/
/*.faqbody .accordion-button:not(.collapsed) {*/
/*    color: #2453d6;*/
/*    background-color: transparent;*/
/*    box-shadow: none;*/
/*    border: 0px !important;*/
/*}*/
/*.faqbody .accordion-button {*/
/*    gap: 30px;*/
/*    font-size: 20px;*/
/*    font-weight: 600;*/
/*    align-items: center;*/
/*    padding: 1.2rem 1.25rem;*/
/*    justify-content: space-between;*/
/*}*/
/*.faqbody .accordion-body {*/
/*    padding: 1rem 1.25rem 1rem 4rem;*/
/*    font-size: 14px;*/
/*    position: relative;*/
/*    color: #767575;*/
/*}*/
/*.faqbody .accordion-body:before {*/
/*    content: "";*/
/*    position: absolute;*/
/*    top: 25px;*/
/*    left: 50px;*/
/*    height: 70px;*/
/*    width: 3px;*/
/*    background-color: #2453d6;*/
/*}*/
/*.faqbody .accordion-button i{*/
/*    border: 1px solid #2453d6;*/
/*    border-radius: 50%;*/
/*    width: 25px;*/
/*    height: 25px;*/
/*    font-size: 16px;*/
/*    line-height: 1.4;*/
/*    text-align: center;*/
/*}*/
/*.faqbody .accordion-button:hover, .faqbody .accordion-button:hover i {*/
/*    color: #2453d6;*/
/*    border-color: #2453d6;*/
/*}*/


/*getting start faq */
.startbody .accordion-button:not(.collapsed) {
    color: #2453d6;
    background-color: transparent;
    box-shadow: none;
    border: 0px !important;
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
.startbody {
    margin-top: 40px;
}
.startbody .accordion-item:not(:first-of-type) {
    border: 0;
}
.dealwrap .accordion-body a {
    color: #2453d6;
}
.dealwrap .accordion-body ul ul {
    font-weight: 400;
}
.dealwrap .accordion-body ul {
    font-weight: 500;
    margin: 10px 0px;
}
/*getting start */
.articlehead h1:before {
    width: 80%;
}
.supportwrap {
    background: linear-gradient(179deg, rgb(36 83 214) 37%, rgb(36 83 214 / 71%) 81%);
    text-align: center;
    padding: 110px 0px;
    margin-top: -25px;
    color: #fff;
    border-radius: 0px 0px 20px 20px;
}
.supportwrap h3 {
    color: #fff;
    font-size: 33px;
    font-weight: 600;
}
.supportbox {
    margin-top: -60px;
}
.supportboxinner i {
    font-size: 50px;
}
.supportboxinner {
    max-width: 200px;
    width: 100%;
    text-align: center;
    border-radius: 10px;
    min-height: 140px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
    background: #fff;
    color: #2453d6;
    margin: 0 auto;
    transition: all .3s ease-in-out;
    border: 1px solid #2453d6;
}
.supportboxinner:hover {
    transform: translateY(-5px);
      box-shadow: inset 0px -140px 0px 0px #2453d6;
    color: #fff;
}
.articlebox {
    min-height: 400px;
        max-width: 330px;
}
.articlebox h6 {
    font-size: 18px;
    margin: 12px 0px;
}
.articlebox p {
    font-size: 14px;
}
.articlebox a:last-child {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
     color: #2453d6;
    font-size: 17px;
    margin: 15px 0px;
    border: 1px solid #2453d6;
    padding: 7px 0px;
    border-radius: 5px;
    transition: all .3s ease-in-out;
}
.articlebox a:last-child:hover{
    background: #2453d6;
    color: #fff;
}
.showmore {
    display: flex;
    max-width: 100px;
    margin: 15px auto;
    font-weight: 500;
    justify-content: center;
     color: #2453d6;
}
.showmore:hover {
    text-decoration: underline;
     color: #2453d6;
    
}
.articlebox img {
    border-radius: 10px;
}
.articlebox h6:hover {
    color: #2453d6;
}
[data-footer="simple"].hk-wrapper .hk-pg-wrapper, .footer-simple-example.hk-wrapper .hk-pg-wrapper {
     padding-bottom: 0px; 
}
.videobox iframe {
    width: 100%;
    border-radius: 10px;
}
html, body{
  scroll-padding-top: 80px;
}
   </style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="pg-header-wth-tab border-0">
			<div class="supportwrap">
			    <h3>Support Center</h3>
			    <p>How can we help you?</p>
			</div>
		</div>
		<div class="supportbox">
		   <div class="container">
		        <div class="row">
		        <div class="col-12 col-sm-6 col-md-3">
		            <a href="#gsrt">
		                <div class="supportboxinner">
    		                <i class="fa-solid fa-rocket"></i>
    		                <p>Getting Started</p>
		                </div>
		            </a>
		        </div>
		        <div class="col-12 col-sm-6 col-md-3">
		            <a href="#gs">
		                <div class="supportboxinner">
    		                <i class="fa-solid fa-handshake"></i>
    		                <p>Get Support</p>
		                </div>
		            </a>
		        </div>
		        <div class="col-12 col-sm-6 col-md-3">
		            <a href="#tb">
		                <div class="supportboxinner">
    		                <i class="fa-solid fa-file-invoice"></i>
    		                <p>Teams & Billing</p>
		                </div>
		            </a>
		        </div>
		        <div class="col-12 col-sm-6 col-md-3">
		            <a href="#ts">
		                <div class="supportboxinner">
    		               <i class="fa-solid fa-wrench"></i>
    		                <p>Troubleshooting</p>
		                </div>
		            </a>
		        </div>
		    </div>
		   </div>
		</div>
		<div class=" startbody">
		    <div class="row">
		    <div class="col-12 col-md-4">
		        <div class="faqhead">
                    <h1>FAQ's</h1>
                    <p>Everything you need to know about the product and billing. Can't find the answer you're looking for? 
                    
                    Everything you need to know about the product and billing.  Can't find the answer you're looking for?</p>
                </div>
		    </div>
		    <div class="col-12 col-md-8">
		        <div class="dealheading" id="gsrt">
                                    <h4>Getting Started</h4>
                                </div>
                                <div class="dealwrap">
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
                                <div class="dealheading dh2" id="gs">
                                    <h4>Get Support</h4>
                                </div>
                                <div class="dealwrap">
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
                                <div class="dealheading dh2" id="tb">
                                    <h4>Teams & Billing</h4>
                                </div>
                                <div class="dealwrap">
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
                                <div class="dealheading dh2" id="ts">
                                    <h4>Troubleshooting</h4>
                                </div>
                                <div class="dealwrap">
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
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        
		        <!--<div class="faqbody">-->
          <!--              <div class="accordion" id="accordionExample">-->
          <!--                  <div class="accordion-item">-->
          <!--                    <h2 class="accordion-header" id="headingOne">-->
          <!--                      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">-->
          <!--                          Frequently Ask Question Item #1 <i class="fa-solid fa-plus plus"></i> <i class="fa-solid fa-minus minus"></i></i>-->
          <!--                      </button>-->
          <!--                    </h2>-->
          <!--                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">-->
          <!--                      <div class="accordion-body">-->
          <!--                       This is the first item's accordion body. It is shown by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the.accordion-body, though the transition does limit overflow.-->
          <!--                      </div>-->
          <!--                    </div>-->
          <!--                  </div>-->
          <!--                  <div class="accordion-item">-->
          <!--                    <h2 class="accordion-header" id="headingTwo">-->
          <!--                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">-->
          <!--                         Frequently Ask Question Item #2  <i class="fa-solid fa-plus plus"></i> <i class="fa-solid fa-minus minus"></i></i>-->
          <!--                      </button>-->
          <!--                    </h2>-->
          <!--                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">-->
          <!--                      <div class="accordion-body">-->
          <!--                       This is the second item's accordion body. It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the.accordion-body, though the transition does limit overflow.-->
          <!--                      </div>-->
          <!--                    </div>-->
          <!--                  </div>-->
          <!--                  <div class="accordion-item">-->
          <!--                    <h2 class="accordion-header" id="headingThree">-->
          <!--                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">-->
          <!--                          Frequently Ask Question Item #3 <i class="fa-solid fa-plus plus"></i> <i class="fa-solid fa-minus minus"></i></i>-->
          <!--                      </button>-->
          <!--                    </h2>-->
          <!--                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">-->
          <!--                      <div class="accordion-body">-->
          <!--                       This is the third item's accordion body. It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the.accordion-body, though the transition does limit overflow.-->
          <!--                      </div>-->
          <!--                    </div>-->
          <!--                  </div>-->
          <!--                  <div class="accordion-item">-->
          <!--                    <h2 class="accordion-header" id="headingfour">-->
          <!--                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapsefour">-->
          <!--                         Frequently Ask Question Item #4  <i class="fa-solid fa-plus plus"></i> <i class="fa-solid fa-minus minus"></i></i>-->
          <!--                      </button>-->
          <!--                    </h2>-->
          <!--                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingfour" data-bs-parent="#accordionExample">-->
          <!--                      <div class="accordion-body">-->
          <!--                       This is the third item's accordion body. It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the.accordion-body, though the transition does limit overflow.-->
          <!--                      </div>-->
          <!--                    </div>-->
          <!--                  </div>-->
          <!--                  <div class="accordion-item">-->
          <!--                    <h2 class="accordion-header" id="headingfive">-->
          <!--                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapsefive">-->
          <!--                        Frequently Ask Question Item #5   <i class="fa-solid fa-plus plus"></i> <i class="fa-solid fa-minus minus"></i></i>-->
          <!--                      </button> -->
          <!--                    </h2>-->
          <!--                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingfive" data-bs-parent="#accordionExample">-->
          <!--                      <div class="accordion-body">-->
          <!--                       This is the third item's accordion body. It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the.accordion-body, though the transition does limit overflow.-->
          <!--                      </div>-->
          <!--                    </div>-->
          <!--                  </div>-->
          <!--                  <div class="accordion-item">-->
          <!--                    <h2 class="accordion-header" id="headingsix">-->
          <!--                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">-->
          <!--                         Frequently Ask Question Item #6  <i class="fa-solid fa-plus plus"></i> <i class="fa-solid fa-minus minus"></i></i>-->
          <!--                      </button>-->
          <!--                    </h2>-->
          <!--                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingsix" data-bs-parent="#accordionExample">-->
          <!--                      <div class="accordion-body">-->
          <!--                       This is the third item's accordion body. It is hidden by default, until the collapse plugin adds the appropriate classes that we use to style each element. These classes control the overall appearance, as well as the showing and hiding via CSS transitions. You can modify any of this with custom CSS or overriding our default variables. It's also worth noting that just about any HTML can go within the.accordion-body, though the transition does limit overflow.-->
          <!--                      </div>-->
          <!--                    </div>-->
          <!--                  </div>-->
          <!--                </div>-->
          <!--          </div>-->
		</div>
		</div>
		</div>
		<div class="faqwrap">
		    <div class="row">
    		    <div class="col-12 col-md-4">
    		        <div class="faqhead articlehead">
                        <h1>Popular Article</h1>
                        <p>Everything you need to know about the product and billing. Can't find the answer you're looking for?
                        Everything you need to know about the product and billing. Can't find the answer you're looking for?</p>
                    </div>
    		    </div>
		        <div class="col-12 col-md-8">
		            <div class="blogboxes">
		                <div class="row">
		                    <div class="col-12 col-sm-6 col-md-4">
		                        <div class="articlebox">
            		                <img src="<?= base_url() ?>assets/img/velora/article-growth.svg" class="img-fluid" alt=""/>
            		                <a href="https://veloracrm.com/2023/10/27/10-proven-strategies-to-10-your-real-estate-sales-turn-leads-into-lifelong-customers/" target="_blank"><h6>10 Proven Strategies to 10x Your Real Estate Sales & Turn Leads into Lifelong Customers</h6></a>
            		                <p>The real estate industry has witnessed a paradigm shift in recent years, thanks to the digital revolution. AI is everywhere. Algorithms tell us what we can and should see on our</p>
            		                <a href="https://veloracrm.com/2023/10/27/10-proven-strategies-to-10-your-real-estate-sales-turn-leads-into-lifelong-customers/" target="_blank">Read More <i class="fa-solid fa-circle-arrow-right"></i></a>
            		            </div>
		                    </div>
		                    <div class="col-12 col-sm-6 col-md-4">
		                        <div class="articlebox">
            		                <img src="<?= base_url() ?>assets/img/velora/article-social.svg" class="img-fluid" alt=""/>
            		                <a href="https://veloracrm.com/2023/10/27/unlocking-the-power-of-social-media-boost-your-sales-by-20/" target="_blank"><h6>Unlocking the Power of Social Media: Boost Your Sales by 20%</h6></a>
            		                <p>The Digital Revolution in Real Estate The 21st century has brought forth incredible advancements in technology, and the real estate sector is no exception. Gone are the days when real estate</p>
            		                <a href="https://veloracrm.com/2023/10/27/unlocking-the-power-of-social-media-boost-your-sales-by-20/" target="_blank">Read More <i class="fa-solid fa-circle-arrow-right"></i></a>
            		            </div>
		                    </div>
		                    <div class="col-12 col-sm-6 col-md-4">
		                        <div class="articlebox">
            		                <img src="<?= base_url() ?>assets/img/velora/article-upsell.svg" class="img-fluid" alt=""/>
            		                <a href="https://veloracrm.com/2023/10/27/increase-revenue-by-10000-mastering-upselling-in-real-estate/" target="_blank"><h6>Increase Revenue by $10,000: Mastering Upselling in Real Estate</h6></a>
            		                <p>Why Upselling Matters in Real Estate In the dynamic world of real estate, agents are continually seeking methods to elevate their services, differentiate themselves, and increase revenue. Upselling serves as one</p>
            		                <a href="https://veloracrm.com/2023/10/27/increase-revenue-by-10000-mastering-upselling-in-real-estate/" target="_blank">Read More <i class="fa-solid fa-circle-arrow-right"></i></a>
            		            </div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </div>
		</div>
		<div class="faqwrap">
		    <div class="row">
    		    <div class="col-12 col-md-4">
    		        <div class="faqhead articlehead">
                        <h1>Popular Videos</h1>
                        <p>Everything you need to know about the product and billing. Can't find the answer you're looking for?
                        Everything you need to know about the product and billing. Can't find the answer you're looking for?</p>
                    </div>
    		    </div>
		        <div class="col-12 col-md-8">
		            <div class="blogboxes">
		                <div class="row">
		                    <div class="col-12 col-sm-6 col-md-4">
		                        <div class="videobox">
            		               <iframe width="560" height="315" src="https://www.youtube.com/embed/q9UwfHE9oFY?si=18NXGnUA2j8leCqI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            		            </div>
		                    </div>
		                    <div class="col-12 col-sm-6 col-md-4">
		                        <div class="videobox">
            		               <iframe width="560" height="315" src="https://www.youtube.com/embed/tZOrcTUtm1s?si=jOT720QIGiPWSSrr" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            		            </div>
		                    </div>
		                    <div class="col-12 col-sm-6 col-md-4">
		                        <div class="videobox">
            		               <iframe width="560" height="315" src="https://www.youtube.com/embed/q9UwfHE9oFY?si=18NXGnUA2j8leCqI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            		            </div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </div>
		</div>
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
