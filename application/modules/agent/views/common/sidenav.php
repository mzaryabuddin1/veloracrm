		<style>
	    .navbar-brand img:first-child {
            max-width: 125px;
        }
        .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav > .nav-item.active > .nav-link {
            background: #2453d6;
        }
        .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav .nav-item.active > .snt {
            color: #2453d6 !important;
        }
	</style>
		<!-- Vertical Nav -->
		<div class="hk-menu">
			<!-- Brand -->
			<div class="menu-header">
				<span>
					<a class="navbar-brand" href="#">
						 <img class="brand-img img-fluid" src="<?= base_url() ?>assets/img/brand/logo.png" alt="brand" /> 
						 
						 
						<img class="brand-img img-fluid d-none" src="<?= base_url() . "uploads/profile_picture/" . $_SESSION['agent_logo'] ?>" alt="brand" />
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
							<li class="nav-item <?= ($pagetab == 'Dashboard' ? 'active' : ''); ?>">
								<a class=" nav-link" href="<?= base_url() . 'agent-dashboard'; ?>">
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
												<a class="nav-link snt" href="<?= base_url() . 'agent-leads-view'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Task' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_tasks">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-heart" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
												<path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4"></path>
												<path d="M16 3v4"></path>
												<path d="M8 3v4"></path>
												<path d="M4 11h16"></path>
												<path d="M18 22l3.35 -3.284a2.143 2.143 0 0 0 .005 -3.071a2.242 2.242 0 0 0 -3.129 -.006l-.224 .22l-.223 -.22a2.242 2.242 0 0 0 -3.128 -.006a2.143 2.143 0 0 0 -.006 3.071l3.355 3.296z"></path>
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Task</span>
								</a>
								<ul id="dash_tasks" class="nav flex-column  <?= ($pagetab == 'Task' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'ADD_TASK' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'agent-add-task-view'; ?>"><span class="nav-link-text">Add task</span></a>
											</li>
										</ul>
									</li>
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Calendar' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'agent-calender-view'; ?>"><span class="nav-link-text">Calendar</span></a>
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
												<a class="nav-link snt" href="<?= base_url() . 'agent-email-template-manage'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Buy' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_buy">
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
									<span class="nav-link-text">Email Setup</span>
								</a>
								<ul id="dash_buy" class="nav flex-column  <?= ($pagetab == 'Buy' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Email Connection' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'agent-connect-email'; ?>"><span class="nav-link-text">Connect Email</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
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