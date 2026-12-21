<style>
    .avatar.avatar-primary > .initial-wrap {
            background-color: #2453d6 !important;
        }
        .header-icons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-right: 10px;
        }
        .header-icons i {
           width: 35px;
            height: 35px;
            border-radius: 50%;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .header-icons .emails {
            background: #81d2ff;
        }
        .header-icons .tasks {
            background: #819cff;
        }
        .header-icons .leads {
            background: #4eaddd;
        }
        .avatar.avatar-xs {
            width: 37px;
            height: 37px;
            border-radius: 50%;
        }
        .avatar.avatar-rounded .avatar-img, .avatar.avatar-rounded .initial-wrap {
                border-radius: 0;
                object-fit: unset;
                height: auto;
                transform: scale(1.1);
            }
        @media only screen and (max-width: 1200px) {
        .navbar.navbar-light {
            background: #fff;
            min-height: 80px;
        }
}
</style>
		<!-- Top Navbar -->

		<nav class="hk-navbar navbar navbar-expand-xl navbar-light fixed-top">
		
			<?php
				$bal = isset($_SESSION['customer_balances'][0]) ? $_SESSION['customer_balances'][0] : array();
				$plan = isset($_SESSION['customer_plan']) ? $_SESSION['customer_plan'] : '';
				$warn = array();
				if ($plan === 'paid') { // calls and SMS only exist on paid plans
					if (isset($bal['call_balance']) && $bal['call_balance'] <= 0) $warn[] = 'Call balance used up';
					if (isset($bal['sms_balance']) && $bal['sms_balance'] <= 0) $warn[] = 'SMS balance used up';
				}
				if (isset($bal['email_balance']) && $bal['email_balance'] <= 0) $warn[] = 'Email balance used up';
			?>
			<?php if ($plan === 'trial') : ?>
				<div class="plan-strip">Free trial: <strong><?= (int) $_SESSION['customer_plan_days_left'] ?> day(s) left</strong>. <a href="<?= base_url() ?>customer-plan">Upgrade to unlock calls and SMS</a></div>
			<?php elseif ($warn) : ?>
				<div class="plan-strip warn"><?= implode(' &middot; ', $warn) ?>. <a href="<?= base_url() ?>customer-plan">Contact us to top up</a></div>
			<?php endif; ?>
			<style>
				.plan-strip { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); font-size: 13px; color: #0f1e3d; background: #eaf0ff; padding: 5px 14px; border-radius: 999px; white-space: nowrap; z-index: 1; }
				.plan-strip a { color: #2453d6; font-weight: 600; }
				.plan-strip.warn { background: #fff0e9; color: #9a3412; }
				@media (max-width: 1199px) { .plan-strip { display: none; } }
			</style>
			<div class="container-fluid">
				<!-- Start Nav -->
				<div class="nav-start-wrap">
					<button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle d-xl-none"><span class="icon"><span class="feather-icon"><i data-feather="align-left"></i></span></span></button>
				</div>
		
				<div class="nav-end-wrap">
					<ul class="navbar-nav flex-row">
						<li class="nav-item d-none">
							<a href="<?= base_url() . 'customer-emails' ?>" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover"><span class="icon"><span class=" position-relative"><span class="feather-icon"><i data-feather="inbox"></i></span><span class="badge badge-sm badge-soft-primary badge-sm badge-pill position-top-end-overflow-1">4</span></span></span></a>
						</li>
							    <li class="header-icons">
							        <a href="https://veloracrm.com/customer-leads-manage" data-toggle="tooltip" data-placement="bottom" title="Add Leads"><i class="fa-solid fa-user leads"></i></a>
							        <a href="https://veloracrm.com/customer-tasks-manage" data-toggle="tooltip" data-placement="bottom" title="Add Tasks"><i class="fa-solid fa-calendar-check tasks"></i></a>
                			        <a href="https://veloracrm.com/customer-email-template-manage" data-toggle="tooltip" data-placement="bottom" title="Email Template"><i class="fa-solid fa-envelope emails"></i></a>
                			    </li>
						<!-- <li class="nav-item">
							<div class="dropdown dropdown-notifications">
								<a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover dropdown-toggle no-caret" data-bs-toggle="dropdown" data-dropdown-animation role="button" aria-haspopup="true" aria-expanded="false"><span class="icon"><span class="position-relative"><span class="feather-icon"><i data-feather="bell"></i></span><span class="badge badge-success badge-indicator position-top-end-overflow-1"></span></span></span></a>
								<div class="dropdown-menu dropdown-menu-end p-0">
									<h6 class="dropdown-header px-4 fs-6">Notifications<a href="#" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon"><span class="feather-icon"><i data-feather="settings"></i></span></span></a>
									</h6>
									<div data-simplebar class="dropdown-body  p-2">
										<a href="javascript:void(0);" class="dropdown-item">
											<div class="media">
												<div class="media-head">
													<div class="avatar avatar-rounded avatar-sm">
														<img src="<?= base_url() ?>assets/img/velora/default-avatar.svg" alt="user" class="avatar-img">
													</div>
												</div>
												<div class="media-body">
													<div>
														<div class="notifications-text">Morgan Freeman accepted your
															invitation to join the team</div>
														<div class="notifications-info">
															<span class="badge badge-soft-success">Collaboration</span>
															<div class="notifications-time">Today, 10:14 PM</div>
														</div>
													</div>
												</div>
											</div>
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<div class="media">
												<div class="media-head">
													<div class="avatar  avatar-icon avatar-sm avatar-success avatar-rounded">
														<span class="initial-wrap">
															<span class="feather-icon"><i data-feather="inbox"></i></span>
														</span>
													</div>
												</div>
												<div class="media-body">
													<div>
														<div class="notifications-text">New message received from Alan
															Rickman</div>
														<div class="notifications-info">
															<div class="notifications-time">Today, 7:51 AM</div>
														</div>
													</div>
												</div>
											</div>
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<div class="media">
												<div class="media-head">
													<div class="avatar  avatar-icon avatar-sm avatar-pink avatar-rounded">
														<span class="initial-wrap">
															<span class="feather-icon"><i data-feather="clock"></i></span>
														</span>
													</div>
												</div>
												<div class="media-body">
													<div>
														<div class="notifications-text">You have a follow up with
															Jampack Head on Friday, Dec 19 at 9:30 am</div>
														<div class="notifications-info">
															<div class="notifications-time">Yesterday, 9:25 PM</div>
														</div>
													</div>
												</div>
											</div>
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<div class="media">
												<div class="media-head">
													<div class="avatar avatar-sm avatar-rounded">
														<img src="<?= base_url() ?>assets/img/velora/default-avatar.svg" alt="user" class="avatar-img">
													</div>
												</div>
												<div class="media-body">
													<div>
														<div class="notifications-text">Application of Sarah Williams is
															waiting for your approval</div>
														<div class="notifications-info">
															<div class="notifications-time">Today 10:14 PM</div>
														</div>
													</div>
												</div>
											</div>
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<div class="media">
												<div class="media-head">
													<div class="avatar avatar-sm avatar-rounded">
														<img src="<?= base_url() ?>assets/img/velora/default-avatar.svg" alt="user" class="avatar-img">
													</div>
												</div>
												<div class="media-body">
													<div>
														<div class="notifications-text">Winston Churchil shared a
															document with you</div>
														<div class="notifications-info">
															<span class="badge badge-soft-violet">File Manager</span>
															<div class="notifications-time">2 Oct, 2021</div>
														</div>
													</div>
												</div>
											</div>
										</a>
										<a href="javascript:void(0);" class="dropdown-item">
											<div class="media">
												<div class="media-head">
													<div class="avatar  avatar-icon avatar-sm avatar-danger avatar-rounded">
														<span class="initial-wrap">
															<span class="feather-icon"><i data-feather="calendar"></i></span>
														</span>
													</div>
												</div>
												<div class="media-body">
													<div>
														<div class="notifications-text">Last 2 days left for the project
															to be completed</div>
														<div class="notifications-info">
															<span class="badge badge-soft-orange">Updates</span>
															<div class="notifications-time">14 Sep, 2021</div>
														</div>
													</div>
												</div>
											</div>
										</a>
									</div>
									<div class="dropdown-footer"><a href="#"><u>View all notifications</u></a></div>
								</div>
							</div>
						</li> -->
						<li class="nav-item">
							<div class="dropdown ps-2">
								<a class=" dropdown-toggle no-caret" href="#" role="button" data-bs-display="static" data-bs-toggle="dropdown" data-dropdown-animation data-bs-auto-close="outside" aria-expanded="false">
									<div class="avatar avatar-rounded avatar-xs">
										<img src="<?= (!empty($_SESSION['customer_profile_picture']) ? base_url() . 'uploads/profile_picture/' . $_SESSION['customer_profile_picture'] : base_url() . 'assets/img/velora/default-avatar.svg') ?>" alt="user" class="avatar-img">
									</div>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<div class="p-2">
										<div class="media">
											<div class="media-head me-2">
												<div class="avatar avatar-primary avatar-sm avatar-rounded">
												<img src="<?= (!empty($_SESSION['customer_profile_picture']) ? base_url() . 'uploads/profile_picture/' . $_SESSION['customer_profile_picture'] : base_url() . 'assets/img/velora/default-avatar.svg') ?>" alt="user" class="avatar-img">
													<!-- <span class="initial-wrap">Hk</span> -->
												</div>
											</div>
											<div class="media-body">
												<div class="fs-7"><?= $_SESSION['customer_fullname']; ?></div>
												<div class="fs-7"><?= $_SESSION['customer_email']; ?></div>
												<a href="<?= base_url() . 'customer-logout'; ?>" class="d-block fs-8 link-secondary"><u>Sign Out</u></a>
											</div>
										</div>
									</div>
									<div class="dropdown-divider"></div>
									<h6 class="dropdown-header">Manage Account</h6>
									<a class="dropdown-item" href="<?= base_url() . 'customer-settings'; ?>"><span class="dropdown-icon feather-icon"><i data-feather="settings"></i></span><span>Settings</span></a>
								</div>
							</div>
						</li>
					</ul>
				</div>
				<!-- /End Nav -->
			</div>
		</nav>
		<!-- /Top Navbar -->

		<marquee behavior="" 	></marquee>