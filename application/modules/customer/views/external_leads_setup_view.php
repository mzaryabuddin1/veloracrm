<?php
// echo "<pre>";
// print_r($_SESSION);
// exit;
$pagetab = 'External Leads';
$pagename = 'External Leads';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
	.cardbtnwrap .btn-group .btn-secondary {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
	}
	.cardbtnwrap .btn-group .btn-secondary:hover, .cardbtnwrap .btn-group .btn-secondary:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
	}
	.btn-primary, .pagination .page-item.active .page-link{
        background-color: #2453d6 !important;
        box-shadow: none !important;
        border-color: #2453d6 !important;
    }
    .btn-primary:hover{
        background-color: #2453d6bd !important;
    }
    .btn-primary:focus, #myTable_filter input:hover, .btn-primary  {
        border-color: #2453d6 !important;
    }
    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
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
						<?= $pagename; ?>
					</h1>
				</div>
			</div>
		</div>
		<!-- /Page Header -->
		<!-- Table -->
		<div class="card mt-3 cardbtnwrap">
			<div class="card-header d-flex justify-content-end">
				<?php if(isset($_SESSION['facebook_access_token']) && isset($_SESSION['token_expire_date'])) : ?>
					<button type="button" class="btn btn-primary gptbtn" data-bs-toggle="modal" data-bs-target="#gptmodal">Form ID</button>
				<?php endif; ?>
				<?php if(!isset($_SESSION['facebook_access_token']) && !isset($_SESSION['token_expire_date'])) : ?>
					<a href="https://www.facebook.com/v19.0/dialog/oauth?client_id=<?= FB_APP_ID ?>&amp;redirect_uri=<?= rawurlencode(FB_REDIRECT_URI) ?>&amp;scope=pages_show_list,ads_read,leads_retrieval,pages_manage_metadata,pages_manage_ads" class="btn btn-primary">Connect Facebook</a>
				<?php elseif ($_SESSION['token_expire_date'] <= date('Y-m-d H:i:s')) : ?>
					<a href="https://www.facebook.com/v19.0/dialog/oauth?client_id=<?= FB_APP_ID ?>&amp;redirect_uri=<?= rawurlencode(FB_REDIRECT_URI) ?>&amp;scope=pages_show_list,ads_read,leads_retrieval,pages_manage_metadata,pages_manage_ads" class="btn btn-primary">Reconnect Facebook</a>
				<?php else : ?>
					<button disabled class="btn btn-success">Connected</button>
				<?php endif; ?>
			</div>
			<div class="card-body table-responsive">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>Form-ID</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach($form_ids as $row) : ?>
							<tr>
								<td><?= $i ?></td>
								<td><?= $row['form_id'] ?></td>
								<td><button class="btn btn-sm btn-danger delbtn" data-id="<?= $row['id'] ?>">Delete</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<!-- /Table -->
	</div>
</div>

<!-- GPT Modal -->
<div class="modal fade" id="gptmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="gptmodalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form id="regstr">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="gptmodalLabel">Add Form-ID</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="alert alert-danger d-none" id="gptmodalError" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">Form-ID<span class="text-danger">*</span></label>
						<input type="text" class="form-control modaltextarea" name="form_id" id="form_id" required></input>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="gptmodalSpinner">
						<button class="btn btn-primary" type="button" disabled>
							<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
							Adding...
						</button>
					</div>
					<button type="submit" id="form_id_submit" class="btn btn-primary">ADD</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>
<script>
	$(document).ready(function() {
		$("#openModalBtn").click(()=>{
			$('#myModal').modal('show');
		})

		$('#dtable').DataTable({
			dom: 'Bfrtip',
			language: {
				search: '',
				searchPlaceholder: "Search..."
			},
			pageLength: 25,
			responsive: true,
			buttons: [
				'copy',
				'excel',
				'csv'
			],
			// order: [
			// 	[0, 'asc']
			// ]
		});
	});

	$(function() {
        $("#regstr").on("submit", function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            $.ajax({
                url: "<?php echo base_url() . "customer-save-facebook-form"; ?>",
                type: "post",
                data: formdata,
                processData: false, // tell jQuery not to process the data
                contentType: false, // tell jQuery not to set contentType
                cache: false,
                beforeSend: function() {
                    $(":submit").prop("disabled", true);
                    $(":submit").addClass("d-none");
                    $("#gptmodalSpinner").removeClass("d-none");
                    $("#error").addClass("d-none");
                },
                success: function(res) {
                    let obj = JSON.parse(res);
                    if (obj.error) {
                        $("#error").html(obj.error);
                        $("#error").removeClass("d-none");
                        $("#gptmodalSpinner").addClass("d-none");
                        $(":submit").removeClass("d-none");
                        toastr.error("Please check errors list!", "Error");
                        $(window).scrollTop(0);
                    } else if (obj.success) {
                        $("#gptmodalSpinner").addClass("d-none");
                        toastr.success("Success!", "Hurray");
                        setTimeout(function() {
                            window.location = '<?php echo base_url() . 'customer-external-lead-setup' ?>';
                        }, 1000);
                    } else {
                        $("#gptmodalSpinner").addClass("d-none");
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
                    $("#gptmodalSpinner").addClass("d-none");
                    $(":submit").prop("disabled", false);
                    $(":submit").removeClass("d-none");
                }
            })
        })

        $(".delbtn").on("click", function(e) {
            e.preventDefault();
			var id = $(this).data('id')
            $.ajax({
                url: "<?php echo base_url() . "customer-delete-facebook-form"; ?>",
                type: "post",
                data: {id: id},
                // processData: false, // tell jQuery not to process the data
                // contentType: false, // tell jQuery not to set contentType
                // cache: false,
                beforeSend: function() {
                    $(":submit").prop("disabled", true);
                    $(":submit").addClass("d-none");
                    $("#gptmodalSpinner").removeClass("d-none");
                    $("#error").addClass("d-none");
                },
                success: function(res) {
                    let obj = JSON.parse(res);
                    if (obj.error) {
                        $("#error").html(obj.error);
                        $("#error").removeClass("d-none");
                        $("#gptmodalSpinner").addClass("d-none");
                        $(":submit").removeClass("d-none");
                        toastr.error("Please check errors list!", "Error");
                        $(window).scrollTop(0);
                    } else if (obj.success) {
                        $("#gptmodalSpinner").addClass("d-none");
                        toastr.success("Success!", "Hurray");
                        setTimeout(function() {
                            window.location = '<?php echo base_url() . 'customer-external-lead-setup' ?>';
                        }, 1000);
                    } else {
                        $("#gptmodalSpinner").addClass("d-none");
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
                    $("#gptmodalSpinner").addClass("d-none");
                    $(":submit").prop("disabled", false);
                    $(":submit").removeClass("d-none");
                }
            })
        })
    })

	
</script>