	<style>
	    .navbar-brand img:first-child {
            max-width: 125px;
        }
        .hk-wrapper[data-layout="vertical"] .hk-menu .menu-header > span .navbar-brand .brand-img:last-child {
             margin-left: 0; 
        }
        .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav > .nav-item.active > .nav-link {
            background: #2453d6;
        }
        .avatar.avatar-primary > .initial-wrap {
            background-color: #2453d6 !important;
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
								<a class=" nav-link" href="<?= base_url() . 'admin-dashboard'; ?>">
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
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_chat">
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
								<ul id="dash_chat" class="nav flex-column  <?= ($pagetab == 'Users' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Admins' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'admin-users'; ?>"><span class="nav-link-text">Admins</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Customers' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'admin-customers'; ?>"><span class="nav-link-text">Customers</span></a>
											</li>
											<li class="nav-item <?= ($pagename == 'Agents' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'admin-agents'; ?>"><span class="nav-link-text">Agents</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
							<li class="nav-item <?= ($pagetab == 'Packages' ? 'active' : ''); ?>">
								<a class="nav-link " href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#dash_packages">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-packages" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#2c3e50" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none" />
												<path d="M7 16.5l-5 -3l5 -3l5 3v5.5l-5 3z" />
												<path d="M2 13.5v5.5l5 3" />
												<path d="M7 16.545l5 -3.03" />
												<path d="M17 16.5l-5 -3l5 -3l5 3v5.5l-5 3z" />
												<path d="M12 19l5 3" />
												<path d="M17 16.5l5 -3" />
												<path d="M12 13.5v-5.5l-5 -3l5 -3l5 3v5.5" />
												<path d="M7 5.03v5.455" />
												<path d="M12 8l5 -3" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Packages</span>
								</a>
								<ul id="dash_packages" class="nav flex-column  <?= ($pagetab == 'Packages' ? '' : 'collapse'); ?>  nav-children">
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Packages' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'admin-packages'; ?>"><span class="nav-link-text">Management</span></a>
											</li>
										</ul>
									</li>
									<li class="nav-item">
										<ul class="nav flex-column">
											<li class="nav-item <?= ($pagename == 'Sales' ? 'active' : ''); ?>">
												<a class="nav-link snt" href="<?= base_url() . 'admin-sales'; ?>"><span class="nav-link-text">Sales</span></a>
											</li>
										</ul>
									</li>
								</ul>
							</li>
						</ul>
					</div>
					<div class="menu-group">
						<ul class="navbar-nav flex-column">
							<li class="nav-item">
								<a class="nav-link" href="<?= base_url() . "customer-login" ?>" target="_blank">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-external-link" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#2c3e50" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none" />
												<path d="M12 6h-6a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-6" />
												<path d="M11 13l9 -9" />
												<path d="M15 4h5v5" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Customer Portal</span>
								</a>
							</li>
						</ul>
					</div>
					<div class="menu-group">
						<ul class="navbar-nav flex-column">
							<li class="nav-item">
								<a class="nav-link" href="<?= base_url() . "agent-login" ?>" target="_blank">
									<span class="nav-icon-wrap">
										<span class="svg-icon">
											<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-external-link" width="44" height="44" viewBox="0 0 24 24" stroke-width="1.5" stroke="#2c3e50" fill="none" stroke-linecap="round" stroke-linejoin="round">
												<path stroke="none" d="M0 0h24v24H0z" fill="none" />
												<path d="M12 6h-6a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-6" />
												<path d="M11 13l9 -9" />
												<path d="M15 4h5v5" />
											</svg>
										</span>
									</span>
									<span class="nav-link-text">Agent Portal</span>
								</a>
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