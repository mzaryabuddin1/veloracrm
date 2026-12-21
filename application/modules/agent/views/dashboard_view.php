<?php
$pagetab = 'Dashboard';
$pagename = 'Hello ' . $_SESSION['agent_username'];

$leads_arr = $leads;
$assignedleads = count($leads_arr); // every lead on this dashboard is assigned to this agent
$today = date('Y-m-d');
// $todays_leads = array_filter($leads_arr, function ($lead) use ($today) {
// 	return substr($lead['created_at'], 0, 10) === $today;
// });
// $filtered_leads = array_filter($leads_arr, function ($lead) {
// 	return $lead['assign_to'] !== null;
// });
// $filtered_leads_un = array_filter($leads_arr, function ($lead) {
// 	return $lead['assign_to'] == null;
// });
// $newleads = count($todays_leads);
// $assignedleads = count($filtered_leads);
// $unassignedleads = count($filtered_leads_un);

// if ($leads->num_rows() > 0) {
// 	$assignedRate = (($assignedleads / $leads->num_rows()) * 100);
// 	$assignedRate = number_format($assignedRate, 2);
// } else {
// 	$assignedRate = "N/A";
// }

$tasks_arr = $tasks2->result_array();

$completed_tasks = array_filter($tasks_arr, function ($task) {
	return $task['is_completed'] == 1;
});
$completed_tasks = count($completed_tasks);

