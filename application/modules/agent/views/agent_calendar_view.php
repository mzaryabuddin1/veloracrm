<?php
$pagetab = 'Task';
$pagename = 'Calendar';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

<!-- Calendar CSS -->
<link href="<?= base_url() ?>assets/vendors/fullcalendar/main.min.css" rel="stylesheet" type="text/css" />
<style>
    .calendarapp-wrap .calendarapp-content .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-top .fc-daygrid-day-number {
    background: #2453d6;
}
.btn-outline-primary.disabled, .btn-outline-primary:disabled {
    background-color: #2453d6;
    border-color: #2453d6;
}
.comment_heading strong {
    text-align: center;
    display: block;
    padding: 5px 0px;
    border-bottom: 1px solid #ccc;
    background: #2453d6;
    color: #fff;
}
.event_comments {
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
    overflow: hidden;
    margin-top: 50px;
}
.comments_body p {
    padding: 7px 10px;
    margin: 8px 8px 8px 0px;
    border-radius: 0px 7px 7px 0px;
    border: 2px solid #ccc;
    background: #f0f0f0;
    font-size: 15px;
}
.comments_body {
    height: 300px;
    overflow-y: scroll;
    overflow-x: hidden;
    padding: 10px 0px;
}
/* width */
.comments_body::-webkit-scrollbar {
  width: 5px;
}

/* Track */
.comments_body::-webkit-scrollbar-track {
  background: #f1f1f1;
}

/* Handle */
.comments_body::-webkit-scrollbar-thumb {
  background: #2453d6;
  border-radius: 10px;
}
.inputchatwrap {
    display: flex;
    align-items: center;
    border-top: 1px solid #ccc;
    padding: 10px 4px;
    gap: 4px;
}
.inputchatwrap button, .inputchatwrap button:hover, .inputchatwrap button:active {
    background: #2453d6!important;
    border: 0!important;
    box-shadow: none!important;
}
.inputchatwrap input:focus, .inputchatwrap input:hover {
    border-color: #2453d6 !important;
    box-shadow: none!important;
}
</style>
<!-- Calendar Drawer -->
<div class="hk-drawer calendar-drawer drawer-right">
	<div>
		<div class="drawer-header">
			<div class="drawer-header-action">
				<button type="button" class="drawer-close btn-close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
		</div>
		<div class="drawer-body">
			<div data-simplebar class="nicescroll-bar">
				<div class="drawer-content-wrap">
					<div class="event-head mb-4">
						<span class="badge badge-violet badge-indicator badge-indicator-xl flex-shrink-0 me-2"></span>
						<div>
							<div class="event-name">Jampack Team Meet</div>
							<span>Event</span>
						</div>
					</div>
					<ul class="event-detail">
						<li>
							<span class="ev-icon-wrap"><span class="feather-icon"><i data-feather="calendar"></i></span></span>
							<span id="dates"></span>
						</li>
						<li>
							<span class="ev-icon-wrap"><span class="feather-icon"><i data-feather="menu"></i></span></span>
							<span id="description"></span>
						</li>
						<li>
							<div class="alert alert-danger d-none" role="alert" id="error"></div>
						</li>
						<li>
							<!-- <span class="feather-icon"><i data-feather="cpu"></i></span> -->
							<span class="ev-icon-wrap">-</span>
							<div class="text-center d-none" id="spinner">
								<div class="spinner-border" role="status">
									<span class="sr-only">Loading...</span>
								</div>
							</div>
							<button class="btn btn-sm btn-success" id="markcomplete">Mark As Complete</button>
						</li>
					</ul>
					<div class="alert alert-danger d-none" role="alert" id="error2"></div>
					<div class="event_comments">
					    <div class="comment_heading">
					        <strong>Comments</strong>
					    </div>
					    <div class="comments_body">
					        <p class="coment1">lorem ipsum hello</p>
					        <p class="coment1">lorem ipsum hello lorem ipsum hello lorem ipsum hello lorem ipsum hello</p>
					        <p class="coment1">lorem ipsum lorem ipsum hello hello</p>
					        <p class="coment1">lorem ipsumlorem ipsum hello hello</p>
					        <p class="coment1">lorem ipsum hello</p>
					        <p class="coment1">lorem ipsum hello</p>
					    </div>
					    <form class="inputchatwrap" id="comments-form">
                            <input type="text" class="form-control d-none" id="comment-task-id" name="id" hidden>
                            <input type="text" class="form-control d-none" id="comment-task-lead-id" name="lead_id" hidden>
                            <input type="text" class="form-control" id="inputchat" name="comments" placeholder="write comments">
							<div class="text-center d-none" id="spinner2">
								<div class="spinner-border" role="status">
									<span class="sr-only">Loading...</span>
								</div>
							</div>
                            <button type="submit" class="btn btn-primary">Send</button>
                        </form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /Calendar Drawer -->

