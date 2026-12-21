<?php
$pagetab = 'Dashboard';

if($_SESSION['customer_demo'] == 1){
	$pagename = 'Days remaining: <span id="countdown"></span>';
}else{
	$pagename = 'Hello ' . $_SESSION['customer_fullname'];
}
// $pagename = 'Dashboard';
$leads_arr = $leads->result_array();
$projects_arr = $projects->result_array();
$today = date('Y-m-d');
$todays_leads = array_filter($leads_arr, function ($lead) use ($today) {
	return substr($lead['created_at'], 0, 10) === $today;
});
$filtered_leads = array_filter($leads_arr, function ($lead) {
	return $lead['log'] !== null;
});
$filtered_leads_un = array_filter($leads_arr, function ($lead) {
	return $lead['log'] == null;
});
$newleads = count($todays_leads);
$assignedleads = count($filtered_leads);
$unassignedleads = count($filtered_leads_un);
if ($leads->num_rows() > 0) {
	$assignedRate = (($assignedleads / $leads->num_rows()) * 100);
	$assignedRate = number_format($assignedRate, 2);
} else {
	$assignedRate = "N/A";
}
$tasks_arr = $tasks->result_array();
$completed_tasks = array_filter($tasks_arr, function ($task) {
	return $task['is_completed'] == 1;
});
$owntask = $owntask;
$owntaskcompleted_tasks = array_filter($owntask, function ($owntask) {
	return $owntask['is_completed'] == 1;
});
$completed_tasks = count($completed_tasks);
$owntaskcompleted_tasks = count($owntaskcompleted_tasks);
if ($tasks->num_rows() > 0) {
	$tasksRate = (($completed_tasks / $tasks->num_rows()) * 100);
	$tasksRate = number_format($tasksRate, 2);
} else {
	$tasksRate = "N/A";
}
$leads_by_year_month = array();
// Initialize the $leads_by_year_month array with 0 counts for all months
$years = range(date('Y', strtotime('first day of this year')), date('Y', strtotime('first day of last year')));
$months = range(1, 12);
foreach ($years as $year) {
	foreach ($months as $month) {
		$leads_by_year_month[$year][$month] = 0;
	}
}
foreach ($leads_arr as $lead) {
	$created_at = $lead['created_at'];
	$date = date_create($created_at);
	$year = date_format($date, 'Y');
	$month = date_format($date, 'n');
	if (!isset($leads_by_year_month[$year])) {
		$leads_by_year_month[$year] = array();
	}
	if (!isset($leads_by_year_month[$year][$month])) {
		$leads_by_year_month[$year][$month] = 0;
	}
	// Increment the count for this month
	$leads_by_year_month[$year][$month]++;
}

// print_r($tasks_arr); exit;

?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
.calenderwrap .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-top .fc-daygrid-day-number {
    background: #2453d6;
    color: #fff !important;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
}
	.filteractive,
	.usertablehead a,
	.usertablewrap .page-item.active .page-link,
	.clickleadbtm {
		background-color: #2453d6 !important;
		box-shadow: none !important;
	}

	.tableusercnt h6,
	#myTable_wrapper tbody td i,
	.clickleadbtm,
	.fc .fc-col-header-cell-cushion,
	.fc .fc-daygrid-day-number,
	.yearlead span select,
	.leadbox a {
		color: #2453d6 !important;
	}

	.recenthead a:hover,
	.usertablehead a:hover,
	.clickleadbtm:hover {
		background-color: #2453d6bd !important;
	}

	#myTable_filter input:focus,
	#myTable_filter input:hover {
		border-color: #2453d6 !important;
	}

	.calenderwrap.fc .fc-button-primary:not(:disabled).fc-button-active,
	.calenderwrap .fc .fc-button-primary:not(:disabled):active {
		background-color: #2453d6 !important;
		border-color: #2453d6 !important;
	}

	.calenderwrap .fc .fc-button-primary {
		background-color: #2453d6 !important;
		border-color: #2453d6 !important;
		color: #fff !important;
	}

    .usertable .btn-group .btn-secondary {
        background: transparent !important;
        border: 1px solid #2453d6 !important;
        color: #2453d6 !important;
        font-size: 15px;
        height: 45px;
        border-radius: 10px !important;
        margin-right: 8px;
    }

	.usertable .btn-group .btn-secondary:hover,
	.usertable .btn-group .btn-secondary:active {
		    background: #2453d6 !important;
    color: #fff !important;
	}

    .usertable .dt-buttons .btn-group:last-child button{
        color: #fff !important;    
        background: #2453d6 !important;
    }
	.usertable .dt-buttons {
		margin-bottom: 20px;
	}

	.calenderwrap .fc .fc-toolbar {
		flex-wrap: wrap;
	}

	.usertablehead {
		flex-wrap: wrap;
		margin-top: 80px;
	}

	.leadcnt i {
		font-size: 25px;
		min-width: 40px;
	    color: #0e8fa6;
        border-radius: 50%;
        box-shadow: 0px 0px 7px 0px #0e8fa6 !important;
        background: transparent !important;
	}

	.fc-button-group button {
		text-transform: capitalize !important;
	}

	.totalleads {
		width: 50px;
		height: 50px;
		padding: 8px;
	    background: transparent;
		border-radius: 7px;
	    box-shadow: 0px 0px 7px 0px #0e8fa6;
        border-radius: 50%;
	}

	.coinicons {
		background-color: #f4694c;
		box-shadow: 0px 0px 7px 0px #f4694c;
		width: 50px;
		height: 50px;
		padding: 10px;
		border-radius: 7px;
	}

	.smssent {
		    background: transparent;
            border-radius: 50%;
            object-fit: contain;
            object-position: center;
            box-shadow: 0px 0px 7px 0px #0e8fa6 !important;
	}

	.progress-bar2 {
		background-color: #26ba73 !important;
	}

	.progress4 {
		background-color: #fde4df !important;
	}

	.progress-bar4 {
		background-color: #f2694d !important;
	}

	.progressec {
		margin: 40px 0px;
		padding: 20px 25px;
		border-radius: 20px;
		background: #fff;
	}

	#agname {
		font-size: 18px;
		font-weight: 600;
		border: 1px solid #ccc;
		border-radius: 5px;
		padding: 7px 12px;
		margin-top: 5px;
	}

	.taskbox label {
		font-size: 15px;
		font-weight: 500;
	}

	.tasksec {
		background: transparent;
	}

	.taskbox {
		background: #fff;
		margin-bottom: 20px;
	}

	#agname:hover {
		border-color: #2453d6;
	}

	.rankbox {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 20px;
		padding: 10px 25px;
		border-radius: 20px;
		margin-bottom: 12px;
		border: 1px solid #0e8fa6;
	}

	.rankboxactive {
		background-color: #0e8fa6;
		color: #fff;
	}

	.rankimg img {
		max-width: 65px;
		border: 2px solid #26bb73;
		border-radius: 50%;
	}

	.rankprog {
		width: 100%;
	}

	.rankimg {
		display: flex;
		align-items: center;
		gap: 20px;
	}

	.progname {
		display: flex;
		justify-content: space-between;
		align-items: center;
	}

	.progname strong {
		display: inline-block;
		font-size: 19px;
		font-weight: 500;
	}

	.progdetails {
		display: flex;
		align-items: center;
		justify-content: space-between;
		max-width: 70%;
		gap: 15px;
		flex-wrap: wrap;
	}

	.rankbox .progress {
		margin: 10px 0px;
		border-radius: 0.5rem;
		height: 0.7rem;
	}

	.rankbox .progress-bar {
		background-color: #26bb73 !important;
		border-radius: 0px 8px 8px 0px;
	}

	.rankval {
		display: flex;
		gap: 10px;
		align-items: center;
		width: 80px;
	}

	.rankval strong {
		font-size: 22px;
	}

	.progdetails p {
		font-size: 16px;
		font-weight: 400;
	}

	.rankval i {
		color: #26bb73;
	}

	.rankimg strong {
		width: 30px;
		font-size: 18px;
	}

	.progname p {
		border: 1px solid #fff;
		border-radius: 50%;
		padding: 4px;
		width: 30px;
		height: 30px;
		text-align: center;
		font-size: 14px;
	}
	.taskbody .row {
        align-items: start;
        margin-top: 0px;
    }
    .taskbox{
        min-height: 400px;
    }

	@media only screen and (max-width: 767px) {
		.usertable .dt-buttons {
    justify-content: center;
    gap: 5px;
        padding: 0px 10px;
}
	}
	@media only screen and (max-width: 580px) {
		.rankbox {
			flex-wrap: wrap;
		}

		.progressec {
			padding: 0;
			background: transparent;
		}

		.tasksec {
			padding: 40px 0px;
		}

		.progdetails {
			max-width: 100%;
		}
	}

	.rangecalenderwrap input {
		min-height: 45px;
		border-color: #2453d6;
		font-weight: 500;
	}

	.rangecalenderwrap {
		position: relative;
		max-width: 510px;
		margin: 0 0 0 auto;
	}

	.rangecalenderwrap i {
		position: absolute;
		top: 6px;
		right: 10px;
		font-size: 22px;
		color: #000;
	}

	.daterangepicker .ranges li.active {
		background-color: #2453d6;
	}

	.daterangepicker td.in-range.active,
	.daterangepicker td.in-range.active:hover {
		background-color: #2453d6;
	}

	.daterangepicker td.in-range {
		background-color: #2453d626;
	}

	.daterangepicker td.active,
	.daterangepicker td.active:hover {
		font-weight: 600;
		background: #2453d6;
	}

	.rangecalenderwrap .form-control:focus,
	.rangecalenderwrap .form-control:hover,
	.rangecalenderwrap .form-select:focus,
	.rangecalenderwrap .wizard>.content>.body input:focus,
	.rangecalenderwrap .dd-handle:focus {
		border-color: #2453d6 !important;
		box-shadow: none !important;
	}

	.daterangepicker {
		border-radius: 10px;
		border-color: #2453d6;
	}

	.btn-primary:disabled {
		background-color: #2453d6;
		border-color: #2453d6;
	}

	.btn-primary,
	div.hopscotch-bubble .hopscotch-bubble-container .hopscotch-actions .hopscotch-nav-button.next {
		background-color: #2453d6 !important;
		border-color: #2453d6 !important;
	}

	.btn-primary:hover {
		background-color: #2453d6b8 !important;
	}

	.daterangepicker th.month {
		background: #2453d694;
		color: #fff;
	}

	.daterangepicker td.active.available:hover,
	.daterangepicker td.active:hover.available:hover {
		background-color: #2453d69c;
	}

	.rangecalenderwrap .calicon2 {
		top: 113px;
	}

	[data-footer="simple"].hk-wrapper .hk-pg-wrapper,
	.footer-simple-example.hk-wrapper .hk-pg-wrapper {
		padding-bottom: 0px;
	}

	.eventsec {
		margin: 40px 0px 0px;
	}

	.chartsec {
		margin: 30px 0px;
	}

	.leadhide {
		display: none;
	}
    .morelead {
        color: #2453d6;
        font-size: 25px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border-radius: 50%;
        border: 1px solid #2453d6;
        width: 50px;
        height: 50px;
        margin: 0 auto;
        box-shadow: 0px 0px 7px 0px #0e8fa694;
    }
	.morelead:hover {
	    color: #2453d6;
	}

	.seeless,
	.seemore {
		display: none;
	}

	.seeless.active,
	.seemore.active {
		display: inline-block;
	}


	.switch {
		position: relative;
		display: inline-block;
		width: 45px;
		height: 25px;
		margin: 10px 0px;
	}

	.switch input {
		opacity: 0;
		width: 0;
		height: 0;
	}

	.slider {
		position: absolute;
		cursor: pointer;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background-color: #ccc;
		-webkit-transition: .4s;
		transition: .4s;
	}

	.slider:before {
		position: absolute;
		content: "";
		height: 20px;
		width: 20px;
		left: 4px;
		bottom: 3px;
		background-color: white;
		-webkit-transition: .4s;
		transition: .4s;
	}

	input:checked+.slider {
		background-color: #2453d6;
	}

	input:focus+.slider {
		box-shadow: 0 0 1px #2453d6;
	}

	input:checked+.slider:before {
		-webkit-transform: translateX(18px);
		-ms-transform: translateX(18px);
		transform: translateX(18px);
	}

	/* Rounded sliders */
	.slider.round {
		border-radius: 40px;
	}

	.slider.round:before {
		border-radius: 50%;
	}

	#dateRangePicker2.active {
		display: none;
	}

	.calicon2.active {
		display: none;
	}

	.comparebox {
		display: flex;
		align-items: center;
		gap: 5px;
		margin-top: -15px;
		margin-bottom: 8px;
	}

	/*updown value css */
	.leadval {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
	}

	.updown {
		display: flex;
		color: #fff;
		align-items: center;
		gap: 9px;
		width: 60px;
		justify-content: center;
		font-weight: 500;
	}

	.updown i {
		font-size: 20px;
		color: #fff;
		width: 0;
		height: 0;
		min-width: 0;
	}

	.updown.rise i {
		/*color: #7bac3c;*/
		color: #fff;
	}
