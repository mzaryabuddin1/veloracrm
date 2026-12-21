<?php
$pagetab = 'Leads';
$pagename = 'Customer Reporting';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

		<!-- Main Content -->
        <div class="hk-pg-wrapper">
            <div class="container-fluid">
                <sectoin class="mainwrap">
						<div class="topheading">
							<h1>Agent Reporting</h1>
						</div>
						<div class="boxwrapper">
							<div class="row">
								<div class="col-12 col-md-6 col-lg-4 col-xl-3">
									<div class="boxinner">
										<a href="reporting-detail.html"><strong>Agent Activity</strong></a>
										<p>See the number of leads per agent alongside stats on follow up.</p>
										<div class="iconwrap">
											<a href="reporting-detail.html"><i class="fa-solid fa-arrow-right"></i></a>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-4 col-xl-3">
									<div class="boxinner boxinner5">
										<strong>Calls</strong>
										<p>See calls made, conversations, missed calls, talk time and more by agent.</p>
										<div class="iconwrap">
											<a href="calls.html"><i class="fa-solid fa-arrow-right"></i></a>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-4 col-xl-3">
									<div class="boxinner boxinner2">
										<strong>Calls Logs</strong>
										<p>See and listen to recent inbound and outbound calls.</p>
										<div class="iconwrap">
											<a href="calllog.html"><i class="fa-solid fa-arrow-right"></i></a>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-4 col-xl-3">
									<div class="boxinner boxinner3">
										<strong>Text</strong>
										<p>See text message delivery rates and other stats by phone number.</p>
										<div class="iconwrap">
											<a href="text.html"><i class="fa-solid fa-arrow-right"></i></a>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-4 col-xl-3">
									<div class="boxinner boxinner4">
										<strong>Appointments</strong>
										<p>See a list of appointments & outcomes with details on lead source and agent.</p>
										<div class="iconwrap">
											<a href="appointments.html"><i class="fa-solid fa-arrow-right"></i></a>
										</div>
									</div>
								</div>
							</div>
						</div>
				</sectoin>
            </div>
        </div>
	<?php require('common/footer.php'); ?>
	