<!-- Main Content -->
<div class="hk-pg-wrapper pb-0">
	<!-- Page Body -->
	<div class="hk-pg-body py-0">
		<div class="calendarapp-wrap">
			<div class="calendarapp-content" style="padding-left: 0 !important;">
				<div id="calendar" class="w-100"></div>
			</div>
		</div>
	</div>
	<!-- /Page Body -->
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>

<script src="<?= base_url() ?>assets/vendors/fullcalendar/main.min.js"></script>
<script>

$("#comments-form").on('submit', function(e){
		e.preventDefault()
		var formdata = new FormData(this)

		$.ajax({
			url: "<?php echo base_url() . 'agent-add-task-comment'; ?>",
			type: "post",
			data: formdata,
			processData: false, // Prevent jQuery from processing the data
    		contentType: false, // Prevent jQuery from setting the Content-Type header
			beforeSend: function() {
				$(":submit").prop("disabled", true);
				$(":submit").addClass("d-none");
				$("#spinner2").removeClass("d-none");
				$("#error2").addClass("d-none");
			},
			success: function(res) {
				let obj = JSON.parse(res);
				if (obj.error) {
					$("#error2").html(obj.error);
					$("#error2").removeClass("d-none");
					$("#spinner2").addClass("d-none");
					$(":submit").removeClass("d-none");
					toastr.error("Please check errors list!", "Error");
					$(window).scrollTop(0);
				} else if (obj.success) {
					$("#spinner2").addClass("d-none");
					$(":submit").prop("disabled", false);
					$(":submit").removeClass("d-none");
					toastr.success("Success!", "Comment Added!");
					setTimeout(function() {
						window.location = '<?php echo base_url() . 'agent-calender-view' ?>';
					}, 1000);
				} else {
					$("#spinner2").addClass("d-none");
					$(":submit").prop("disabled", false);
					$(":submit").removeClass("d-none");
					toastr.error("Something bad happened!", "Error");
					$(window).scrollTop(0);
				}

				$(":submit").prop("disabled", false);
			},
			error: function(error) {
				toastr.error("Error while sending request to server!", "Error");
				$(window).scrollTop(0);

				$("#spinner").addClass("d-none");
				$(":submit").prop("disabled", false);
				$(":submit").removeClass("d-none");
			}
		})

	})


	/*Full Calendar Init*/
	//Small Calendar
	$('input[name="calendar"]').daterangepicker({
		singleDatePicker: true,
		showDropdowns: false,
		minYear: 1901,
		"cancelClass": "btn-secondary",
		autoApply: true,
		parentEl: "#inline_calendar",
	});
	/* Single Date*/
	$('input[name="single-date-pick"]').daterangepicker({
		singleDatePicker: true,
		startDate: moment().startOf('hour'),
		showDropdowns: true,
		minYear: 1901,
		"cancelClass": "btn-secondary",
		locale: {
			format: 'YYYY-MM-DD'
		}
	});
	$('input[name="calendar"]').trigger("click");


	var curYear = moment().format('YYYY'),
		curMonth = moment().format('MM');

		function formatTime(timeText) {
			if (timeText.includes('a')) {
				return timeText.replace('a', 'AM ');
			} else if (timeText.includes('p')) {
				return timeText.replace('p', 'PM ');
			}
			return timeText;
		}

	document.addEventListener('DOMContentLoaded', function() {
		var data = '<?php
					$arr = [];
					for ($i = 0; $i < sizeof($data); $i++) {
						$obj = new stdClass();
						$obj->id = $data[$i]['id'];
						$obj->lead_id = 0;
						$obj->backgroundColor = $data[$i]['color'];
						$obj->borderColor = $data[$i]['color'];
						$obj->title = ucfirst($data[$i]['task_heading']);
						$obj->description = ucfirst($data[$i]['task_description']);
						$obj->start = $data[$i]['from_date'];
						$obj->end = $data[$i]['to_date'];
						$obj->is_completed = $data[$i]['is_completed'];

						$comments = json_decode($data[$i]['comments'], true); // Decode to array
						if (is_array($comments)) {
							$obj->comments = $comments; // Assign decoded comments array directly
						} else {
							// Handle potential errors during decoding (optional)
							$obj->comments = []; // Set to empty array as a fallback
						}

						array_push($arr, $obj);
					}
					for ($i = 0; $i < sizeof($leadstasksdata); $i++) {
						$obj = new stdClass();
						$obj->id = $leadstasksdata[$i]['id'];
						$obj->lead_id = $leadstasksdata[$i]['lead_id'];
						$obj->backgroundColor = $leadstasksdata[$i]['color'];
						$obj->borderColor = $leadstasksdata[$i]['color'];
						$obj->title = ucfirst($leadstasksdata[$i]['task_heading']);
						$obj->description = ucfirst($leadstasksdata[$i]['task_description']);
						$obj->start = $leadstasksdata[$i]['from_date'];
						$obj->end = $leadstasksdata[$i]['to_date'];
						$obj->is_completed = $leadstasksdata[$i]['is_completed'];

						$comments = json_decode($leadstasksdata[$i]['comments'], true); // Decode to array
						if (is_array($comments)) {
							$obj->comments = $comments; // Assign decoded comments array directly
						} else {
							// Handle potential errors during decoding (optional)
							$obj->comments = []; // Set to empty array as a fallback
						}

						array_push($arr, $obj);
					}
					echo addslashes(json_encode($arr));
					?>'
		var data = JSON.parse(data);
		console.log(data)
		var calendarEl = document.getElementById('calendar'),
			calendar = new FullCalendar.Calendar(calendarEl, {
				initialView: 'dayGridMonth',
				initialDate: curYear + '-' + curMonth + '-07',
				headerToolbar: {
					left: 'prev,next today',
					center: 'title',
					right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
				},
				themeSystem: 'bootstrap',
				height: 'parent',
				droppable: false,
				editable: false,
				events: data,
				eventContent: function(arg) {
					arg.timeText = formatTime(arg.timeText);
					if (arg.event.extendedProps.toHtml) {
						return {
							html: arg.event.title,
							start: arg.event.start,
							end: arg.event.end,
							id: arg.event.id,
							lead_id: arg.event.lead_id,
						}
					}
				},
				eventClick: function(info) {
					targetEvent = info.event;
					$("#dates").html(moment(info.event.start).format("DD-MMM-YYYY") + " - " + moment(info.event.end).format("DD-MMM-YYYY"))
					$("#description").html(info.event.extendedProps.description)
					if(info.event.extendedProps.is_completed == 0){
						let lead_id = info.event.extendedProps.lead_id? info.event.extendedProps.lead_id : 0
						$('#markcomplete').attr('data-id', info.event.id);
						$('#markcomplete').attr('data-leadid', lead_id);
						$('#markcomplete').attr('disabled', false);
						$('#markcomplete').text('Mark As Complete');
					}
					else{
                        $('#markcomplete').attr('disabled', true);
                        $('#markcomplete').text('Task Completed');
                    }

					const comments = info.event.extendedProps.comments

					$("#comment-task-id").val(info.event.id)
					$("#comment-task-lead-id").val(info.event.extendedProps.lead_id? info.event.extendedProps.lead_id : 0)

					$(".comments_body").html("")
					var commentHTML = ''
					comments.forEach(element => {
						commentHTML += '<p class="coment1">'+ element['username'] +': '+ element['comment'] +'</p>'
					});
					$(".comments_body").html(commentHTML)

					$('#markcomplete').off('click')
					$("#markcomplete").on('click', function() {
						$.ajax({
							url: "<?php echo base_url() . 'agent-task-mark-completed'; ?>",
							type: "post",
							data: {
								id: $('#markcomplete').data('id'),
								lead_id: $('#markcomplete').data('leadid')
							},
							beforeSend: function() {
								$(":submit").prop("disabled", true);
								$(":submit").addClass("d-none");
								$("#spinner").removeClass("d-none");
								$("#error").addClass("d-none");
							},
							success: function(res) {
								let obj = JSON.parse(res);
								if (obj.error) {
									$("#error").html(obj.error);
									$("#error").removeClass("d-none");
									$("#spinner").addClass("d-none");
									$(":submit").removeClass("d-none");
									toastr.error("Please check errors list!", "Error");
									$(window).scrollTop(0);
								} else if (obj.success) {
									$("#spinner").addClass("d-none");
									$(":submit").prop("disabled", false);
									$(":submit").removeClass("d-none");
									toastr.success("Good Job!", "Task Completed!");
									setTimeout(function() {
										window.location = '<?php echo base_url() . 'agent-calender-view' ?>';
									}, 1000);
								} else {
									$("#spinner").addClass("d-none");
									$(":submit").prop("disabled", false);
									$(":submit").removeClass("d-none");
									toastr.error("Something bad happened!", "Error");
									$(window).scrollTop(0);
								}

								$(":submit").prop("disabled", false);
							},
							error: function(error) {
								toastr.error("Error while sending request to server!", "Error");
								$(window).scrollTop(0);

								$("#spinner").addClass("d-none");
								$(":submit").prop("disabled", false);
								$(":submit").removeClass("d-none");
							}
						})
					})
				}
			});
		calendar.render();
		var targetDrawer = '.hk-drawer.calendar-drawer',
			targetEvent;
		$(document).on("click", ".calendarapp-wrap .fc-daygrid-event", function(e) {
			$(targetDrawer).css({
				"border": "none",
				"box-shadow": "0 8px 10px rgba(0, 0, 0, 0.1)"
			}).addClass('drawer-toggle');
			$('.calendar-drawer').find('.event-name').text($(this).text());
			return false;
		});

	});

	/*Extra Costomization*/
	setTimeout(function() {
		// $('.fc-header-toolbar').append('<div class="hk-sidebar-togglable"></div>');
		$('.fc-today-button').removeClass('btn-primary').addClass('btn-outline-primary');
		$('.fc-dayGridMonth-button,.fc-timeGridWeek-button,.fc-timeGridDay-button,.fc-listWeek-button').removeClass('btn-primary').addClass('btn-outline-light d-md-inline-block d-none');
		$('.fc-prev-button,.fc-next-button').addClass('btn-icon btn-flush-dark btn-rounded flush-soft-hover').find('.fa').addClass('icon');
		$('.fc-toolbar-chunk:nth-child(3)').append('<a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover hk-navbar-togglable" href="#" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Collapse"><span class="icon"><span class="feather-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-up"><polyline points="18 15 12 9 6 15"></polyline></svg></span><span class="feather-icon d-none"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg></span></span></a>');
		$('.fc-prev-button,.fc-next-button').addClass('btn-icon btn-flush-dark btn-rounded flush-soft-hover').find('.fa').addClass('icon');
	}, 100);
</script>