.updown p {
    font-size: 15px;
}
	.updown.rise {
		/*color: #7bac3c;*/
		color: #fff;
	}

	.leadcnt h6 {
		display: contents;
	}
	.leadbox:hover {
	    cursor: pointer;
        box-shadow: inset 600px 0px 0px #2453d6;
    }
    .leadbox .leadcnt .leadval h6 {
        color: #fff;
    }
    .leadbox .leadcnt i {
        color: #fff;
        box-shadow: 0px 0px 7px 0px #fff !important;
    }
    .leadbox {
        position: relative;
        transition: all .5s ease-in-out;
        background: linear-gradient(90deg, hsla(224, 71%, 49%, 1) 0%, hsla(190, 83%, 41%, 1) 100%);
        color: #fff;
    }
    .leadbox .leadcnt img {
        filter: brightness(10);
    }
    .leadbox a {
        font-size: 14px;
        text-align: end;
        opacity: 0;
        color: #fff !important;
    }
    .leadbox:hover a{
        opacity: 1;
    }
    /*== start of code for tooltips ==*/
		.tool {
			cursor: help;
			position: relative;
		    margin-left: 5px;
			font-weight: 400;
		}
		.tool:hover::before,
		.tool:focus::before,
		.tool:hover::after,
		.tool:focus::after {
			opacity: 1;
			transform: scale(1) translateY(0);
			z-index: 100;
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
			left: 0;
			color: #757675;
			content: attr(data-tip);
			margin-left: -8.75em;
			padding: 1em;
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26) .2s;
			transform: scale(.6) translateY(50%);
			width: 18.5em;
			font-size: 11px;
			box-shadow: 0px 0px 10px 0px #767575d6;
			opacity: 0;
			position: absolute;
			z-index: -100;
		}

		.tool:hover::after,
		.tool:focus::after {
			transition: all .65s cubic-bezier(.84, -0.18, .31, 1.26);
		}
		/* emailedit css end  */
/*    .apexxchartwrap .apexcharts-svg.apexcharts-zoomable.hovering-zoom {*/
/*        cursor: pointer !important;*/
/*    }*/
/*    .apexxchartwrap #SvgjsText1004 {*/
/*        font-size: 20px;*/
/*    }*/
/*    .apexxchartwrap .apexcharts-canvas .apexcharts-tooltip.apexcharts-theme-light .apexcharts-tooltip-title {*/
/*    background-color: #3a6ae6;*/
/*}*/
/*.apexxchartwrap {*/
/*    background: #fff;*/
/*    border-radius: 20px;*/
/*    padding: 15px;*/
/*}*/
</style>

