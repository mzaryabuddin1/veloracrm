<?php
$pagetab = 'Tasks';
$pagename = 'Tasks Management';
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
        box-shadow: none;
    }
</style>
<style>
.commentmodalbox .modal-header{
    background: #2453d6;
}
.commentmodalbox .modal-title{
    color: #fff;
}
.commentmodalbox .btn-close:before {
    font-size: 1.2rem;
    color: #fff !important;
    font-weight: 900;
}
.event_comments {
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
    overflow: hidden;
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
.lastcol{
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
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
				<a href="<?= base_url() . 'customer-add-task-view' ?>" class="btn btn-primary m-2">Add More</a>
			</div>
			<div class="card-body table-responsive">
				<table id="dtable" class="table table-bordered" width="100%">
					<thead>
						<tr>
							<th>S.No</th>
							<th>From</th>
							<th>To</th>
							<th>Task</th>
							<th>Description</th>
							<th>Assign To</th>
							<th>Is Completed</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php $i = 1; ?>
						<?php foreach ($data as $key => $value) : ?>
							<?php 
								$formatted_time = date('g:i A', strtotime($value['from_date']));
								// $formatted_time = str_replace(':', ' ', $formatted_time); 
								$formatted_time_to = date('g:i A', strtotime($value['to_date']));
								// $formatted_time_to = str_replace(':', ' ', $formatted_time_to); 
							?>
							<tr>
								<td><?= $i ?></td>
								<td><?= date('d-M-Y' , strtotime($value['from_date'])) . ' ' . $formatted_time ?></td>
								<td><?= date('d-M-Y' , strtotime($value['to_date'])) . ' ' . $formatted_time_to ?></td>
								<td><?= ucfirst($value['task_heading']) ?></td>
								<td><?= ucfirst($value['task_description']) ?></td>
								<td><?= (($value['agent_email'])?$value['agent_email']:'-') ?></td>
								<td><?= (($value['is_completed'])?'Yes':'No') ?></td>
								<td><?= (($value['status'])?'Active':'Inactive') ?></td>
								<td class="lastcol">
									<a href="<?= base_url() . 'customer-edit-task-view/' . $value['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
									<button class="btn btn-primary btn-sm comentbtn" data-bs-toggle="modal" data-comments='<?= $value['comments'] ?>' data-taskid="<?= $value['id'] ?>" data-bs-target="#commentModal">Comment</button>
								</td>
							</tr>
							<?php $i++; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<!-- /Table -->
	</div>
</div>

<!-- comment modal -->
<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal commentmodalbox fade" id="commentModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Comments</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="event_comments">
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
                <input type="text" class="form-control" id="inputchat" name="comments" placeholder="write comments">
				<div class="text-center d-none" id="spinner2">
					<div class="spinner-border" role="status">
						<span class="sr-only">Loading...</span>
					</div>
				</div>
                <button type="submit" class="btn btn-primary">ADD</button>
            </form>
		</div>
      </div>
      <!--<div class="modal-footer">-->
      <!--  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>-->
      <!--  <button type="button" class="btn btn-primary">Save changes</button>-->
      <!--</div>-->
    </div>
  </div>
</div>
<!-- /Main Content -->


<?php require('common/footer.php'); ?>
<script>
	$(document).ready(function() {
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


		$(".comentbtn").on('click', function(e) {
			var comments = $(this).data('comments')
			$(".comments_body").html("")

			var id = $(this).data('taskid')
			console.log(id)

			$("#comment-task-id").val(id)

			let html = ""

			comments.forEach(element => {
				html += '<p class="coment1">'+ element.username +': '+ element.comment +'</p>'
			});

			$(".comments_body").html(html)
		})

		$("#comments-form").on('submit', function(e){
			e.preventDefault()
			var formdata = new FormData(this)

			$.ajax({
				url: "<?php echo base_url() . 'customer-add-task-comment'; ?>",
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
							window.location = '<?php echo base_url() . 'customer-tasks-manage' ?>';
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


	});
</script>