<?php
$pagetab = 'Leads';
$pagename = 'Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>

<!-- Main Content -->
<div class="hk-pg-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="hk-pg-header pg-header-wth-tab pt-7">
			<div class="d-flex">
				<div class="flex-1">
					<h1 class="pg-title">
						Lead Tracking Data
					</h1>
				</div>
			</div>
		</div>
		<!-- /Page Header -->
		<!-- Table -->

		<?php if($data['log']) {?>
			<?php $arr = json_decode($data['log'], true); $arr = array_reverse($arr);?>
			
			<div class="container-fluid mt-5 mb-5">
				<div class="row">
					<div class="col-md-6">
						<h4>Latest Track</h4>
						<ul class="timeline">
							<?php foreach($arr as $row): ?>
								<li>
									<a href="#"><?= $row['heading'] . ' ' . date('d-M-Y h:i A',strtotime($row['affected_at']))?></a>
									<p><?= 'User: ' . $row['affected_by']?></p>
									<p><?= $row['message']?>.</p>
								</li>
							<?php endforeach;?>
						</ul>
					</div>
				</div>
			</div>

			<style>
				ul.timeline {
					list-style-type: none;
					position: relative;
				}

				ul.timeline:before {
					content: ' ';
					background: #d4d9df;
					display: inline-block;
					position: absolute;
					left: 29px;
					width: 2px;
					height: 100%;
					z-index: 400;
				}

				ul.timeline>li {
					margin: 20px 0;
				    padding-left: 30px;
				}

				ul.timeline>li:before {
					content: ' ';
					background: white;
					display: inline-block;
					position: absolute;
					border-radius: 50%;
					border: 3px solid #22c0e8;
					left: 20px;
					width: 20px;
					height: 20px;
					z-index: 400;
				}
			</style>
		<?php } else {?>
			No tracking data available.
		<?php } ?>


		<!-- /Table -->
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script>

</script>