if ($tasks2->num_rows() > 0) {
	$tasksRate = (($completed_tasks / $tasks2->num_rows()) * 100);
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



// print_r(json_encode($leads_by_year_month));
// exit();



?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

<!-- Calendar CSS -->
<link href="<?= base_url() ?>assets/vendors/fullcalendar/main.min.css" rel="stylesheet" type="text/css" />
<style>
	.hk-pg-wrapper {
		background: #efeef4;
	}

	.hk-pg-header {
		padding: 0;
		background: transparent;
		border-bottom: 0px;
	}

	.mainwrap {
		padding: 0px;
	}

	.btnstyle .btn-group .btn-secondary {
		background: #0e8fa6 !important;
		border: 1px solid #0e8fa6 !important;
		color: #fff !important;
		font-size: 15px;
		height: 45px;
		margin-bottom: 20px;
	}

	.btnstyle .btn-group .btn-secondary:hover,
	.btnstyle .btn-group .btn-secondary:active {
		background: transparent !important;
		color: #0e8fa6 !important;
	}

	.tasksec {
		background: transparent;
	}

	.taskbox {
		background: #fff;
	}

	.usertablehead {
		margin-top: 0;
	}

	#agname {
		font-size: 18px;
		font-weight: 600;
		border: 1px solid #ccc;
		border-radius: 5px;
		padding: 7px 12px;
		margin-top: 5px;
	}

	#agname:hover {
		border-color: #0e8fa6;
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

	.tableusercnt h6,
	#myTable_wrapper tbody td i,
	.fc .fc-col-header-cell-cushion,
	.fc .fc-daygrid-day-number,
	.yearlead span select,
	.leadbox a {
		color: #2453d6 !important;
	}

	.clickleadbtm,
	.clickleadbtm:hover {
		background-color: #2453d6 !important;
		boc-shadow: none;
	}

	#agname:hover {
		border-color: #2453d6;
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

	.usertable .dt-buttons .btn-group:last-child {

		border-radius: 10px;
	}

	.usertable .dt-buttons .btn-group:last-child button {
		color: #fff !important;
		background: #2453d6 !important;
	}

	.usertablewrap .page-item.active .page-link {
		background-color: #2453d6 !important;
		box-shadow: none !important;
	}

	#myTable_filter input:focus,
	#myTable_filter input:hover {
		border-color: #2453d6 !important;
	}

	.leadcnt i {
		font-size: 25px;
		min-width: 40px;
		color: #0e8fa6;
		border-radius: 50%;
		box-shadow: 0px 0px 7px 0px #0e8fa6 !important;
		background: transparent !important;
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
		color: red;
		align-items: center;
		gap: 9px;
		width: 60px;
		justify-content: center;
		font-weight: 500;
	}

	.updown i {
		font-size: 20px;
		color: red !important;
		width: 0;
		height: 0;
		min-width: 0;
	}

	.updown.rise i {
		color: #7bac3c !important;
	}

	.updown.rise {
		color: #7bac3c;
	}

	.leadcnt h6 {
		display: contents;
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

	.leadbox:hover a {
		opacity: 1;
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
</style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="hk-pg-header pg-header-wth-tab pt-7">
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
			<div class="container-fluid">
				<div class="mainwrap">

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
										<i class="bi bi-file-bar-graph leadicon1"></i>

										<div class="leadval">
											<h6 id="leadscount"><?= sizeof($leads); ?></h6> <h6 class="seprate d-none"> / </h6> <h6 id="leadscount2" class="d-none"><?= sizeof($leads); ?></h6>
											<div class="hemlo"></div>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-leads-view' ?>">View Details</a>
								</div>
							</div>
							<!-- <div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Assigned Leads</small>
									<div class="leadcnt">
										<i class="bi bi-file-bar-graph leadicon1"></i>

										<div class="leadval">
											<h6 id="leadscount"><?= $assignedleads; ?></h6> / <h6 id="leadscount2"><?= $assignedleads; ?></h6>
											<div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>22.4 %</p>
											</div>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-leads-view' ?>">View Details</a>
								</div>
							</div> -->
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Total Tasks</small>
									<div class="leadcnt">
										<i class="bi bi-building leadicon2"></i>

										<div class="leadval">
											<h6 id="totaltaskscount"><?= sizeof($tasks); ?></h6> <h6 class="seprate d-none"> / </h6> <h6 id="totaltaskscount2" class="d-none"><?= sizeof($tasks); ?></h6>
											<div class="hemlo"></div>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-calender-view' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Completed Tasks</small>
									<div class="leadcnt">
										<i class="bi bi-building leadicon2"></i>

										<div class="leadval">
											<h6 id="completedtaskscount">
												<?php
												$filtered_tasks_complete = array_filter($tasks, function ($task) {
													return $task['is_completed'] == 1;
												});
												echo sizeof($filtered_tasks_complete);
												?>
											</h6><div class="hemlo1"></div><h6 class="seprate d-none"> / </h6><h6 id="completedtaskscount2" class="d-none">
												<?php
												$filtered_tasks_complete = array_filter($tasks, function ($task) {
													return $task['is_completed'] == 1;
												});
												echo sizeof($filtered_tasks_complete);
												?>
											</h6>
											<div class="hemlo"></div>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-calender-view' ?>">View Details</a>
								</div>
							</div>
							<!-- <div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Outgoing Calls</small>
									<div class="leadcnt">
										<i class="bi bi-file-bar-graph leadicon1"></i>

										<div class="leadval">
											<h6><?= $calls->num_rows(); ?></h6>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-leads-view' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Emails Sent</small>
									<div class="leadcnt">
										<i class="bi bi-file-bar-graph leadicon1"></i>

										<div class="leadval">
											<h6><?= $emails->num_rows(); ?></h6>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-leads-view' ?>">View Details</a>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>SMS Sent</small>
									<div class="leadcnt">
										<i class="bi bi-file-bar-graph leadicon1"></i>

										<div class="leadval">
											<h6><?= $sms->num_rows(); ?></h6>
										</div>
									</div>
									<a href="<?= base_url() . 'agent-leads-view' ?>">View Details</a>
								</div>
							</div> -->
							<!-- <div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Tasks Pending</small>
									<div class="leadcnt">
										<i class="bi bi-globe leadicon3"></i>

										<div class="leadval">
											<h6 id="prendingtaskscount">
												<?php
												$filtered_tasks_incomplete = array_filter($tasks, function ($task) {
													return $task['is_completed'] == 0;
												});
												echo sizeof($filtered_tasks_incomplete);
												?>
											</h6> / <h6 id="prendingtaskscount2">
												<?php
												$filtered_tasks_incomplete = array_filter($tasks, function ($task) {
													return $task['is_completed'] == 0;
												});
												echo sizeof($filtered_tasks_incomplete);
												?>
											</h6>
											<div class="updown"><i class="bi bi-arrow-down-short"></i>
												<p>22.4 %</p>
											</div>
										</div>
									</div>
									<p><a href="<?= base_url() . 'agent-calender-view' ?>">View</a> Details</p>
								</div>
							</div>
							<div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Task Completion Rate</small>
									<div class="leadcnt">
										<i class="bi bi-robot leadicon4"></i>

										<div class="leadval">
											<h6 id="tasksrate">
												<?php
												if (sizeof($tasks) > 0) {
													echo (sizeof($filtered_tasks_complete) / sizeof($tasks) * 100) . " %";
												} else {
													echo "0 %";
												}

												?>
											</h6> / <h6 id="tasksrate2">
												<?php
												if (sizeof($tasks) > 0) {
													echo (sizeof($filtered_tasks_complete) / sizeof($tasks) * 100) . " %";
												} else {
													echo "0 %";
												}

												?>
											</h6>
											<div class="updown rise"><i class="bi bi-arrow-up-short"></i>
												<p>22.4 %</p>
											</div>
										</div>
									</div>
									<p><a href="<?= base_url() . 'agent-calender-view' ?>">View</a> Details</p>
								</div>
							</div> -->
							<!-- <div class="col-12 col-sm-6 col-md-4 col-lg-4">
								<div class="leadbox">
									<small>Total SMS sent</small>
									<div class="leadcnt">
										<i class="bi bi-file-bar-graph leadicon2"></i>
										
										<div class="leadval">
											<h6></h6>
											<div class="updown"><i class="bi bi-arrow-down-short"></i>
												<p>22.4 %</p>
											</div>
										</div>
									</div>
									<p><a href="">View</a> Details</p>
								</div>
							</div> -->
						</div>
						<a class="morelead"> <span class="seeless"><i class="fa-solid fa-angle-up"></i></span><span class="seemore active"><i class="fa-solid fa-angle-down"></i></span></a>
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
											<a href="<?= base_url() . 'agent-leads-view' ?>">All Leads</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!--task sec start -->
					<div class="tasksec">
						<div class="taskhead">
							<div class="theadpara">
								<h3>Task & Events</h3>
								<p>lorem ipsum dolor sum pumet</p>
							</div>
						</div>
						<!-- <div class="taskbody">
							<div class="row">
								<div class="col-12 col-md-6 col-lg-6 col-xl-3">
									<div class="taskbox">
										<div class="taskboxhead">
											<img src="<?= base_url() . 'assets/img/velora/icon-tasks.svg' ?>" alt="" class="taskimg img-fluid" />
											<div class="taskheading">
												<h6>Task Name</h6>
											</div>
										</div>
										<h2>Design Dashboard Management Restaurant - Singapore</h2>
										<label for="agname">Assign to:</label>
										<small id="agname">John</small>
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
											<img src="<?= base_url() . 'assets/img/velora/icon-tasks.svg' ?>" alt="" class="taskimg img-fluid" />
											<div class="taskheading">
												<h6>Task Name</h6>
											</div>
										</div>
										<h2>Design Dashboard Management Restaurant - Singapore</h2>
										<label for="agname">Assign to:</label>
										<small id="agname">John</small>
										<div class="progress progress3">
											<div class="progress-bar progress-bar3" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
										</div>
										<div class="taskdonebox">
											<p><strong>1</strong> Task Pending</p>
											<p>Due Date: 12/05/2020</p>
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6 col-lg-6 col-xl-3">
									<div class="taskbox">
										<div class="taskboxhead">
											<img src="<?= base_url() . 'assets/img/velora/icon-tasks.svg' ?>" alt="" class="taskimg img-fluid" />
											<div class="taskheading">
												<h6>Task Name</h6>
											</div>
										</div>
										<h2>Design Dashboard Management Restaurant - Singapore</h2>
										<label for="agname">Assign to:</label>
										<small id="agname">John</small>
										<div class="progress progress4">
											<div class="progress-bar progress-bar4" role="progressbar" style="width: 10%" aria-valuenow="10aria-valuemin=" 0" aria-valuemax="100">
											</div>
										</div>
										<div class="taskdonebox">
											<p><strong>1</strong> Task Over due</p>
											<p>Due Date: 12/05/2020</p>
										</div>
									</div>
								</div>
							</div>
						</div> -->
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
											<small id="agname"><?= $_SESSION['agent_username'] ?></small>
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
							<!-- <div class="col-12 col-md-12 col-lg-12">
								<div class="calenderwrap">
									<div id='calendar'></div>
								</div>
							</div> -->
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

					<div class="usertablehead">
						<div class="userheadings">
							<h3>Recent Leads</h3>
							<p>You can manage leads</p>
						</div>
					</div>

					<?php
					// echo "<pre>";
					// print_r($leads->result_array());

					?>

					<div class="usertable btnstyle">
						<div class="usertablewrap table-responsive">
							<table id="myTable" class="display" cellspacing="0" style="width: 100%;">
								<thead>
									<tr>
										<!-- <th><input type="checkbox" id="selectAll"></th> -->
										<th>EMAIL</th>
										<th>INFO</th>
										<th>ROLE</th>
									</tr>
								</thead>
								<tbody>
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
											if (true) {
												echo '<td><small class="customer">Assigned</small></td>';
											} else {
												echo '<td><small class="administrator">Un Assigned</small></td>';
											}
											?>
										</tr>
									<?php } ?>

								</tbody>
							</table>
						</div>
					</div>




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
	// calender 
	// document.addEventListener('DOMContentLoaded', function() {
	// 	var calendarEl = document.getElementById('calendar');
	// 	var calendar = new FullCalendar.Calendar(calendarEl, {
	// 		height: 700,
	// 		initialView: 'dayGridMonth',
	// 		initialDate: '<?php echo date("Y-m-d", time()); ?>',

	// 		headerToolbar: {
	// 			right: 'prev,next today',
	// 			left: 'title',
	// 			center: 'dayGridMonth,timeGridWeek,timeGridDay'
	// 		},
	// 		events: [{
	// 				title: 'All Day Event',
	// 				start: '2023-09-02T00:00:00',
	// 				end: '2023-09-05T23:59:59',
	// 				className: 'category-event' // Assign the category class to the event
	// 			},
	// 			{
	// 				title: 'Holiday Event',
	// 				start: '2023-09-25T10:00:00',
	// 				end: '2023-09-27T17:30:00',
	// 				className: 'category-conference'
	// 			},
	// 			{
	// 				title: 'Birthday Event',
	// 				start: '2023-09-18T15:00:00',
	// 				end: '2023-09-19T16:30:00',
	// 				className: 'category-meeting'
	// 			}
	// 			// Add more events with appropriate categories and class names

	// 		],
	// 		eventContent: function(arg) {
	// 			function formatEventTime(event) {
	// 				return `${moment(event.start).format('h:mm A')} - ${moment(event.end).format('h:mm A')}`;
	// 			}

	// 			return {
	// 				html: `
	// 					<div class="fc-event-main">
	// 						<div class="fc-event-title">${arg.event.title}</div>
	// 						<div class="fc-event-time">${formatEventTime(arg.event)}</div>
	// 					</div>
	// 					`,
	// 			};
	// 		},
	// 		editable: false,
	// 		droppable: false,
	// 		eventMouseEnter: function(info) {
	// 			// Create and show the tooltip
	// 			var tooltip = document.createElement('div');
	// 			tooltip.className = 'fc-event-tooltip';
	// 			tooltip.innerHTML = info.event.title;
	// 			document.body.appendChild(tooltip);

	// 			// Position the tooltip
	// 			var rect = info.el.getBoundingClientRect();
	// 			tooltip.style.top = (rect.top + window.scrollY - tooltip.offsetHeight - 5) + 'px';
	// 			tooltip.style.left = (rect.left + window.scrollX + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
	// 		},
	// 		eventMouseLeave: function(info) {
	// 			// Remove the tooltip when leaving the event
	// 			var tooltip = document.querySelector('.fc-event-tooltip');
	// 			if (tooltip) {
	// 				document.body.removeChild(tooltip);
	// 			}
	// 		}
	// 	});

	// 	calendar.render();
	// });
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
	// 				barThickness: "40", // Thin bars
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
					backgroundColor: "#2453d6", // Blue columns
					barThickness: "40", //  Adjust as needed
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
<script>
	$(".check").click(function() {
		$("#dateRangePicker2").toggleClass("active");
		$('.seprate').toggleClass('d-none')
		$("#leadscount2").toggleClass('d-none')
		$("#completedtaskscount2").toggleClass('d-none')
		$("#totaltaskscount2").toggleClass('d-none')
		$(".calicon2").toggleClass("active");
	});
</script>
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
<?php
foreach ($leads_arr as $key => $row) {
	unset($leads_arr[$key]['log']);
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
		let tasks = '<?= addslashes(json_encode($tasks)) ?>'

		// Optionally, listen for the 'apply.daterangepicker' event to get the selected range
		$('#dateRangePicker').on('apply.daterangepicker', function(ev, picker) {
			$('.hemlo1').text('')
			var leads_arr = JSON.parse(leads)
			var tasks_arr = JSON.parse(tasks)

			var leads_arr = leads_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var assigned = leads_arr.filter(function(item) {
				return item.assign_to != null;
			});
			var unassigned = leads_arr.filter(function(item) {
				return item.assign_to == null;
			});
			var tasks_arr = tasks_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var completedtasks = tasks_arr.filter(function(item) {
				return item.is_completed != null;
			});
			$.each(tasks_arr, function(index, item) {
				console.log(item); // Log each even number
			});
			$("#leadscount").text(leads_arr.length)
			$("#totaltaskscount").text(tasks_arr.length)
			$("#completedtaskscount").text(completedtasks.length)
			$("#prendingtaskscount").text(tasks_arr.length - completedtasks.length)
			var taskrate = ((completedtasks.length / tasks_arr.length) * 100).toFixed(2);
			if (taskrate == "NaN") {
				taskrate = "0.00"
			}
			$("#tasksrate").text(taskrate + '%')

			let tskcmp = ((completedtasks.length / parseFloat($("#totaltaskscount").text())) * 100).toFixed(2);

			if (parseFloat($("#totaltaskscount").text()) >= completedtasks.length) {
				$("#completedtaskscount").siblings('.hemlo1').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(tskcmp) + '%</p></div>')
			} else {
				$("#completedtaskscount").siblings('.hemlo1').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(tskcmp) + '%</p></div>')
			}

		});

		$('#dateRangePicker2').on('apply.daterangepicker', function(ev, picker) {
			$('.hemlo').text('')
			var leads_arr = JSON.parse(leads)
			var tasks_arr = JSON.parse(tasks)

			var leads_arr = leads_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var assigned = leads_arr.filter(function(item) {
				return item.assign_to != null;
			});
			var unassigned = leads_arr.filter(function(item) {
				return item.assign_to == null;
			});
			var tasks_arr = tasks_arr.filter(function(item) {
				return item.created_at >= picker.startDate.format('YYYY-MM-DD 00:00:00') && item.created_at <= picker.endDate.format('YYYY-MM-DD 24:00:00');
			});
			var completedtasks = tasks_arr.filter(function(item) {
				return item.is_completed != null;
			});
			$.each(tasks_arr, function(index, item) {
				console.log(item); // Log each even number
			});
			$("#leadscount2").text(leads_arr.length)
			$("#totaltaskscount2").text(tasks_arr.length)
			$("#completedtaskscount2").text(completedtasks.length)
			$("#prendingtaskscount2").text(tasks_arr.length - completedtasks.length)
			var taskrate = ((completedtasks.length / tasks_arr.length) * 100).toFixed(2);
			if (taskrate == "NaN") {
				taskrate = "0.00"
			}
			$("#tasksrate2").text(taskrate + '%')


			// let keads = (((((parseFloat($("#leadscount").text()) - leads_arr.length) / leads_arr.length) * 100).toFixed(2) == 'Infinity') ? '100' : (((parseFloat($("#leadscount").text()) - leads_arr.length) / Math.max(leads_arr.length, parseFloat($("#leadscount").text())) * 100).toFixed(2)))
			// keads = (((((parseFloat($("#leadscount").text()) - leads_arr.length) / leads_arr.length) * 100).toFixed(2) == 'NaN') ? '100' : (((parseFloat($("#leadscount").text()) - leads_arr.length) / Math.max(leads_arr.length, parseFloat($("#leadscount").text())) * 100).toFixed(2)))
			// // let kall = (((((parseFloat($("#callcount").text()) - calls_arr.length) / calls_arr.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#callcount").text()) - calls_arr.length) /  Math.max(calls_arr.length, parseFloat($("#callcount").text())) * 100).toFixed(2)))
			// let tsk = (((((parseFloat($("#totaltaskscount").text()) - tasks_arr.length) / tasks_arr.length) * 100).toFixed(2) == 'Infinity') ? '100' : (((parseFloat($("#totaltaskscount").text()) - tasks_arr.length) / Math.max(tasks_arr.length, parseFloat($("#totaltaskscount").text())) * 100).toFixed(2)))
			// tsk = (((((parseFloat($("#totaltaskscount").text()) - tasks_arr.length) / tasks_arr.length) * 100).toFixed(2) == 'NaN') ? '100' : (((parseFloat($("#totaltaskscount").text()) - tasks_arr.length) / Math.max(tasks_arr.length, parseFloat($("#totaltaskscount").text())) * 100).toFixed(2)))
			// let tskcmp = (((((parseFloat($("#completedtaskscount").text()) - completedtasks.length) / completedtasks.length) * 100).toFixed(2) == 'Infinity') ? '100' : (((parseFloat($("#completedtaskscount").text()) - completedtasks.length) / Math.max(completedtasks.length, parseFloat($("#completedtaskscount").text())) * 100).toFixed(2)))
			let tskcmp = ((completedtasks.length / parseFloat($("#totaltaskscount2").text())) * 100).toFixed(2);
			// let assignedkount = (((((parseFloat($("#actionedleadcount").text()) - assigned.length) / assigned.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#actionedleadcount").text()) - assigned.length) /  Math.max(assigned.length, parseFloat($("#actionedleadcount").text())) * 100).toFixed(2)))
			// let unassignedkount = (((((parseFloat($("#uactionedleadcount").text()) - unassigned.length) / unassigned.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#uactionedleadcount").text()) - unassigned.length) /  Math.max(unassigned.length, parseFloat($("#uactionedleadcount").text())) * 100).toFixed(2)))
			// let emailkount = (((((parseFloat($("#emailcount").text()) - emails_arr.length) / emails_arr.length) * 100).toFixed(2) == 'Infinity')? '100' : (((parseFloat($("#emailcount").text()) - emails_arr.length) /  Math.max(emails_arr.length, parseFloat($("#emailcount").text())) * 100).toFixed(2)))


			// if (parseFloat($("#leadscount").text()) <= leads_arr.length) {
			// 	$("#leadscount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(keads) + '%</p></div>')
			// } else {
			// 	$("#leadscount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(keads) + '%</p></div>')
			// }

			if (parseFloat($("#totaltaskscount2").text()) <= completedtasks.length) {
				$("#completedtaskscount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(tskcmp) + '%</p></div>')
			} else {
				$("#completedtaskscount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(tskcmp) + '%</p></div>')
			}

			// if (parseFloat($("#totaltaskscount").text()) <= completedtasks.length) {
			// 	$("#totaltaskscount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(tsk) + '%</p></div>')
			// } else {
			// 	$("#totaltaskscount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(tsk) + '%</p></div>')
			// }

			// if (parseFloat($("#smscount").text()) <= leads_arr.length) {
			// 	$("#smscount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(smskount) + '%</p></div>')
			// } else {
			// 	$("#smscount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(smskount) + '%</p></div>')
			// }

			// if (parseFloat($("#actionedleadcount").text()) <= leads_arr.length) {
			// 	$("#actionedleadcount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			// } else {
			// 	$("#actionedleadcount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(assignedkount) + '%</p></div>')
			// }

			// if (parseFloat($("#uactionedleadcount").text()) <= leads_arr.length) {
			// 	$("#uactionedleadcount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(unassignedkount) + '%</p></div>')
			// } else {
			// 	$("#uactionedleadcount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(unassignedkount) + '%</p></div>')
			// }

			// if (parseFloat($("#emailcount").text()) <= leads_arr.length) {
			// 	$("#emailcount2").siblings('.hemlo').append('<div class="updown rise"><i class="bi bi-arrow-up-short"></i> <p>' + Math.abs(emailkount) + '%</p></div>')
			// } else {
			// 	$("#emailcount2").siblings('.hemlo').append('<div class="updown"><i class="bi bi-arrow-down-short"></i> <p>' + Math.abs(emailkount) + '%</p></div>')
			// }

		});
	});
</script>