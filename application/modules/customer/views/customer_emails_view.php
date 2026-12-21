<?php
$pagetab = 'Emails';
$pagename = 'Emails';


// $hostname = 'imap.liveasoft.com';
// $username = 'noreply@liveasoft.com';
// $password = 'jprmQi;dSW%&';



// // Connect to the IMAP server
// $mailbox = imap_open('{'.$hostname.':993/imap/ssl}INBOX', $username, $password) or die('Cannot connect to mailbox: ' . imap_last_error());

// // Get the number of messages in the inbox
// $numMessages = imap_num_msg($mailbox);

// print_r($numMessages);

// exit;
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

<!-- Main Content -->
<div class="hk-pg-wrapper pb-0">
	<!-- Page Body -->
	<div class="hk-pg-body py-0">
		<div class="emailapp-wrap">
			<nav class="emailapp-sidebar">
				<div data-simplebar class="nicescroll-bar">
					<div class="menu-content-wrap">
						<button type="button" class="btn btn-primary btn-rounded btn-block mb-4 show-compose-popup" id="show_compose_popup">
							Compose email
						</button>
						<div class="menu-group">
							<ul class="nav nav-light navbar-nav flex-column">
								<li class="nav-item active">
									<a class="nav-link" href="javascript:void(0);">
										<span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="inbox"></i></span></span>
										<span class="nav-link-text">Inbox</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="javascript:void(0);">
										<span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="star"></i></span></span>
										<span class="nav-link-text">Important</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="javascript:void(0);">
										<span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="send"></i></span></span>
										<span class="nav-link-text">Sent</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="javascript:void(0);">
										<span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="archive"></i></span></span>
										<span class="nav-link-text">Archive</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="javascript:void(0);">
										<span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="edit"></i></span></span>
										<span class="nav-link-text">Draft</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="javascript:void(0);">
										<span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="trash-2"></i></span></span>
										<span class="nav-link-text">Trash</span>
									</a>
								</li>
							</ul>
						</div>
						<div class="separator separator-light"></div>
						<div class="d-flex align-items-center justify-content-between mb-2">
							<div class="title-sm text-primary mb-0">Categories</div>
							<a href="#" class="btn btn-xs btn-icon btn-rounded btn-light" data-bs-toggle="modal" data-bs-target="#add_new_cat"><span class="icon" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Add Category"><span class="feather-icon"><i data-feather="plus"></i></span></span></a>
						</div>
						<div class="menu-group">
							<ul class="nav nav-light navbar-nav flex-column">
								<li class="nav-item">
									<a class="nav-link" href="#">
										<span class="badge badge-primary badge-indicator badge-indicator-lg me-2"></span>
										<span class="nav-link-text">Team</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="#">
										<span class="badge badge-success badge-indicator badge-indicator-lg me-2"></span>
										<span class="nav-link-text">Support</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="#">
										<span class="badge badge-orange badge-indicator badge-indicator-lg me-2"></span>
										<span class="nav-link-text">Updates</span>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="#">
										<span class="badge badge-pink badge-indicator badge-indicator-lg me-2"></span>
										<span class="nav-link-text">Primary</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<!--Sidebar Fixnav-->
				<div class="emailapp-fixednav">
					<div class="hk-toolbar">
						<ul class="nav nav-light">
							<li class="nav-item nav-link">
								<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Settings" href="#"><span class="icon"><span class="feather-icon"><i data-feather="settings"></i></span></span></a>
							</li>
							<li class="nav-item nav-link">
								<a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Archive"><span class="icon"><span class="feather-icon"><i data-feather="archive"></i></span></span></a>
							</li>
							<li class="nav-item nav-link">
								<a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Help"><span class="icon"><span class="feather-icon"><i data-feather="book"></i></span></span></a>
							</li>
						</ul>
					</div>
				</div>
				<!--/ Sidebar Fixnav-->
			</nav>
			<div class="emailapp-content">
				<div class="emailapp-aside">
					<header class="aside-header">
						<a class="emailapp-title dropdown-toggle link-dark" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
							<h1>Inbox</h1>
						</a>
						<div class="dropdown-menu">
							<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="inbox"></i></span><span>Inbox</span></a>
							<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="send"></i></span><span>Sent</span></a>
							<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="archive"></i></span><span>Archive</span></a>
							<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="edit"></i></span><span>Draft</span></a>
							<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="trash-2"></i></span><span>Trash</span></a>
						</div>
						<div class="d-flex">
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover me-0" href="#"><span class="icon"><span class="feather-icon"><i data-feather="refresh-cw"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover dropdown-toggle no-caret" href="#" data-bs-toggle="dropdown"><span class="icon"><span class="feather-icon"><i data-feather="settings"></i></span></span></a>
							<div class="dropdown-menu dropdown-menu-end">
								<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="mail"></i></span><span>Show unread messages</span></a>
								<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="star"></i></span><span>Show Starred Messages</span></a>
								<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="calendar"></i></span><span>Sort by Date</span></a>
								<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="layout"></i></span><span>Sort by Category</span></a>
								<a class="dropdown-item" href="#"><span class="feather-icon dropdown-icon"><i data-feather="check"></i></span><span>Mark all as read</span></a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="#">Settings</a>
								<a class="dropdown-item" href="#">Help</a>
								<a class="dropdown-item" href="#">Report a problem </a>
							</div>
							<a href="#" class="btn btn-icon btn-rounded show-compose-popup btn-primary"><span class="icon"><span class="feather-icon"><i data-feather="edit"></i></span></span></a>
						</div>
						<div class="hk-sidebar-togglable"></div>
					</header>
					<div data-simplebar class="aside-body">
						<form class="aside-search" role="search">
							<input type="text" class="form-control" placeholder="Search inbox">
						</form>
						<ul class="email-list list-group list-group-flush">
							<li class="list-group-item">
								<div class="media">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-rounded">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</div>
										<span class="badge badge-primary badge-indicator badge-indicator-nobdr"></span>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Morgan Freeman</div>
												<div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">9:30 AM</div>
												</div>
											</div>
											<div class="email-subject">Creation timelines for our forth</div>
											<div class="email-text">
												<p>Abilities or he perfectly pretended so strangers be exquisite. Oh to anothe.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media read-email">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-rounded">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</div>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Huma Therman</div>
												<span class="badge badge-warning badge-sm badge-pill">updates</span>
												<div>
													<span class="email-star"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">7:51 AM</div>
												</div>
											</div>
											<div class="email-subject">Proposal for 3rd quarter.</div>
											<div class="email-text">
												<p>Excellent so to no sincerity smallness. Removal request delight if on he we can grow together.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media read-email active-user">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-soft-success avatar-rounded">
											<span class="initial-wrap">C</span>
										</div>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Charlie Chaplin</div>
												<div>
													<span class="email-star"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">Yesterday</div>
												</div>
											</div>
											<div class="email-subject">Built a robust platform for jampack.</div>
											<div class="email-text">
												<p>So how did the classical latin become so insensive about things tiy do things you change in the world that is insane.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-rounded">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</div>
										<span class="badge badge-primary badge-indicator badge-indicator-nobdr"></span>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Winston Churchil</div>
												<div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">3 Mar</div>
												</div>
											</div>
											<div class="email-subject">Transactions in your account for.</div>
											<div class="email-text">
												<p>Letter wooded direct two men indeed income sister. Impression up admiration he by partiality is.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media read-email">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-rounded">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</div>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Jaquiline Joker</div><span class="badge badge-primary badge-sm badge-pill">Team</span>
												<div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">3 Mar</div>
												</div>
											</div>
											<div class="email-subject">Launching jampack beta version</div>
											<div class="email-text">
												<p>Instantly immediate his saw one day perceived. Old blushes respect but offices hearted minutes effects.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media read-email">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-rounded">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</div>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Tom Cruz</div><span class="badge badge-success badge-sm badge-pill">support</span>
												<div>
													<span class="email-star"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">28 Feb</div>
												</div>
											</div>
											<div class="email-subject">Charges and brokerage plans issue.</div>
											<div class="email-text">
												<p>Son read such next see the rest two. Was use extent old entire sus. Curiosity remaining own see repulsive.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-soft-danger avatar-rounded">
											<span class="initial-wrap">D</span>
										</div>
										<span class="badge badge-primary badge-indicator badge-indicator-nobdr"></span>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Danial Craig</div>
												<div>
													<span class="email-star"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">25 Feb</div>
												</div>
											</div>
											<div class="email-subject">Invoice for design services.</div>
											<div class="email-text">
												<p>Supposing exquisite daughters eagerness why repulsive for. Praise turned it lovers be warmly by.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media read-email">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-rounded">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</div>
										<span class="badge badge-primary badge-indicator badge-indicator-nobdr"></span>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Katherine Jones</div>
												<div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">22 Feb</div>
												</div>
											</div>
											<div class="email-subject">Welcome to Jampack team.</div>
											<div class="email-text">
												<p>Incommode our not one ourselves residence. Shall there whose those stand she end.</p>
											</div>
										</div>

									</div>
								</div>
							</li>
							<li class="list-group-item">
								<div class="media read-email">
									<div class="media-head">
										<div class="avatar avatar-sm avatar-success avatar-rounded">
											<span class="initial-wrap">H</span>
										</div>
									</div>
									<div class="media-body">
										<div>
											<div>
												<div class="email-head">Hencework</div>
												<div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<div class="email-time">30 Jan</div>
												</div>
											</div>
											<div class="email-subject">Dear Danial, regarding reversal of.</div>
											<div class="email-text">
												<p>So unaffected partiality indulgence dispatched to of celebrated remarkably. Unfeeling are had allowance..</p>
											</div>
										</div>

									</div>
								</div>
							</li>
						</ul>
					</div>
				</div>
				<div class="emailapp-single-email">
					<header class="email-header">
						<a id="back_email_list" class="btn btn-sm btn-icon btn-flush-dark btn-rounded flush-soft-hover back-user-list" href="#">
							<span class="icon"><span class="feather-icon"><i data-feather="chevron-left"></i></span></span>
						</a>
						<div class="email-options-wrap">
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover d-xl-inline-block d-none" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Add flag"><span class="icon"><span class="feather-icon"><i data-feather="flag"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Archive"><span class="icon"><span class="feather-icon"><i data-feather="archive"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover d-xl-inline-block d-none" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Folder"><span class="icon"><span class="feather-icon"><i data-feather="folder"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover d-xl-inline-block d-none" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Snooze"><span class="icon"><span class="feather-icon"><i data-feather="clock"></i></span></span></a>
							<div class="v-separator"></div>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover ms-0" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Print"><span class="icon"><span class="feather-icon"><i data-feather="printer"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Delete"><span class="icon"><span class="feather-icon"><i data-feather="trash-2"></i></span></span></a>
						</div>
						<div class="email-options-wrap">
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover dropdown-toggle no-caret d-xl-inline-block d-none" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Previous"><span class="icon"><span class="feather-icon"><i data-feather="chevron-left"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover emailapp-info-toggle d-xl-inline-block d-none" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Next"><span class="icon"><span class="feather-icon"><i data-feather="chevron-right"></i></span></span></a>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover dropdown-toggle no-caret" href="#" data-bs-toggle="dropdown"><span class="icon"><span class="feather-icon"><i data-feather="more-vertical"></i></span></span></a>
							<div class="dropdown-menu dropdown-menu-right">
								<a class="dropdown-item" href="#">Mark as read</a>
								<a class="dropdown-item" href="#">Mark as important</a>
								<a class="dropdown-item" href="#">Mute</a>
								<a class="dropdown-item" href="#">Delete</a>
								<a class="dropdown-item" href="#">Block Contact</a>
							</div>
							<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover hk-navbar-togglable" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Collapse">
								<span class="icon">
									<span class="feather-icon"><i data-feather="chevron-up"></i></span>
									<span class="feather-icon d-none"><i data-feather="chevron-down"></i></span>
								</span>
							</a>
						</div>
					</header>
					<div class="email-body">
						<div data-simplebar class="nicescroll-bar">
							<div class="single-email-subject">
								<div>
									<h4 class="fw-light">Update available for your purchased item.</h4><span class="badge badge-orange badge-sm badge-pill flex-shrink-0 ms-3">updates</span>
								</div>
								<div class="email-options-wrap">
									<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Print"><span class="icon"><span class="feather-icon"><i data-feather="printer"></i></span></span></a>
									<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Reply"><span class="icon"><span class="feather-icon"><i data-feather="corner-up-left"></i></span></span></a>
									<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Forward"><span class="icon"><span class="feather-icon"><i data-feather="arrow-right"></i></span></span></a>
								</div>
							</div>
							<div id="accordionSimpleExample" class="accordion accordion-simple single-email-thread">
								<div class="accordion-item">
									<div id="simple-headingOne" class="accordion-header">
										<div>
											<div class="email-head">
												<div data-bs-toggle="collapse" data-bs-target="#simple-collapseOne" role="button" aria-expanded="false"></div>
												<div class="media">
													<div class="media-head">
														<div class="avatar d-8">
															<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img rounded-circle">
														</div>
													</div>
													<div class="media-body">
														<div>Morgan Freeman</div>
														<div class="fs-7">
															<span>to</span>
															<div class="mail-desc-dropdown">
																<a href="#" class="dropdown-toggle link-dark" data-bs-toggle="dropdown">me</a>
																<div class="dropdown-menu">
																	<div>
																		<span>from :</span><span>Morgan <span>&lt;morganfreeman@jampack.com&gt;</span></span>
																	</div>
																	<div>
																		<span>to :</span><span>Hencework <span>&lt;contact@hencework.com&gt;</span></span>
																	</div>
																	<div>
																		<span>date :</span><span>Dec 30, 4:22 PM</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="email-head-action">
													<div class="email-time">Dec 30, 4:22 PM</div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-sm" href="#"><span class="icon"><span class="feather-icon"><i data-feather="corner-up-left"></i></span></span></a>
													<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-sm dropdown-toggle no-caret" href="#" data-bs-toggle="dropdown"><span class="icon"><span class="feather-icon"><i data-feather="more-vertical"></i></span></span></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#">Forward</a>
														<a class="dropdown-item" href="#">Delete</a>
														<a class="dropdown-item" href="#">Report Spam</a>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div id="simple-collapseOne" class="accordion-collapse collapse">
										<div class="accordion-body">
											<p>Hi Hencework,</p>
											<p>We'd like to let you know that an update to your item Jampack - Admin Template by hencework is now available in your Downloads page.</p>
											<p>Remember: you need to be logged in to download the update.</p>
											<p class="mt-3 mb-4">You may manage notifications for your items from <a href="#"><u>your downloads.</u></a></p>
											<p>Regards,<br>Envato Team</p>
											<img class="d-block mt-2 mb-3" src="<?= base_url().'assets/' ?>dist/img/signature-1.png" alt="signature" />
											<div class="separator separator-light"></div>
											<div class="text-end">
												<a href="#" class="link-theme fs-7"><u>Download All</u></a>
											</div>
											<div class="email-attachment-wrap">
												<div class="attachment-box">
													<div>
														<div class="media">
															<div class="avatar avatar-icon avatar-sm avatar-blue">
																<span class="initial-wrap fs-3">
																	<i class="ri-file-excel-2-fill"></i>
																</span>
															</div>
															<div class="media-body">
																<p class="file-name">Website_content.xls</p>
																<p class="file-size">2,635 KB</p>
															</div>
														</div>
														<div class="file-overlay">
															<button class="btn btn-sm btn-icon btn-rounded btn-primary"><span class="icon"><i data-feather="arrow-down"></i></span></button>
														</div>
													</div>
												</div>
												<div class="attachment-box">
													<div>
														<div class="media">
															<div class="avatar avatar-icon avatar-sm avatar-warning">
																<span class="initial-wrap fs-3">
																	<i class="ri-file-zip-fill"></i>
																</span>
															</div>
															<div class="media-body">
																<p class="file-name">themeforest-pack.zip</p>
																<p class="file-size">2.45 GB</p>
															</div>
														</div>
														<div class="file-overlay">
															<button class="btn btn-sm btn-icon btn-rounded btn-primary"><span class="icon"><i data-feather="arrow-down"></i></span></button>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="accordion-item">
									<div id="simple-headingTwo" class="accordion-header">
										<div>
											<div class="email-head">
												<div data-bs-toggle="collapse" data-bs-target="#simple-collapseTwo" role="button" aria-expanded="true"></div>
												<div class="media">
													<div class="media-head">
														<div class="avatar d-8">
															<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img rounded-circle">
														</div>
													</div>
													<div class="media-body">
														<div>Morgan Freeman</div>
														<div class="fs-7">
															<span>to</span>
															<div class="mail-desc-dropdown">
																<a href="#" class="dropdown-toggle link-dark" data-bs-toggle="dropdown">me</a>
																<div class="dropdown-menu">
																	<div>
																		<span>from :</span><span>Morgan <span>&lt;morganfreeman@jampack.com&gt;</span></span>
																	</div>
																	<div>
																		<span>to :</span><span>Hencework <span>&lt;contact@hencework.com&gt;</span></span>
																	</div>
																	<div>
																		<span>date :</span><span>Jan 1, 9:30 AM</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>

												<div class="email-head-action">
													<div class="email-time">Jan 1, 9:30 AM</div>
													<span class="email-star marked"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-sm" href="#"><span class="icon"><span class="feather-icon"><i data-feather="corner-up-left"></i></span></span></a>
													<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-sm dropdown-toggle no-caret" href="#" data-bs-toggle="dropdown"><span class="icon"><span class="feather-icon"><i data-feather="more-vertical"></i></span></span></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#">Forward</a>
														<a class="dropdown-item" href="#">Delete</a>
														<a class="dropdown-item" href="#">Report Spam</a>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div id="simple-collapseTwo" class="collapse show">
										<div class="accordion-body">
											<p>Hello I have purchased the admin template, Please help me to install and host it. I want the site to function properly. Remember: you need to be logged in to download the update.</p>
											<p class="mb-4">Remember: you need to be logged in to download the update.</p>
											<p>Regards,<br>Envato Team</p>
											<img class="d-block mt-2 mb-3" src="<?= base_url().'assets/' ?>dist/img/signature-1.png" alt="signature" />
										</div>
									</div>
								</div>
								<div class="accordion-item">
									<div id="simple-headingThree" class="accordion-header">
										<div>
											<div class="email-head">
												<div data-bs-toggle="collapse" data-bs-target="#simple-collapseThree" role="button" aria-expanded="true"></div>
												<div class="media">
													<div class="media-head">
														<div class="avatar d-8">
															<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img rounded-circle">
														</div>
													</div>
													<div class="media-body">
														<div>Admin</div>
														<div class="fs-7">
															<span>to</span>
															<div class="mail-desc-dropdown">
																<a href="#" class="dropdown-toggle link-dark" data-bs-toggle="dropdown">Morgan</a>
																<div class="dropdown-menu">
																	<div>
																		<span>from :</span><span>Admin <span>&lt;admin@jampack.com&gt;</span></span>
																	</div>
																	<div>
																		<span>to :</span><span>Morgan <span>&lt;morganfreeman@jampack.com&gt;</span></span>
																	</div>
																	<div>
																		<span>date :</span><span>Jan 2, 10:21 AM</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>

												<div class="email-head-action">
													<div class="email-time">Jan 2, 10:21 AM</div>
													<span class="email-star"><span class="feather-icon"><i data-feather="star"></i></span></span>
													<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-sm" href="#"><span class="icon"><span class="feather-icon"><i data-feather="corner-up-left"></i></span></span></a>
													<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover btn-sm dropdown-toggle no-caret" href="#" data-bs-toggle="dropdown"><span class="icon"><span class="feather-icon"><i data-feather="more-vertical"></i></span></span></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#">Forward</a>
														<a class="dropdown-item" href="#">Delete</a>
														<a class="dropdown-item" href="#">Report Spam</a>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div id="simple-collapseThree" class="collapse show">
										<div class="accordion-body">
											<p>Hello,</p>
											<p>Could you please specify the pages, where you are getting the error?</p>
											<div class="my-5">
												<button class="btn btn-outline-light me-2" data-bs-toggle="collapse" data-bs-target="#compose_email" aria-expanded="false"><span><span class="icon"><span class="feather-icon"><i data-feather="corner-up-left"></i></span></span><span>Reply</span></span></button>
												<button class="btn btn-outline-light" data-bs-toggle="collapse" data-bs-target="#compose_email" aria-expanded="false"><span><span class="icon"><span class="feather-icon"><i data-feather="arrow-right"></i></span></span><span>Forward</span></span></button>
											</div>
											<!-- Compose email -->
											<div id="compose_email" class="collapse mt-7">
												<div class="d-flex">
													<div class="media">
														<div class="media-head me-3">
															<div class="avatar avatar-icon avatar-soft-light avatar-rounded d-8">
																<span class="initial-wrap">
																	<i class="ri-user-fill"></i>
																</span>
															</div>
														</div>
													</div>
													<form class="card card-shadow w-100">
														<div class="card-body">
															<div class="form-group">
																<div class="d-flex flex-wrap">
																	<div class="chip chip-primary chip-dismissable user-chip mb-2 me-2">
																		<span>
																			<span class="avatar">
																				<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
																			</span>
																			<span class="chip-text">Morgan</span>
																			<button type="button" class="btn-close"></button>
																		</span>
																	</div>
																	<div class="chip chip-primary chip-dismissable user-chip mb-2 me-2">
																		<span>
																			<span class="avatar">
																				<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
																			</span>
																			<span class="chip-text">Charlie</span>
																			<button type="button" class="btn-close"></button>
																		</span>
																	</div>
																	<div class="chip chip-primary chip-dismissable user-chip mb-2 me-2">
																		<span>
																			<span class="avatar">
																				<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
																			</span>
																			<span class="chip-text">Winston</span>
																			<button type="button" class="btn-close"></button>
																		</span>
																	</div>
																	<input type="text" class="form-control border-0 p-0 shadow-none flex-1 mb-2 me-2" placeholder="Add recipients">
																</div>
															</div>
															<div class="form-group">
																<textarea class="form-control" rows="8" placeholder="Enter details"></textarea>
															</div>
															<div class="form-group d-flex justify-content-between mb-0">
																<div>
																	<button class="btn btn-primary me-2" type="submit">Send</button>
																	<button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon" data-bs-toggle="tooltip" data-bs-placement="top" title="Add flag" data-bs-original-title="Add flag"><span class="feather-icon"><i data-feather="paperclip"></i></span></span></button>
																</div>
																<div>
																	<button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon" data-bs-toggle="Save Draft" data-bs-placement="top" title="Save Draft" data-bs-original-title="Save Draft"><span class="feather-icon"><i data-feather="edit"></i></span></span></button>
																	<button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" data-bs-original-title="Delete"><span class="feather-icon"><i data-feather="trash-2"></i></span></span></button>
																</div>
															</div>
														</div>
													</form>
												</div>
											</div>
											<!-- /Compose email -->
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
			<!-- Compose email -->
			<div class="compose-email-popup">
				<div class="d-flex flex-column h-100">
					<header class="d-flex align-items-center justify-content-between">
						<h6 class="text-white mb-0">Compose Email</h6>
						<div class="d-flex">
							<button id="min_compose_popup" class="btn btn-sm btn-icon btn-dark btn-rounded d-lg-block d-none"><span class="icon"><span class="feather-icon"><i data-feather="minus"></i></span></span></button>
							<button id="max_compose_popup" class="btn btn-sm btn-icon btn-dark btn-rounded d-lg-block d-none"><span class="icon"><span class="feather-icon"><i data-feather="maximize-2"></i></span><span class="feather-icon"><i data-feather="minimize-2"></i></span></span></button>
							<button id="close_compose_popup" class="btn btn-sm btn-icon btn-dark btn-rounded"><span class="icon"><span class="feather-icon"><i data-feather="x"></i></span></span></button>
						</div>
					</header>
					<form>
						<div class="form-group">
							<div class="d-flex flex-wrap">
								<div class="chip chip-primary chip-dismissable user-chip mb-2 me-2">
									<span>
										<span class="avatar">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</span>
										<span class="chip-text">Morgan</span>
										<button type="button" class="btn-close"></button>
									</span>
								</div>
								<div class="chip chip-primary chip-dismissable user-chip mb-2 me-2">
									<span>
										<span class="avatar">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</span>
										<span class="chip-text">Charlie</span>
										<button type="button" class="btn-close"></button>
									</span>
								</div>
								<div class="chip chip-primary chip-dismissable user-chip mb-2 me-2">
									<span>
										<span class="avatar">
											<img src="<?= base_url().'assets/' ?>img/velora/default-avatar.svg" alt="user" class="avatar-img">
										</span>
										<span class="chip-text">Winston</span>
										<button type="button" class="btn-close"></button>
									</span>
								</div>
								<input type="text" class="form-control border-0 p-0 shadow-none flex-1 mb-2 me-2" placeholder="Add recipients">
							</div>
						</div>
						<div class="form-group">
							<input type="text" placeholder="Subject" class="form-control">
						</div>
						<div class="form-group">
							<textarea class="form-control"></textarea>
						</div>
					</form>
					<div class="compose-email-footer">
						<div>
							<button class="btn btn-primary me-2" type="submit">Send</button>
							<button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon" data-bs-toggle="tooltip" data-bs-placement="top" title="Add flag" data-bs-original-title="Add flag"><span class="feather-icon"><i data-feather="paperclip"></i></span></span></button>
						</div>
						<div>
							<button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon" data-bs-toggle="Save Draft" data-bs-placement="top" title="Save Draft" data-bs-original-title="Save Draft"><span class="feather-icon"><i data-feather="edit"></i></span></span></button>
							<button class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover"><span class="icon" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" data-bs-original-title="Delete"><span class="feather-icon"><i data-feather="trash-2"></i></span></span></button>
						</div>
					</div>
				</div>
			</div>
			<!-- /Compose email -->

			<!-- Add Category -->
			<div id="add_new_cat" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered modal-sm" role="document">
					<div class="modal-content">
						<div class="modal-body">
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">×</span>
							</button>
							<h6 class="text-uppercase fw-bold mb-3">Add Category</h6>
							<form>
								<div class="row gx-3">
									<div class="col-sm-12">
										<div class="form-group">
											<input class="form-control" type="text" placeholder="Category Name" />
										</div>
									</div>
								</div>
								<button type="button" class="btn btn-primary float-end" data-bs-dismiss="modal">Add</button>
							</form>
						</div>
					</div>
				</div>
			</div>
			<!-- /Add Category -->
		</div>
	</div>
	<!-- /Page Body -->
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>