<!-- Calendar CSS -->
<link href="<?= base_url() ?>assets/vendors/fullcalendar/main.min.css" rel="stylesheet" type="text/css" />
<!-- Main Content -->
<div class="hk-pg-wrapper" style="background-color: #efeef4">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="hk-pg-header pg-header-wth-tab pt-5" style="background-color: #efeef4">
			<div class="d-flex">
				<div class="flex-1">
					<h1 class="pg-title">
						<?= $pagename ?>
					</h1>
				</div>
			</div>
		</div>
		<!-- /Page Header -->
		<!-- Main Content -->
		<div class="dashmainwrap" style="margin-left: 0px !important;">
			<div class="container-fluid p-0">
				<div class="mainwrap p-0">
					<div class="leadsec">
						<div class="row">
							<div class="col-12">
								<form action="" class="rangecalenderwrap">
									<input type="text" name="calendar" class="form-control" id="dateRangePicker">
									<label for="dateRangePicker"><i class="bi bi-calendar2-week"></i></label>
									<!--toggle -->
									<div class="comparebox">
										<label>Compare</label>
										<label class="switch">
											<input type="checkbox" class="check">
											<span class="slider round"></span>
                                    </label>
									</div>
									<!--toggle -->
									<input type=" text" name="calendar" class="form-control active" id="dateRangePicker2">
												<label for="dateRangePicker2"><i class="bi bi-calendar2-week calicon2 active"></i></label>
								</form>
							</div>
						</div>
						<div class="row">
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Total Leads</small>
									<div class="leadcnt">
										<img src="<?= base_url() . 'assets/img/velora/icon-leads.svg' ?>" alt="" class="totalleads img-fluid" />
										<div class="leadval">
											<h6 id="leadscount"><?= $leads->num_rows() ?></h6><h6 class="seprate d-none"> / </h6><h6 id="leadscount2" class="d-none"><?= $leads->num_rows() ?></h6>
										</div>

									</div>
									<a href="<?= base_url() . 'customer-leads-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Actioned Leads <span class="tool" data-tip="Leads that have been engaged or followed up on - Called, Messaged, Emailed. Monitor their progress and plan the next steps accordingly" tabindex="1"><i class="bi bi-question-circle"></i></span></small>
									<div class="leadcnt">
										<i class="ri-user-shared-2-line leadicon1"></i>


										<div class="leadval">
											<h6 id="actionedleadcount"><?= $assignedleads ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="actionedleadcount2" class="d-none"><?= $assignedleads ?></h6><div class="hemlo2 d-none"></div>
										</div>
									</div>
									<a href="<?= base_url() . 'customer-leads-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Un-Actioned Leads <span class="tool" data-tip="Leads that haven't been contacted yet. Prioritize them to ensure potential clients are not missed." tabindex="1"><i class="bi bi-question-circle"></i></span></small>
									<div class="leadcnt">
										<i class="ri-user-received-2-line leadicon1"></i>

										<div class="leadval">
											<h6 id="uactionedleadcount"><?= $unassignedleads ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="uactionedleadcount2" class="d-none"><?= $unassignedleads ?></h6><div class="hemlo2 d-none"></div>
										</div>
									</div>
									<a href="<?= base_url() . 'customer-leads-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Leads Assigned <span class="tool" data-tip="Leads allocated to specific agents or teams. Track their status to ensure timely engagement." tabindex="1"><i class="bi bi-question-circle"></i></span></small>
									<div class="leadcnt">
										<i class="ri-user-follow-line leadicon3"></i>

										<div class="leadval">
											<h6 id="actionedleadcountassigned"><?= $assignedleads ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="actionedleadcountassigned2" class="d-none"><?= $assignedleads ?></h6><div class="hemlo2 d-none"></div>
										</div>
									</div>
									<a href="<?= base_url() . 'customer-leads-reassign' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Total Tasks</small>
									<div class="leadcnt">
										<i class="ri-list-check-2 leadicon4"></i>

										<div class="leadval">
											<h6 id="totaltaskscount"><?= ($tasks->num_rows() + count($owntask)) ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="totaltaskscount2" class="d-none"><?= ($tasks->num_rows() + count($owntask)) ?></h6>
										</div>
									</div>
									<a href="<?= base_url() . 'customer-tasks-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Task Completed</small>
									<div class="leadcnt">
										<i class="bi bi-card-checklist leadicon4"></i>

										<div class="leadval">
											<h6 id="completedtaskscount"><?= ($completed_tasks + $owntaskcompleted_tasks) ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="completedtaskscount2" class="d-none"><?= ($completed_tasks + $owntaskcompleted_tasks) ?></h6>
											<!-- <div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>20.4 %</p>
											</div> -->
										</div>
									</div>
									<a href="<?= base_url() . 'customer-tasks-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4 leadhide">
								<div class="leadbox">
									<small>Users</small>
									<div class="leadcnt">
										<i class="bi bi-people leadicon2"></i>

										<div class="leadval">
											<h6><?= sizeof($users) ?></h6>
											<!-- <div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>20.4 %</p>
											</div> -->
										</div>
									</div>
									<a href="<?= base_url() . 'customer-admins' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4 leadhide">
								<div class="leadbox">
									<small>Total Call sent</small>
									<div class="leadcnt">
										<i class="ri bi-telephone-forward bsi leadicon2"></i>

										<div class="leadval">
											<h6 id="callcount"><?= $calls->num_rows() ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="callcount2" class="d-none"><?= $calls->num_rows() ?></h6>
											<!-- <div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>20.4 %</p>
											</div> -->
										</div>
									</div>
									<a href="<?= base_url() . 'customer-tasks-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4 leadhide">
								<div class="leadbox">
									<small>Total Email sent</small>
									<div class="leadcnt">
										<i class="ri-mail-send-line leadicon2"></i>

										<div class="leadval">
											<h6 id="emailcount"><?= $emails->num_rows() ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="emailcount2" class="d-none"><?= $emails->num_rows() ?></h6>
											<!-- <div class="updown"><i class="bi bi-arrow-down-short"></i>
												<p>45.3 %</p>
											</div> -->
										</div>
									</div>
									<a href="<?= base_url() . 'customer-tasks-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4 leadhide">
								<div class="leadbox">
									<small>Total SMS sent</small>
									<div class="leadcnt">
										<!--<i class="ri-question-answer-line leadicon2"></i>-->
										<img src="<?= base_url() . 'assets/img/velora/icon-email-sent.svg' ?>" alt="" class="coinicons smssent img-fluid" />

										<div class="leadval">
											<h6 id="smscount"><?= $sms->num_rows() ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="smscount2" class="d-none"><?= $sms->num_rows() ?></h6>
											<!-- <div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>22.4 %</p>
											</div> -->
										</div>
									</div>
									<a href="<?= base_url() . 'customer-tasks-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4 leadhide">
								<div class="leadbox">
									<small>Projects</small>
									<div class="leadcnt">
										<i class="bi bi-check2-circle leadicon2"></i>

										<div class="leadval">
											<h6 id="projetscount"><?= $projects->num_rows() ?></h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="projetscount2" class="d-none"><?= $projects->num_rows() ?></h6>
											<!-- <div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>20.4 %</p>
											</div> -->
										</div>
									</div>
									<a href="<?= base_url() . 'customer-project-manage' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4 leadhide">
								<div class="leadbox">
									<small>Task Completion Rate</small>
									<div class="leadcnt">
										<i class="ri-list-ordered leadicon4"></i>

										<div class="leadval">
											<h6 id="tasksrate"><?= $tasksRate ?>%</h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="tasksrate2" class="d-none"><?= $tasksRate ?>%</h6>
										</div>
									</div>
									<a href="<?= base_url() . 'customer-tasks-manage' ?>">View Details</a>
								</div>
							</div>
							<a class="morelead"> <span class="seeless"><i class="fa-solid fa-angle-up"></i></span><span class="seemore active"><i class="fa-solid fa-angle-down"></i></span></a>
						</div>
					</div>
					<div class="chartsec">
						<div class="row">
							<div class="col-12 col-md-12 col-lg-12">
								<div class="chartinfo">
									<div class="chartt" style="height: 300px; width: 100%;">
										<h3>Total Leads</h3>
										<canvas id="columnChart"></canvas>
									</div>
									<div class="clicklead">
										<div class="clickleadatop">
											<div class="yearlead">
												<span>Year: <select class="form-select" id="year" aria-label="Default select example">
														<option value="2023" selected>2023</option>
														<option value="2022">2022</option>
														<option value="2021">2021</option>
													</select>
												</span>
											</div>
											<div class="clickleadheading">
												<h5 id="leadCount">0</h5>
												<p><strong>Leads: </strong><span id="totalLeads">0</span></p>
											</div>
											<div class="leadimg"><img src="<?= base_url() ?>assets/img/velora/wave.svg" alt="" class="img-fluid">
											</div>
										</div>
										<div class="clickleadbtm">
											<a href="<?= base_url() . 'customer-leads-manage' ?>">All Leads</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tasksec">
						<div class="taskhead">
							<div class="theadpara">
								<h3>Tasks</h3>
								<p>Latest Tasks</p>
							</div>
						</div>
						<div class="taskbody">
							<div class="row g-3">
							<?php $r=0;?>

								<?php foreach ($tasks_arr as $key => $value) : ?>
									<?php if($r <4):?>

									<?php
									$fromDateTimestamp = strtotime($value['from_date']);
									$toDateTimestamp = strtotime($value['to_date']);
									$currentDateTimestamp = time();

									$percentage = 0;

									if ($toDateTimestamp > $fromDateTimestamp && $currentDateTimestamp >= $fromDateTimestamp) {
										$percentage = min(100, ((($currentDateTimestamp - $fromDateTimestamp) / ($toDateTimestamp - $fromDateTimestamp)) * 100));
									}
									?>
									<div class="col-12 col-md-6 col-lg-6 col-xl-3">
										<div class="taskbox">
											<div class="taskboxhead">
												<img src="<?= base_url() . 'assets/img/velora/icon-tasks.svg' ?>" alt="" class="taskimg img-fluid" />
												<div class="taskheading">
													<h6><?= $value['task_heading'] ?></h6>
												</div>
											</div>
											<h2><?= $value['task_description'] ?></h2>
											<label for="agname">Assigned to:</label>
											<small id="agname"><?= $value['fullname'] ?></small>
											<div class="progress progress2">
												<div class="progress-bar progress-bar2" role="progressbar" style="width: <?= $percentage . '%' ?>" aria-valuenow="<?= date('dmY', time()) ?>" aria-valuemin="<?= date('dmY', strtotime($value['from_date'])) ?>" aria-valuemax="<?= date('dmY', strtotime($value['to_date'])) ?>"></div>
											</div>
											<div class="taskdonebox">
												<p><strong>1</strong> <?= ($value['is_completed'] == 1) ? ' Task Done' : ' Task Pending' ?></p>
												<p>Due Date: <?= date('d-m-Y', strtotime($value['to_date'])) ?></p>
											</div>
										</div>
									</div>
									<?php $r=$r+1;?>
								<?php endif ?>
								<?php endforeach ?>
							</div>
						</div>
					</div>
					<!--task sec ends -->
					<div class="eventsec">
						<div class="row">
							<div class="col-12 col-md-12 col-lg-12">
								<div class="calenderwrap">
									<div id='calendar'></div>
								</div>
							</div>
							<!-- <div class="col-12 col-md-12 col-lg-6">
								<div class="eventright">
									<div class="row">
										<div class="col-12">
											<div class="donutchart">
												<div class="donuthead">
													<div class="donutheading">
														<h3>Client's Country</h3>
														<p>Lorem ipsum text class</p>
													</div>
													<i class="bi bi-three-dots-vertical"></i>
												</div>
												<div class="doughnutwrap">
													<canvas id="myChart"></canvas>
												</div>
											</div>
										</div>
										<div class="col-12">
											<div class="mapbox">
												<div class="mapcontent">
													<p>lorem ipsum dummi text lorem</p>
													<a href="#">Update Progress</a>
												</div>
												<div id="chartdiv"></div>
											</div>
										</div>
									</div>
								</div>
							</div> -->
						</div>
					</div>
					<!-- <div class="tasksec">
						<div class="taskhead">
							<div class="theadpara">
								<h3>Task & Events</h3>
								<p>lorem ipsum dolor sum pumet</p>
							</div>
							<i class="bi bi-three-dots-vertical"></i>
						</div>
						<div class="taskbody">
							<div class="row">
								<div class="col-12 col-md-6 col-lg-6 col-xl-3">
									<div class="taskbox">
										<div class="taskboxhead">
											<img src="<?= base_url() ?>assets/img/velora/icon-ring-blue.svg" class="img-fluid" alt="">
											<div class="taskheading">
												<h6>Leads</h6>
												<p>Modern Cafe</p>
											</div>
											<a href="#"><i class="bi bi-grid"></i></a>
										</div>
										<h2>Design Dashboard Management Restaurant - Singapore</h2>
										<div class="taskcatag">
											<p class="t1">UI/UX Design</p>
											<p class="t2">Web Dev</p>
										</div>
										<div class="progress progress1">
											<div class="progress-bar progress-bar1" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
										</div>
										<div class="taskdonebox">
											<p><strong>1</strong> Task Done</p>
											<p>Due Date: 12/05/2020</p>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-6 col-xl-3">
									<div class="taskbox">
										<div class="taskboxhead">
											<img src="<?= base_url() ?>assets/img/velora/icon-ring-lagoon.svg" class="img-fluid" alt="">
											<div class="taskheading">
												<h6>Unactioned</h6>
												<p>Property Agency</p>
											</div>
											<a href="#"><i class="bi bi-grid"></i></a>
										</div>
										<h2>Design Landing Page - Property Agency - United Kingdom</h2>
										<div class="taskcatag">
											<p class="t2">UI/UX Design</p>
											<p class="t3">Web Dev</p>
										</div>
										<div class="progress progress2">
											<div class="progress-bar progress-bar2" role="progressbar" style="width: 90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
										</div>
										<div class="taskdonebox">
											<p><strong>1</strong> Task Done</p>
											<p>Due Date: 12/05/2020</p>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-6 col-xl-3">
									<div class="taskbox">
										<div class="taskboxhead">
											<img src="<?= base_url() ?>assets/img/velora/icon-ring-coral.svg" class="img-fluid" alt="">
											<div class="taskheading">
												<h6>Average Interactions Per Lead</h6>
												<p>Startup Fashion</p>
											</div>
											<a href="#"><i class="bi bi-grid"></i></a>
										</div>
										<h2>Desain Mobile App Startup Fashiontale - Russia</h2>
										<div class="taskcatag">
											<p class="t1">UI/UX Design</p>
											<p class="t3">iOS Dev</p>
										</div>
										<div class="progress progress3">
											<div class="progress-bar progress-bar3" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
										</div>
										<div class="taskdonebox">
											<p><strong>1</strong> Task Done</p>
											<p>Due Date: 12/05/2020</p>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-6 col-xl-3">
									<div class="taskbox">
										<div class="taskboxhead">
											<img src="<?= base_url() ?>assets/img/velora/icon-ring-ink.svg" class="img-fluid" alt="">
											<div class="taskheading">
												<h6>Response Velocity</h6>
												<p>Startup E-Commerce</p>
											</div>
											<a href="#"><i class="bi bi-grid"></i></a>
										</div>
										<h2>Design E-Commerce Shoesy Apps From Austrailia</h2>
										<div class="taskcatag">
											<p class="t2">UI/UX Design</p>
											<p class="t1">Android Dev</p>
										</div>
										<div class="progress progress4">
											<div class="progress-bar progress-bar4" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
										</div>
										<div class="taskdonebox">
											<p><strong>1</strong> Task Done</p>
											<p>Due Date: 12/05/2020</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> -->
					<div class="usertablehead">
						<div class="userheadings">
							<h3>User Management</h3>
							<p>You can manage Sub Admins & Agents</p>
						</div>
						<a href="<?= base_url() . 'customer-add-agents' ?>">+ Create agent</a>
					</div>
					<div class="filterbtn">
						<div class="filterbtnbox">
							<button class="filter-button filteractive" data-id="all">All Users</button>
							<!-- <button class="filter-button" data-id="customer">Customers</button>
							<button class="filter-button" data-id="administrator">Administrators</button>
							<button class="filter-button" data-id="subscriber">Subscribers</button> -->
						</div>
					</div>
					<div class="usertable">
						<div class="usertablewrap table-responsive">
							<table id="myTable" class="display" cellspacing="0" style="width: 100%;">
								<thead>
									<tr>
										<!-- <th><input type="checkbox" id="selectAll"></th> -->
										<th>FULLNAME</th>
										<th>EMAIL</th>
										<th>ROLE</th>
										<th>ACTIONS</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($users as $row) { ?>
										<tr class="tablerow">
											<td><?= $row['fullname'] ?></td>
											<td>
												<div class="tableuserbox">
													<div class="tableusercnt">
														<h6><?= $row['fullname'] ?></h6>
														<p><?= $row['email'] ?></p>
													</div>
												</div>
											</td>
											<td><small class="administrator">administrator</small></td>
											<td><a class="open-button" href="<?= base_url() . 'customer-edit-admin/' . $row['id'] ?>"><i class="bi bi-box-arrow-in-up-right"></i></a></td>
										</tr>
									<?php } ?>
									<?php foreach ($agentusers as $row) { ?>
										<tr class="tablerow">
											<td><?= $row['fullname'] ?></td>
											<td>
												<div class="tableuserbox">
													<div class="tableusercnt">
														<h6><?= $row['fullname'] ?></h6>
														<p><?= $row['email'] ?></p>
													</div>
												</div>
											</td>
											<td><small class="customer">agents</small></td>
											<td><a class="open-button" href="<?= base_url() . 'customer-edit-agent/' . $row['id'] ?>"><i class="bi bi-box-arrow-in-up-right"></i></a></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
							<div id="myTable_length">
								<!-- Pagination elements here -->
							</div>
						</div>
					</div>
					<div class="usertablehead">
						<div class="userheadings">
							<h3>Recent Leads</h3>
							<p>You can manage leads</p>
						</div>
						<a href="<?= base_url() . 'customer-add-leads-view' ?>">+ Create Lead</a>
					</div>
					<?php
					// echo "<pre>";
					// print_r($leads->result_array());
					?>
					<div class="usertable">
						<div class="usertablewrap table-responsive">
							<table id="myTable" class="display" cellspacing="0" style="width: 100%;">
								<thead>
									<tr>
										<!-- <th><input type="checkbox" id="selectAll"></th> -->
										<th>EMAIL</th>
										<th>INFO</th>
										<th>ROLE</th>
										<th>ACTIONS</th>
									</tr>
								</thead>
								<tbody>
									<?php $leads_arr = $leads->result_array(); ?>
									<?php for ($i = 0; $i < sizeof($leads_arr); $i++) { ?>
										<?php if ($i == 10) {
											break;
										} ?>
										<tr class="tablerow">
											<td><?= $leads_arr[$i]['email'] ?></td>
											<td>
												<div class="tableuserbox">
													<div class="tableusercnt">
														<h6><?= $leads_arr[$i]['email'] ?></h6>
														<p><?= $leads_arr[$i]['phone_number'] ?></p>
													</div>
												</div>
											</td>
											<?php
											if ($leads_arr[$i]['assign_to']) {
												echo '<td><small class="customer">Assigned</small></td>';
											} else {
												echo '<td><small class="administrator">Un Assigned</small></td>';
											}
											?>
											<td><a class="open-button" href="<?= base_url() . 'customer-edit-leads-view/' . $leads_arr[$i]['id'] ?>"><i class="bi bi-box-arrow-in-up-right"></i></a></td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>
					<div class="recentsec" style="display: none;">
						<div class="recenthead">
							<h4>Recent Messages</h4>
							<a href="#">+ New Message</a>
						</div>
						<div class="messagebody">
							<div class="messagebox">
								<div class="messageinner">
									<div class="userimg">
										<img src="<?= base_url() ?>assets/img/velora/avatar-placeholder.svg" alt="" class="img-fluid">
										<span></span>
									</div>
									<div class="messageheading">
										<h3>Chandiara Kiev</h3>
										<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam iste,
											alias ea nemo</p>
										<small>5m ago</small>
									</div>
								</div>
								<a href="#">Reply</a>
							</div>
							<div class="messagebox">
								<div class="messageinner">
									<div class="userimg">
										<img src="<?= base_url() ?>assets/img/velora/avatar-placeholder.svg" alt="" class="img-fluid">
										<span></span>
									</div>
									<div class="messageheading">
										<h3>Chandiara Kiev</h3>
										<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam iste,
											alias ea nemo</p>
										<small>5m ago</small>
									</div>
								</div>
								<a href="#">Reply</a>
							</div>
							<div class="messagebox">
								<div class="messageinner">
									<div class="userimg">
										<img src="<?= base_url() ?>assets/img/velora/avatar-placeholder.svg" alt="" class="img-fluid">
										<span></span>
									</div>
									<div class="messageheading">
										<h3>Chandiara Kiev</h3>
										<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam iste,
											alias ea nemo</p>
										<small>5m ago</small>
									</div>
								</div>
								<a href="#">Reply</a>
							</div>
						</div>
					</div>

					<!--proftress board sec -->
					<!--<div class="progressec">-->
					<!--	<div class="row">-->
					<!--		<div class="col-12">-->
					<!--			<div class="rankbox rankboxactive">-->
					<!--				<div class="rankimg">-->
					<!--					<strong>1st</strong>-->
					<!--					<img src="<?= base_url() . 'assets/img/velora/default-avatar.svg' ?>" alt="" class="img-fluid" />-->
					<!--				</div>-->
					<!--				<div class="rankprog">-->
					<!--					<div class="progname">-->
					<!--						<strong>John</strong>-->
					<!--						<p>x2</p>-->
					<!--					</div>-->
					<!--					<div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">-->
					<!--						<div class="progress-bar" style="width: 90%"></div>-->
					<!--					</div>-->
					<!--					<div class="progdetails">-->
					<!--						<p>Calls 60</p>-->
					<!--						<p>Sms 250</p>-->
					<!--						<p>Email 100</p>-->
					<!--						<p>Lead Closed 18</p>-->
					<!--					</div>-->
					<!--				</div>-->
					<!--				<div class="rankval">-->
					<!--					<strong>258</strong>-->
					<!--					<i class="bi bi-caret-up-fill"></i>-->
					<!--				</div>-->
					<!--			</div>-->
					<!--		</div>-->
					<!--		<div class="col-12">-->
					<!--			<div class="rankbox">-->
					<!--				<div class="rankimg">-->
					<!--					<strong>2nd</strong>-->
					<!--					<img src="<?= base_url() . 'assets/img/velora/default-avatar.svg' ?>" alt="" class="img-fluid" />-->
					<!--				</div>-->
					<!--				<div class="rankprog">-->
					<!--					<div class="progname">-->
					<!--						<strong>Watson</strong>-->
					<!--					</div>-->
					<!--					<div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">-->
					<!--						<div class="progress-bar" style="width: 65%"></div>-->
					<!--					</div>-->
					<!--					<div class="progdetails">-->
					<!--						<p>Calls 60</p>-->
					<!--						<p>Sms 250</p>-->
					<!--						<p>Email 100</p>-->
					<!--						<p>Lead Closed 18</p>-->
					<!--					</div>-->
					<!--				</div>-->
					<!--				<div class="rankval">-->
					<!--					<strong>223</strong>-->
					<!--				</div>-->
					<!--			</div>-->
					<!--		</div>-->
					<!--		<div class="col-12">-->
					<!--			<div class="rankbox">-->
					<!--				<div class="rankimg">-->
					<!--					<strong>3rd</strong>-->
					<!--					<img src="<?= base_url() . 'assets/img/velora/default-avatar.svg' ?>" alt="" class="img-fluid" />-->
					<!--				</div>-->
					<!--				<div class="rankprog">-->
					<!--					<div class="progname">-->
					<!--						<strong>James</strong>-->
					<!--					</div>-->
					<!--					<div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">-->
					<!--						<div class="progress-bar" style="width: 65%"></div>-->
					<!--					</div>-->
					<!--					<div class="progdetails">-->
					<!--						<p>Calls 60</p>-->
					<!--						<p>Sms 250</p>-->
					<!--						<p>Email 100</p>-->
					<!--						<p>Lead Closed 18</p>-->
					<!--					</div>-->
					<!--				</div>-->
					<!--				<div class="rankval">-->
					<!--					<strong>133</strong>-->
					<!--					<i class="bi bi-caret-up-fill"></i>-->
					<!--				</div>-->
					<!--			</div>-->
					<!--		</div>-->
					<!--		<div class="col-12">-->
					<!--			<div class="rankbox">-->
					<!--				<div class="rankimg">-->
					<!--					<strong>4th</strong>-->
					<!--					<img src="<?= base_url() . 'assets/img/velora/default-avatar.svg' ?>" alt="" class="img-fluid" />-->
					<!--				</div>-->
					<!--				<div class="rankprog">-->
					<!--					<div class="progname">-->
					<!--						<strong>Michael</strong>-->
					<!--					</div>-->
					<!--					<div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">-->
					<!--						<div class="progress-bar" style="width: 55%"></div>-->
					<!--					</div>-->
					<!--					<div class="progdetails">-->
					<!--						<p>Calls 60</p>-->
					<!--						<p>Sms 250</p>-->
					<!--						<p>Email 100</p>-->
					<!--						<p>Lead Closed 18</p>-->
					<!--					</div>-->
					<!--				</div>-->
					<!--				<div class="rankval">-->
					<!--					<strong>73</strong>-->
					<!--				</div>-->
					<!--			</div>-->
					<!--		</div>-->
					<!--		<div class="col-12">-->
					<!--			<div class="rankbox">-->
					<!--				<div class="rankimg">-->
					<!--					<strong>5th</strong>-->
					<!--					<img src="<?= base_url() . 'assets/img/velora/default-avatar.svg' ?>" alt="" class="img-fluid" />-->
					<!--				</div>-->
					<!--				<div class="rankprog">-->
					<!--					<div class="progname">-->
					<!--						<strong>Reckly</strong>-->
					<!--					</div>-->
					<!--					<div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">-->
					<!--						<div class="progress-bar" style="width: 55%"></div>-->
					<!--					</div>-->
					<!--					<div class="progdetails">-->
					<!--						<p>Calls 60</p>-->
					<!--						<p>Sms 250</p>-->
					<!--						<p>Email 100</p>-->
					<!--						<p>Lead Closed 18</p>-->
					<!--					</div>-->
					<!--				</div>-->
					<!--				<div class="rankval">-->
					<!--					<strong>73</strong>-->
					<!--				</div>-->
					<!--			</div>-->
					<!--		</div>-->
					<!--	</div>-->
					<!--</div>-->
					</section>

				</div>
			</div>
			<!-- <div class="hk-footer">
				<footer class="container-xxl footer">
					<div class="row">
						<div class="col-xl-8">
							<p class="footer-text"><span class="copy-text">Jampack © 2022 All rights reserved.</span> <a href="#" class="" target="_blank">Privacy Policy</a><span class="footer-link-sep">|</span><a href="#" class="" target="_blank">T&amp;C</a><span class="footer-link-sep">|</span><a href="#" class="" target="_blank">System Status</a></p>
						</div>
						<div class="col-xl-4">
							<a href="#" class="footer-extr-link link-default"><span class="feather-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-external-link"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg></span><u>Send feedback to our help forum</u></a>
						</div>
					</div>
				</footer>
            </div> -->
		</div>
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="<?= base_url() ?>assets/vendors/fullcalendar/main.min.js"></script>
<script>
	console.log('<?php echo addslashes(json_encode($owntask)) ?>');
	<?php
	$arr = [];
	foreach ($owntask as $row) {
		$obj = new stdClass();
		$obj->title = $row['task_heading'];
		$obj->start = $row['from_date'];
		$obj->end = $row['to_date'];
		$obj->className = "category-event";
		array_push($arr, $obj);
	}
	?>
	let eventsdata = '<?php echo addslashes(json_encode($arr)); ?>';
	let eventsdata_arr = JSON.parse(eventsdata)
	// calender 
	document.addEventListener('DOMContentLoaded', function() {
		var calendarEl = document.getElementById('calendar');
		var calendar = new FullCalendar.Calendar(calendarEl, {
			height: 700,
			initialView: 'dayGridMonth',
			initialDate: '<?php echo date("Y-m-d", time()); ?>',
			headerToolbar: {
				right: 'prev,next today',
				left: 'title',
				center: 'dayGridMonth,timeGridWeek,timeGridDay'
			},
			events: eventsdata_arr,
			eventContent: function(arg) {
				function formatEventTime(event) {
					return `${moment(event.start).format('h:mm A')} - ${moment(event.end).format('h:mm A')}`;
				}
				return {
					html: `
						<div class="fc-event-main">
							<div class="fc-event-title">${arg.event.title}</div>
							<div class="fc-event-time">${formatEventTime(arg.event)}</div>
						</div>
						`,
				};
			},
			editable: false,
			droppable: false,
			eventMouseEnter: function(info) {
				// Create and show the tooltip
				var tooltip = document.createElement('div');
				tooltip.className = 'fc-event-tooltip';
				tooltip.innerHTML = info.event.title;
				document.body.appendChild(tooltip);
				// Position the tooltip
				var rect = info.el.getBoundingClientRect();
				tooltip.style.top = (rect.top + window.scrollY - tooltip.offsetHeight - 5) + 'px';
				tooltip.style.left = (rect.left + window.scrollX + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
			},
			eventMouseLeave: function(info) {
				// Remove the tooltip when leaving the event
				var tooltip = document.querySelector('.fc-event-tooltip');
				if (tooltip) {
					document.body.removeChild(tooltip);
				}
			}
		});
		calendar.render();
	});

	// $("input[name='calendar']").on("change", function() {
	// 	console.log(this);
	// })
</script>
<script>
	// document.addEventListener("DOMContentLoaded", function() {
	// 	const ctx = document.getElementById("columnChart").getContext("2d");
	// 	// Sample data - Replace this with your actual data
	// 	const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sept", "Oct", "Nov", "Dec"];
	// 	const values = [10, 20, 30, 40, 50, 60, 70, 80, 90, 100, 110, 120];
	// 	const chartConfig = {
	// 		type: "bar",
	// 		data: {
	// 			labels: months,
	// 			datasets: [{
	// 				data: values,
	// 				backgroundColor: "#0e8fa6", // Blue columns
	// 				barThickness: "10", // Thin bars
	// 				borderRadius: {
	// 					topLeft: 10, // Rounded top-left corner
	// 					topRight: 10, // Rounded top-right corner
	// 				},
	// 			}, ],
	// 		},
	// 		options: {
	// 			responsive: true,
	// 			maintainAspectRatio: false,
	// 			scales: {
	// 				x: {
	// 					grid: {
	// 						display: false,
	// 					},
	// 				},
	// 				y: {
	// 					grid: {
	// 						display: false, // Hide the grid lines on the y-axis
	// 					},
	// 					min: 0,
	// 					max: 400,
	// 					ticks: {
	// 						stepSize: 100,
	// 					},
	// 				},
	// 			},
	// 			plugins: {
	// 				title: {
	// 					display: true,
	// 				},
	// 				legend: {
	// 					display: false,
	// 				},
	// 			},
	// 		},
	// 	};
	// 	const myChart = new Chart(ctx, chartConfig);
	// });
</script>
<script>
	document.addEventListener("DOMContentLoaded", function() {
		const ctx = document.getElementById("columnChart").getContext("2d");
		// Your lead count data from PHP
		const leadData = <?= json_encode($leads_by_year_month) ?>;
		const yearSelect = document.getElementById("year");
		const leadCountElement = document.getElementById("leadCount");
		const totalLeadsElement = document.getElementById("totalLeads");
		// Function to get the lead count data for the selected year
		function getLeadCountData(selectedYear) {
			return Object.values(leadData[selectedYear] || {});
		}
		// Initial data for the default year
		const initialYear = yearSelect.value;
		const initialData = getLeadCountData(initialYear);
		const chartConfig = {
			type: "bar",
			data: {
				labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sept", "Oct", "Nov", "Dec"],
				datasets: [{
					data: initialData,
					categoryPercentage: 2.0, // notice here 
                    barPercentage: 2.0, 
					backgroundColor: "#2453d6", // Blue columns
					barThickness: "30", //  Adjust as needed
					categoryPercentage: 1, // Adjust as needed
					borderRadius: {
						topLeft: 10, // Rounded top-left corner
						topRight: 10, // Rounded top-right corner
					},
				}],
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				scales: {
					x: {
						grid: {
							display: false,
						},
					},
					y: {
						grid: {
							display: false, // Hide the grid lines on the y-axis
						},
						min: 0,
						max: Math.ceil((Math.max(...initialData) + 10) / 10) * 10, // Dynamic max in increments of 10
						ticks: {
							stepSize: 10, // Set the stepSize to 10
						},
					},
				},
				plugins: {
					title: {
						display: true,
						text: "Total Leads"
					},
					legend: {
						display: false,
					},
					tooltip: {
						enabled: true, // Enable tooltips on hover
						callbacks: {
							label: function(context) {
								const value = context.parsed.y;
								return `Leads: ${value}`;
							},
						},
					},
				},
			},
		};
		const myChart = new Chart(ctx, chartConfig);
		// Set initial values for "Count of current selected year leads" and "Total leads" elements
		leadCountElement.textContent = initialData.reduce((acc, val) => acc + val, 0);
		totalLeadsElement.textContent = `Total leads: ${initialData.reduce((acc, val) => acc + val, 0)}`;
		// Handle year dropdown change event
		yearSelect.addEventListener("change", function() {
			const selectedYear = yearSelect.value;
			const selectedData = getLeadCountData(selectedYear);
			myChart.data.datasets[0].data = selectedData;
			// Adjust the max value of the y-axis based on the selected data
			myChart.options.scales.y.max = Math.ceil((Math.max(...selectedData) + 10) / 10) * 10;
			myChart.update();
			// Update the content of the heading and total leads elements
			leadCountElement.textContent = selectedData.reduce((acc, val) => acc + val, 0);
			totalLeadsElement.textContent = `Total leads: ${selectedData.reduce((acc, val) => acc + val, 0)}`;
		});
	});
</script>
<!-- Amcharts Maps JS -->
<script src="<?= base_url() ?>assets/js/custom.js"></script>
<!--new chart -->
 <script>
//         var options = {
//           series: [{
//           name: 'Lead Converted',
//           type: 'column',
//           data: [440, 505, 414, 671, 227, 413, 201, 352, 752, 320, 257, 160],
//           width: "10px"
//         },
        
//          {
//           name: 'Total Cost',
//           type: 'line',
//           data: [23, 42, 35, 27, 43, 22, 17, 31, 22, 22, 12, 16]
//         }],
//           chart: {
//           height: 350,
//           type: 'line',
//         },
//         stroke: {
//           width: [0, 4],
//           curve: 'smooth',
//           colors: ['#2453d6'],
//         },
//         title: {
//           text: 'Leads Converted and Cost Trend'
//         },
//         markers: {
//             size: 7,
//             colors: '#fff',
//             strokeColors: '#2453d6',
//             strokeWidth: 2,
//             shape: "circle",
//             radius: 2,
//             showNullDataPoints: true,
//             hover: {
//             sizeOffset: 1
//             }
//         },
//         dataLabels: {
//           enabled: false,
//         },
//         labels: ['Jan 2023', 'Feb 2023', 'Mar 2023', 'Apr 2023', 'May 2023', 'Jun 2023', 'Jul 2023', 'Aug 2023', 'Sep 2023', 'Oct 2023', 'Nov 2023', 'Dec 2023'],
//         xaxis: {
//           type: 'datetime'
//         },
//         colors: ['#2453d6','#26e7a6'],
//         plotOptions: {
//           bar: {
//             columnWidth: '50%',
//             borderRadius: 5,
//           },
//         },
//         yaxis: [{
//         }, {
//           opposite: true,
//         }]
//         };

//         var chart = new ApexCharts(document.querySelector("#chart"), options);
//         chart.render();
//     </script>
<script>
	$(document).ready(function() {
		$(".morelead").click(function() {
			$(".leadhide").toggle();
		});
		$(".morelead").click(function() {
			$(".seeless, .seemore").toggleClass("active")
		});
	});
</script>
<script>
	$(".check").click(function() {
		$('.seprate').toggleClass('d-none')
		$('.hemlo2').toggleClass('d-none')
		$("#leadscount2").toggleClass('d-none')
		$("#callcount2").toggleClass('d-none')
		$("#smscount2").toggleClass('d-none')
		$("#actionedleadcount2").toggleClass('d-none')
		$("#actionedleadcountassigned2").toggleClass('d-none')
		$("#uactionedleadcount2").toggleClass('d-none')
		$("#emailcount2").toggleClass('d-none')
		$("#projetscount2").toggleClass('d-none')
		$("#completedtaskscount2").toggleClass('d-none')
		$("#totaltaskscount2").toggleClass('d-none')
		$("#tasksrate2").toggleClass('d-none')
		$("#dateRangePicker2").toggleClass("active");
		$(".calicon2").toggleClass("active");
	});
</script>
<?php
foreach ($leads_arr as $key => $row) {
	unset($leads_arr[$key]['log']);
}

$diam = [];

foreach ($projects_arr as $key => $row) {
	$diam[$key]['id'] = $projects_arr[$key]['id'];
	$diam[$key]['name'] = $projects_arr[$key]['name'];
}
$emails = $emails->result_array();
foreach ($emails as $key => $row) {
	unset($emails[$key]['email']);
}
?>
<script>
	$(document).ready(function() {
		// Initialize DateRangePicker
		$('#dateRangePicker').daterangepicker({
			opens: 'left', // Adjust as needed
			startDate: moment().subtract(7, 'days'),
			endDate: moment(),
			ranges: {
				'Last 7 Days': [moment().subtract(6, 'days'), moment()],
				'Last 30 Days': [moment().subtract(29, 'days'), moment()],
				'This Month': [moment().startOf('month'), moment().endOf('month')],
				'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
			},
			locale: {
				format: 'DD-MM-YYYY' // Set the desired date format
			}
		});

		$('#dateRangePicker2').daterangepicker({
			opens: 'left', // Adjust as needed
			startDate: moment().subtract(7, 'days'),
			endDate: moment(),
			ranges: {
				'Last 7 Days': [moment().subtract(6, 'days'), moment()],
				'Last 30 Days': [moment().subtract(29, 'days'), moment()],
				'This Month': [moment().startOf('month'), moment().endOf('month')],
				'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
			},
			locale: {
				format: 'DD-MM-YYYY' // Set the desired date format
			}
		});

		let leads = '<?= addslashes(json_encode($leads_arr)) ?>'
		let projects = '<?= addslashes(json_encode($diam)) ?>'
// 		let sms = '<?= addslashes(json_encode($sms->result_array())) ?>'
		let calls = '<?= addslashes(json_encode($calls->result_array())) ?>'
		let emails = '<?= addslashes(json_encode($emails)) ?>'
		let tasks = '<?= addslashes(json_encode($tasks->result_array())) ?>'
		let owntask = '<?= addslashes(json_encode($owntask)) ?>'
		// Optionally, listen for the 'apply.daterangepicker' event to get the selected range
		$('#dateRangePicker').on('apply.daterangepicker', function(ev, picker) {
			$('.hemlo1').text('')
			// console.log('Selected Range: ' + picker.startDate.format('DD-MM-YYYY 00:00:00') + ' - ' + picker.endDate.format('DD-MM-YYYY 24:00:00'));
			var leads_arr = JSON.parse(leads)
			var projects_arr = JSON.parse(projects)
			var sms_arr = JSON.parse(sms)
			var calls_arr = JSON.parse(calls)
			var emails_arr = JSON.parse(emails)
			var tasks_arr = JSON.parse(tasks)
			var owntask_arr = JSON.parse(owntask)

			// console.log(leads_arr)


			var leads_arr = leads_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var assigned = leads_arr.filter(function(item) {
				return item.assign_to != null;
			});
			var unassigned = leads_arr.filter(function(item) {
				return item.assign_to == null;
			});
			var projects_arr = projects_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var sms_arr = sms_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var calls_arr = calls_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var emails_arr = emails_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var tasks_arr = tasks_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var completedtasks = tasks_arr.filter(function(item) {
				return item.is_completed != null;
			});
			var owntask_arr = owntask_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var owncompletedtasks = owntask_arr.filter(function(item) {
				return item.is_completed != null;
			});

			console.log(tasks_arr)
			console.log(tasks_arr.length)
			$.each(tasks_arr, function(index, item) {
				console.log(item); // Log each even number
			});
			$("#leadscount").text(leads_arr.length)
			$("#callcount").text(calls_arr.length)
			$("#smscount").text(sms_arr.length)
			$("#actionedleadcount").text(assigned.length)
			$("#actionedleadcountassigned").text(assigned.length)
			$("#uactionedleadcount").text(unassigned.length)
			$("#emailcount").text(emails_arr.length)
			var assrate = ((assigned.length / leads_arr.length) * 100).toFixed(2)
			if (assrate == "NaN") {
				assrate = "0.00"
			}
			$("#assignedrate").text(assrate + '%')
			$("#projetscount").text(projects_arr.length)
			$("#completedtaskscount").text(completedtasks.length + owncompletedtasks.length)
			$("#totaltaskscount").text(tasks_arr.length + owntask_arr.length)
			var taskrate = ((completedtasks.length / tasks_arr.length) * 100).toFixed(2);
			if (taskrate == "NaN") {
				taskrate = "0.00"
			}
			$("#tasksrate").text(taskrate + '%')

			let assignedkount = ((assigned.length / parseFloat($("#leadscount").text())) * 100).toFixed(2);
			let unassignedkount = ((unassigned.length / parseFloat($("#leadscount").text())) * 100).toFixed(2);

			if (parseFloat($("#actionedleadcount").text()) >= unassigned.length) {
				$("#actionedleadcount").siblings('.hemlo1').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			} else {
				$("#actionedleadcount").siblings('.hemlo1').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			}

			if (parseFloat($("#actionedleadcountassigned").text()) >= unassigned.length) {
				$("#actionedleadcountassigned").siblings('.hemlo1').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			} else {
				$("#actionedleadcountassigned").siblings('.hemlo1').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			}

			if (parseFloat($("#uactionedleadcount").text()) >= assigned.length) {
				$("#uactionedleadcount").siblings('.hemlo1').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(unassignedkount) + '%</p></div>')
			} else {
				$("#uactionedleadcount").siblings('.hemlo1').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(unassignedkount) + '%</p></div>')
			}

		});

		$('#dateRangePicker2').on('apply.daterangepicker', function(ev, picker) {
			$('.hemlo2').text('')
			// console.log('Selected Range: ' + picker.startDate.format('DD-MM-YYYY 00:00:00') + ' - ' + picker.endDate.format('DD-MM-YYYY 24:00:00'));
			var leads_arr = JSON.parse(leads)
			var projects_arr = JSON.parse(projects)
			var sms_arr = JSON.parse(sms)
			var calls_arr = JSON.parse(calls)
			var emails_arr = JSON.parse(emails)
			var tasks_arr = JSON.parse(tasks)
			var owntask_arr = JSON.parse(owntask)

			// console.log(leads_arr)


			var leads_arr = leads_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var assigned = leads_arr.filter(function(item) {
				return item.assign_to != null;
			});
			var unassigned = leads_arr.filter(function(item) {
				return item.assign_to == null;
			});
			var projects_arr = projects_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var sms_arr = sms_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var calls_arr = calls_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var emails_arr = emails_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var tasks_arr = tasks_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var completedtasks = tasks_arr.filter(function(item) {
				return item.is_completed != null;
			});
			var owntask_arr = owntask_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var owncompletedtasks = owntask_arr.filter(function(item) {
				return item.is_completed != null;
			});

			console.log(tasks_arr)
			console.log(tasks_arr.length)
			$.each(tasks_arr, function(index, item) {
				console.log(item); // Log each even number
			});
			$("#leadscount2").text(leads_arr.length)
			$("#callcount2").text(calls_arr.length)
			$("#smscount2").text(sms_arr.length)
			$("#actionedleadcount2").text(assigned.length)
			$("#actionedleadcountassigned2").text(assigned.length)
			$("#uactionedleadcount2").text(unassigned.length)
			$("#emailcount2").text(emails_arr.length)
			var assrate = ((assigned.length / leads_arr.length) * 100).toFixed(2)
			if (assrate == "NaN") {
				assrate = "0.00"
			}
			$("#assignedrate2").text(assrate + '%')
			$("#projetscount2").text(projects_arr.length)
			$("#completedtaskscount2").text(completedtasks.length + owncompletedtasks.length)
			$("#totaltaskscount2").text(tasks_arr.length + owntask_arr.length)
			var taskrate = ((completedtasks.length / tasks_arr.length) * 100).toFixed(2);
			if (taskrate == "NaN") {
				taskrate = "0.00"
			}
			$("#tasksrate2").text(taskrate + '%')
			
			// let keads = (((((parseFloat($("#leadscount").text()) - leads_arr.length) / leads_arr.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#leadscount").text()) - leads_arr.length) / Math.max(leads_arr.length, parseFloat($("#leadscount").text())) * 100).toFixed(2)))
			// let kall = (((((parseFloat($("#callcount").text()) - calls_arr.length) / calls_arr.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#callcount").text()) - calls_arr.length) /  Math.max(calls_arr.length, parseFloat($("#callcount").text())) * 100).toFixed(2)))
			// let smskount = (((((parseFloat($("#smscount").text()) - sms_arr.length) / sms_arr.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#smscount").text()) - sms_arr.length) /  Math.max(sms_arr.length, parseFloat($("#smscount").text())) * 100).toFixed(2)))
			// let assignedkount = (((((parseFloat($("#actionedleadcount").text()) - assigned.length) / assigned.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#actionedleadcount").text()) - assigned.length) /  Math.max(assigned.length, parseFloat($("#actionedleadcount").text())) * 100).toFixed(2)))
			// let unassignedkount = (((((parseFloat($("#uactionedleadcount").text()) - unassigned.length) / unassigned.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#uactionedleadcount").text()) - unassigned.length) /  Math.max(unassigned.length, parseFloat($("#uactionedleadcount").text())) * 100).toFixed(2)))
			// let emailkount = (((((parseFloat($("#emailcount").text()) - emails_arr.length) / emails_arr.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#emailcount").text()) - emails_arr.length) /  Math.max(emails_arr.length, parseFloat($("#emailcount").text())) * 100).toFixed(2)))
			
			let assignedkount = ((assigned.length / parseFloat($("#leadscount2").text())) * 100).toFixed(2);
			let unassignedkount = ((unassigned.length / parseFloat($("#leadscount2").text())) * 100).toFixed(2);
			
			// if (parseFloat($("#leadscount").text()) <= leads_arr.length) {
			// 	$("#leadscount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(keads) + '%</p></div>')
			// } else {
			// 	$("#leadscount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(keads) + '%</p></div>')
			// }

			// if (parseFloat($("#callcount").text()) <= leads_arr.length) {
			// 	$("#callcount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(kall) + '%</p></div>')
			// } else {
			// 	$("#callcount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(kall) + '%</p></div>')
			// }

			// if (parseFloat($("#smscount").text()) <= leads_arr.length) {
			// 	$("#smscount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(smskount) + '%</p></div>')
			// } else {
			// 	$("#smscount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(smskount) + '%</p></div>')
			// }

			if (parseFloat($("#actionedleadcount2").text()) <= unassigned.length) {
				$("#actionedleadcount2").siblings('.hemlo2').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			} else {
				$("#actionedleadcount2").siblings('.hemlo2').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			}

			if (parseFloat($("#actionedleadcountassigned2").text()) <= unassigned.length) {
				$("#actionedleadcountassigned2").siblings('.hemlo2').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			} else {
				$("#actionedleadcountassigned2").siblings('.hemlo2').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			}

			if (parseFloat($("#uactionedleadcount2").text()) <= assigned.length) {
				$("#uactionedleadcount2").siblings('.hemlo2').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(unassignedkount) + '%</p></div>')
			} else {
				$("#uactionedleadcount2").siblings('.hemlo2').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(unassignedkount) + '%</p></div>')
			}

			// if (parseFloat($("#emailcount").text()) <= leads_arr.length) {
			// 	$("#emailcount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(emailkount) + '%</p></div>')
			// } else {
			// 	$("#emailcount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(emailkount) + '%</p></div>')
			// }
		});
	});
</script>
<?php if($_SESSION['customer_demo'] == 1) : ?>
<script>
// JavaScript
function updateCountdown() {
    var endDate = new Date("<?php echo $_SESSION['customer_demo_end_date']; ?>");
    var now = new Date();
    
    var timeRemaining = endDate - now;
    
    var days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
    var hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
    
    document.getElementById("countdown").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
    
    if (timeRemaining <= 0) {
        document.getElementById("countdown").innerHTML = "Demo has ended.";
    }
}

// Update the countdown every second
setInterval(updateCountdown, 1000);

// Initialize the countdown immediately
updateCountdown();
</script>
<?php endif ?>