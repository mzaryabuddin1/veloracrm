<?php
// Paid-only (Twilio) items link to the plan screen and show a lock for trial accounts.
$isPaid = isset($_SESSION['customer_plan']) && $_SESSION['customer_plan'] === 'paid';
$paidHref = function ($route) use ($isPaid) { return base_url() . ($isPaid ? $route : 'customer-plan?feature=paid'); };
$lock = $isPaid ? '' : ' <i class="bi bi-lock-fill text-muted" title="Paid plans only"></i>';
?>
		<style>
			.hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav>.nav-item.active>.nav-link {
				background: #2453d6;
			}

			.hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav .nav-item.active>.snt {
				color: #2453d6 !important;
			}

			.navbar-brand img:first-child {
				max-width: 125px;
			}

			.nav-link-text {
				text-wrap: balance;
			}
		</style>
		<!-- Vertical Nav -->
		<div class="hk-menu">
			<!-- Brand -->
			<div class="menu-header">
				<span>
					<a class="navbar-brand" href="#">
						<img class="brand-img img-fluid" src="<?= base_url() ?>assets/img/brand/logo.png" alt="brand" />
						<img class="brand-img img-fluid d-none" src="<?= base_url() . "uploads/profile_picture/" . $_SESSION['customer_logo'] ?>" alt="brand" />
					</a>
					<!-- <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle">
						<span class="icon">
							<span class="svg-icon fs-5">
								<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-bar-to-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
									<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
									<line x1="10" y1="12" x2="20" y2="12"></line>
									<line x1="10" y1="12" x2="14" y2="16"></line>
									<line x1="10" y1="12" x2="14" y2="8"></line>
									<line x1="4" y1="4" x2="4" y2="20"></line>
								</svg>
							</span>
						</span>
					</button> -->
				</span>
			</div>
			<!-- /Brand -->
			<!-- Main Menu -->
			<div data-simplebar class="nicescroll-bar">
				<div class="menu-content-wrap">
					<div class="menu-group">
						<ul class="navbar-nav flex-column">
							<li class="nav-item <?= ($pagetab == 'Dashboard' ? 'active' : ''); ?>" ">
								<a class=" nav-link" href="<?= base_url() . 'customer-dashboard'; ?>">
								<span class="nav-icon-wrap">
									<span class="svg-icon">
										<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-template" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
											<path stroke="none" d="M0 0h24v24H0z" fill="none" />
											<rect x="4" y="4" width="16" height="4" rx="1" />
											<rect x="4" y="12" width="6" height="8" rx="1" />
											<line x1="14" y1="12" x2="20" y2="12" />
											<line x1="14" y1="16" x2="20" y2="16" />
											<line x1="14" y1="20" x2="20" y2="20" />
										</svg>
									</span>
								</span>
								<span class="nav-link-text">Dashboard</span>
								<span class="badge badge-sm badge-soft-pink ms-auto d-none">Hot</span>
								</a>
							</li>
						</ul>
					</div>
					<div class="menu-gap"></div>
					<div class="menu-group">
						<div class="nav-header">
							<span>Forms</span>
						</div>
						<ul class="navbar-nav flex-column">
							<li class="nav-item <?= ($pagetab == 'Users' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_staff">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none" />
												<circle cx="9" cy="7" r="4" />
												<path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
												<path d="M16 11h6m-3 -3v6" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Users</span>
								</a>
								<ul id="dash_staff" class="nav flex-column  <?= ($pagetab == 'Users' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Admins' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-admins'; ?>"><span class="nav-link-text">Admins</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Agents' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-agents'; ?>"><span class="nav-link-text">Agents</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Project' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_project">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building-community" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
												<path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8"></path>
												<path d="M13 7l0 .01"></path>
												<path d="M17 7l0 .01"></path>
												<path d="M17 11l0 .01"></path>
												<path d="M17 15l0 .01"></path>
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Projects</span>
								</a>
								<ul id="dash_project" class="nav flex-column  <?= ($pagetab == 'Project' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Project Management' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-project-manage'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Leads' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_leads">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-notebook" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
												<path d="M6 4h11a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-11a1 1 0 0 1 -1 -1v-14a1 1 0 0 1 1 -1m3 0v18"></path>
												<line x1="13" y1="8" x2="15" y2="8"></line>
												<line x1="13" y1="12" x2="15" y2="12"></line>
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Leads</span>
								</a>
								<ul id="dash_leads" class="nav flex-column  <?= ($pagetab == 'Leads' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Management' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-leads-manage'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Assign' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-leads-assign'; ?>"><span class="nav-link-text">Assign Leads</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Re Assign' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-leads-reassign'; ?>"><span class="nav-link-text">Re-Assign Leads</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'SMS Logs' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-leads-sms-log'; ?>"><span class="nav-link-text">SMS Log</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Email Logs' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-leads-email-log'; ?>"><span class="nav-link-text">Email Log</span></a>
											</li>
											<!-- <li class="nav-item <?= ($pagename == 'Call Logs' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-leads-call-log'; ?>"><span class="nav-link-text">Call Log</span></a>
											</li> -->
											<li class="nav-item <?= ($pagename == 'Twilio Call Logs' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= $paidHref('customer-twilio-call-log') ?>"><span class="nav-link-text">Call Recordings<?= $lock ?></span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Twilio Message Logs' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= $paidHref('customer-twilio-message-log') ?>"><span class="nav-link-text">Incoming Message Log<?= $lock ?></span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Customer Reporting' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-reporting'; ?>"></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<!--External Leads -->
							<?php if ($_SESSION['customer_project'] == $_SESSION['customer_id']) : ?>
							<li class="nav-item <?= ($pagetab == 'External Leads' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_external_leads_setup">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plugin" viewBox="0 0 16 16">
												<path fill-rule="evenodd" d="M1 8a7 7 0 1 1 2.898 5.673c-.167-.121-.216-.406-.002-.62l1.8-1.8a3.5 3.5 0 0 0 4.572-.328l1.414-1.415a.5.5 0 0 0 0-.707l-.707-.707 1.559-1.563a.5.5 0 1 0-.708-.706l-1.559 1.562-1.414-1.414 1.56-1.562a.5.5 0 1 0-.707-.706l-1.56 1.56-.707-.706a.5.5 0 0 0-.707 0L5.318 5.975a3.5 3.5 0 0 0-.328 4.571l-1.8 1.8c-.58.58-.62 1.6.121 2.137A8 8 0 1 0 0 8a.5.5 0 0 0 1 0" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">External Leads</span>
								</a>
								<ul id="dash_external_leads_setup" class="nav flex-column  <?= ($pagetab == 'External Leads' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Setup' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-external-lead-setup'; ?>"><span class="nav-link-text">Setup</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<?php endif ?>
							<!--External Leads -->
							<li class="nav-item <?= ($pagetab == 'Tasks' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_tasks">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-stats" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
												<path d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4"></path>
												<path d="M18 14v4h4"></path>
												<path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path>
												<path d="M15 3v4"></path>
												<path d="M7 3v4"></path>
												<path d="M3 11h16"></path>
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Tasks</span>
								</a>
								<ul id="dash_tasks" class="nav flex-column  <?= ($pagetab == 'Tasks' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Tasks Management' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-tasks-manage'; ?>"><span class="nav-link-text">Agents</span></a>
											</li>
										</ul>
									</li>
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Tasks Management Admins' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-tasks-manage-admins'; ?>"><span class="nav-link-text">Admins</span></a>
											</li>
										</ul>
									</li>
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Calendar' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-calander-manage'; ?>"><span class="nav-link-text">Calendar</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item d-none <?= ($pagetab == 'Property' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_property">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-home-infinity" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#2c3e50" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none" />
												<path d="M19 14v-2h2l-9 -9l-9 9h2v7a2 2 0 0 0 2 2h2.5" />
												<path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 1.75 1.032" />
												<path d="M15.536 17.586a2.123 2.123 0 0 0 -2.929 0a1.951 1.951 0 0 0 0 2.828c.809 .781 2.12 .781 2.929 0c.809 -.781 -.805 .778 0 0l1.46 -1.41l1.46 -1.419" />
												<path d="M15.54 17.582l1.46 1.42l1.46 1.41c.809 .78 -.805 -.779 0 0s2.12 .781 2.929 0a1.951 1.951 0 0 0 0 -2.828a2.123 2.123 0 0 0 -2.929 0" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Property</span>
								</a>
								<ul id="dash_property" class="nav flex-column  <?= ($pagetab == 'Property' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Property Management' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-property-manage'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Template' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_template">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail-forward" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#2c3e50" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none" />
												<path d="M12 18h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v7.5" />
												<path d="M3 6l9 6l9 -6" />
												<path d="M15 18h6" />
												<path d="M18 15l3 3l-3 3" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Email Template</span>
								</a>
								<ul id="dash_template" class="nav flex-column  <?= ($pagetab == 'Template' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Email Template Management' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-email-template-manage'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>

							<li class="nav-item <?= ($pagetab == 'Buy' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_buy">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-dollar" viewBox="0 0 16 16">
												<path d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.086z" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Phone and Email Setup</span>
								</a>
								<ul id="dash_buy" class="nav flex-column  <?= ($pagetab == 'Buy' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item  ">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Contact Number Management' ? 'active' : ''); ?>">
												<?php if ($isPaid && !empty($_SESSION['customer_phone'])) : ?>
													<a class="nav-link snt" href="javascript:void(0)"><span class="nav-link-text text-success">Number: <?= html_escape($_SESSION['customer_phone']) ?></span></a>
												<?php else : ?>
													<a class="nav-link snt" href="<?= $paidHref('customer-contact-number-manage') ?>"><span class="nav-link-text">Phone Number<?= $lock ?></span></a>
												<?php endif; ?>
											</li>
										</ul>
									</li>
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Email Connection' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-connect-email'; ?>"><span class="nav-link-text">Connect Email</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Plan' ? 'active' : ''); ?>">
								<a class="nav-link" href="<?= base_url() . 'customer-plan'; ?>">
									<span class="nav-icon-wrap"><span class="svg-icon"><i class="bi bi-gem"></i></span></span>
									<span class="nav-link-text">Plan
										<?php if (isset($_SESSION['customer_plan']) && $_SESSION['customer_plan'] === 'trial') : ?>
											<span class="badge badge-sm bg-primary ms-1"><?= (int) $_SESSION['customer_plan_days_left'] ?>d left</span>
										<?php endif; ?>
									</span>
								</a>
							</li>
							<!--faq -->
							<li class="nav-item <?= ($pagetab == 'Help' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_help">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path fill-rule="evenodd" clip-rule="evenodd" d="M10.661 7.86213C10.4142 8.04749 10.25 8.31328 10.25 8.75C10.25 9.30228 9.80229 9.75 9.25 9.75C8.69772 9.75 8.25 9.30228 8.25 8.75C8.25 7.68672 8.70818 6.82751 9.46005 6.26288C10.1787 5.72317 11.0967 5.5 12 5.5C13.0779 5.5 13.987 5.82418 14.6436 6.44499C15.2951 7.06101 15.6046 7.88116 15.6531 8.7005C15.7483 10.3042 14.864 12.0687 13.2461 12.9932C13.099 13.0773 13.008 13.1462 12.9529 13.1958C13.0783 13.5886 12.9509 14.0345 12.6034 14.2974C12.163 14.6307 11.5359 14.5438 11.2026 14.1034C11.2026 14.1034 11.2031 14.1041 11.2016 14.1021L11.2005 14.1007C10.9606 13.778 10.865 13.355 10.9137 12.9585C10.9974 12.277 11.4727 11.7031 12.2539 11.2568C13.2157 10.7071 13.7065 9.65911 13.6567 8.8189C13.6328 8.41625 13.4898 8.10656 13.2695 7.89822C13.0542 7.69468 12.6721 7.5 12 7.5C11.3981 7.5 10.9411 7.65183 10.661 7.86213Z" fill="#000000" />
												<path d="M12 18.5C12.8284 18.5 13.5 17.8284 13.5 17C13.5 16.1716 12.8284 15.5 12 15.5C11.1716 15.5 10.5 16.1716 10.5 17C10.5 17.8284 11.1716 18.5 12 18.5Z" fill="#000000" />
												<path fill-rule="evenodd" clip-rule="evenodd" d="M1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12C23 18.0751 18.0751 23 12 23C5.92487 23 1 18.0751 1 12ZM12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3Z" fill="#000000" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Help</span>
								</a>
								<ul id="dash_help" class="nav flex-column  <?= ($pagetab == 'Help' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'customer faq' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'customer-faq'; ?>"><span class="nav-link-text">FAQs</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<!--faq -->


						</ul>
					</div>



									</div>
			</div>
			<div class="sidebar-credit"><?= maker_credit() ?></div>
			<style>
				.hk-menu .sidebar-credit { position: absolute; left: 0; right: 0; bottom: 0; padding: 10px 20px; font-size: 12px; color: #6b7385; background: #fff; border-top: 1px solid #eef1f7; }
				.hk-menu .sidebar-credit a { color: #2453d6; font-weight: 600; text-decoration: none; }
				.hk-menu .nicescroll-bar { padding-bottom: 44px; }
			</style>
			<!-- /Main Menu -->
		</div>
		<div id="hk_menu_backdrop" class="hk-menu-backdrop"></div>
		<!-- /Vertical Nav -->