</div>
<!-- /Wrapper -->
<!-- Page Footer -->
<div class="hk-footer border-0 d-none">
	<footer class="container-xxl footer">
		<div class="row">
			<div class="col-xl-8 text-center">
				<p class="footer-text pb-0"><span class="copy-text">&copy; <?= date('Y') ?> <?= APP_NAME ?>.</span> <?= maker_credit() ?></p>
			</div>
		</div>
	</footer>
</div>
<!-- / Page Footer -->


<!-- jQuery -->
<script src="<?= base_url() ?>assets/vendors/jquery/dist/jquery.min.js"></script>

<!-- TOAST -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
	<script>
		// Set the options that I want
		toastr.options = {
			"closeButton": true,
			"newestOnTop": false,
			"progressBar": true,
			"positionClass": "toast-top-right",
			"preventDuplicates": false,
			"onclick": null,
			"showDuration": "300",
			"hideDuration": "1000",
			"timeOut": "5000",
			"extendedTimeOut": "1000",
			"showEasing": "swing",
			"hideEasing": "linear",
			"showMethod": "fadeIn",
			"hideMethod": "fadeOut"
		}
	</script>

<!-- Bootstrap Core JS -->
<script src="<?= base_url() ?>assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- FeatherIcons JS -->
<script src="<?= base_url() ?>assets/dist/js/feather.min.js"></script>

<!-- Fancy Dropdown JS -->
<script src="<?= base_url() ?>assets/dist/js/dropdown-bootstrap-extended.js"></script>

<!-- Simplebar JS -->
<script src="<?= base_url() ?>assets/vendors/simplebar/dist/simplebar.min.js"></script>

<!-- Data Table JS -->
<!-- <script src="<?= base_url() ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
	<script src="<?= base_url() ?>assets/vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
	<script src="<?= base_url() ?>assets/vendors/datatables.net-select/js/dataTables.select.min.js"></script> -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<!-- Daterangepicker JS -->
<script src="<?= base_url() ?>assets/vendors/moment/min/moment.min.js"></script>
<script src="<?= base_url() ?>assets/vendors/daterangepicker/daterangepicker.js"></script>
<script src="<?= base_url() ?>assets/dist/js/daterangepicker-data.js"></script>

<!-- Amcharts Maps JS -->
<!-- <script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4/core.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4/maps.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4-geodata/worldLow.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4-geodata/worldHigh.js"></script>
	<script src="<?= base_url() ?>assets/vendors/@amcharts/amcharts4/themes/animated.js"></script> -->


<!-- Init JS -->
<script src="<?= base_url() ?>assets/dist/js/init.js"></script>
<script src="<?= base_url() ?>assets/dist/js/chips-init.js"></script>
</body>

</html>