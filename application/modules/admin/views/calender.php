<?php
$pagetab = 'Users';
$pagename = 'Admins';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

<!-- Calendar CSS -->


<!-- Main Content -->
<div class="hk-pg-wrapper pb-0">
	<!-- Page Body -->
	<div class="hk-pg-body py-0">
		<div class="calendarapp-wrap">
			<div class="calendarapp-content">
				<div id="calendar" class="w-100"></div>
			</div>
		</div>
	</div>
	<!-- /Page Body -->
</div>
<!-- /Main Content -->


<?php require('common/footer.php'); ?>

<script>
	$(document).ready(function() {
		$('#calendar').fullCalendar({
			// ... other configuration options ...
			header: {
				left: '', // Remove the left part of the header
				center: 'title', // Keep the title in the center
				right: '', // Remove the right part of the header
			},
			events: [],
			// ... other configuration options ...
		});
	});
</script>