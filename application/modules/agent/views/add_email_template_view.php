<?php
$pagetab = 'Template';
$pagename = 'Email Template Management';
?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>
<style>
    .hk-wrapper[data-layout="vertical"] .hk-menu .menu-content-wrap .menu-group .navbar-nav > .nav-item.active > .nav-link .svg-icon{
        filter: brightness(10);
    }
	.cardbtnwrap1 > .btn {
		background: #2453d6 !important;
		border:  1px solid #2453d6 !important;
		color: #fff !important;
        max-width: 170px;
        width: 100%;
        margin-top: 20px;
	}
	.cardbtnwrap1 > .btn:hover, .cardbtnwrap1 > .btn:active {
		background: transparent !important;
		border-color:  #2453d6 !important;
		color: #2453d6 !important;
	}
	    .form-control:focus, .form-select:focus, .form-control:hover{
        border-color: #2453d6 !important;
        box-shadow: none;
    }
    .templatebtns button img {
    max-width: 20px;
}

.templatebtns .gptbtn {
    display: flex;
    align-items: center;
    gap: 5px;
    justify-content: center;
    background: #18DDEF !important;
    border-color: #18DDEF !important;
}
.templatebtns {
    display: flex;
    justify-content: flex-end;
    gap: 20px;
}
</style>
<!-- Main Content -->
<div class="hk-pg-wrapper">
    <div class="container-fluid">
        <!-- Form -->
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-start">
                <h6>New Email Template</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-danger d-none" role="alert" id="error"></div>
                <div class="row">
                    <div class="col-md-12">
                        <form id="regstr">
                            <div class="form-row">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="form-label">Template Name <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter your template name" name="template_name" type="text" required>
                                    </div>
                                    <div class="form-group col-md-8">
                                        <label class="form-label">Subject <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Enter subject" name="subject" type="text" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label">Content <span class="text-danger">*</span> 
                                        <span>Use: </span> <span class="text-dark">
                                            <a id="fullnameBtn2" href="javascript:void(0)">{{fullname}}</a>
                                            <a id="emailBtn2" href="javascript:void(0)">{{email}}</a>
                                            <a id="phoneBtn2" href="javascript:void(0)">{{phone}}</a>
                                            <a id="projectBtn2" href="javascript:void(0)">{{project}}</a>
                                        </span>
                                        <div id="div_editor1"></div>
                                        <!-- <textarea class="form-control" style="white-space: pre-wrap;" placeholder="Enter Text/HTML" name="template_html" rows="20" type="text" required></textarea> -->
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="text-center d-none" id="spinner">
                                        <div class="spinner-border" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </div>
                                    <div class="col-12 cardbtnwrap1 templatebtns">
                                        <button type="button" class="btn btn-info gptbtn" data-bs-toggle="modal" data-bs-target="#gptmodal"><img src="<?= base_url() ?>assets/img/velora/icon-ai.svg" class="img-fluid"/>Chat GPT</button>
                                        <button type="submit" class="btn btn-success">ADD</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Form -->
    </div>
</div>

<!-- GPT Modal -->
<div class="modal fade" id="gptmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
	aria-labelledby="gptmodalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form id="gptmodalForm">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="gptmodalLabel">Chat GPT</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<div class="alert alert-danger d-none" id="gptmodalError" role="alert"></div>
					<div class="form-group col-md-12">
						<label class="form-label">Prompt<span class="text-danger">*</span></label>
						<textarea type="text" class="form-control modaltextarea" name="gptmodalPrompt"
							id="gptmodalPrompt" required></textarea>
						<label class="form-label">Response<span class="text-danger">*</span></label><button
							type="button" id="copyBtn" class="btn btn-primart d-none"><i
								class="fa-solid fa-clipboard"></i> Copy</button>
						<textarea type="text" class="form-control modaltextarea" rows="8" name="gptmodalContent"
							id="gptmodalContent" disabled></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<div class="text-center d-none" id="gptmodalSpinner">
						<button class="btn btn-primary" type="button" disabled>
							<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
							Generating Response...
						</button>
					</div>
					<button type="button" id="generateresponse" class="btn btn-primary">Generate</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- /Main Content -->
<?php require('common/footer.php'); ?>

<link rel="stylesheet" href="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte_theme_default.css" />
<script type="text/javascript" src="<?= base_url() . "assets/richtext/" ?>richtexteditor/rte.js"></script>
<script type="text/javascript" src='<?= base_url() . "assets/richtext/" ?>richtexteditor/plugins/all_plugins.js'></script>

<script>
    var editor1 = new RichTextEditor("#div_editor1");
</script>

<script>
    $(function () {
        $("#generateresponse").click(function () {
            var userMessage = $("#gptmodalPrompt").val();
            var data = {
                'model': 'gpt-3.5-turbo',
                'messages': [
                    { 'role': 'system', 'content': 'hi' },
                    { 'role': 'user', 'content': 'My name is ' + '<?= html_escape($_SESSION['agent_username']) ?> dont include [Your profession] ' + userMessage + ' \n make it very professional' }
                ],
                'temperature': 1,
                'max_tokens': 256,
                'top_p': 1,
                'frequency_penalty': 0,
                'presence_penalty': 0
            };
            $.ajax({
                url: 'https://api.openai.com/v1/chat/completions',
                type: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer <?= OPENAI_API_KEY ?>' // Replace with your actual OpenAI API key
                },
                data: JSON.stringify(data),
                beforeSend: function () {
                    $("#generateresponse").prop("disabled", true);
                    $("#gptmodalContent").prop("disabled", true);
                    $("#generateresponse").addClass("d-none");
                    $("#gptmodalSpinner").removeClass("d-none");
                    $("#error").addClass("d-none");
                    $("#copyBtn").addClass("d-none");
                },
                success: function (result) {
                    var apiResponse = result.choices[0].message.content;
                    $("#gptmodalContent").text("")
                    $("#gptmodalContent").text(apiResponse)
                    $("#gptmodalContent").prop("disabled", false);
                    $("#gptmodalSpinner").addClass("d-none");
                    $("#generateresponse").prop("disabled", false);
                    $("#generateresponse").removeClass("d-none");
                    $("#copyBtn").removeClass("d-none");
                    initcopy()
                },
                error: function (xhr, status, error) {
                    $("#gptmodalError").html('<p>GPT Error</p>');
                    $("#gptmodalSpinner").addClass("d-none");
                }
            });

            $("#fullnameBtn2").on('click', function () {
                let existingHTML = editor1.getHTMLCode();
                let lastIndex = existingHTML.lastIndexOf('</p>');
                if (lastIndex !== -1) {
                    existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
                }
                let newHTML = '<span>{{fullname}}</span>';
                editor1.setHTMLCode(existingHTML + newHTML);
            });
            $("#emailBtn2").on('click', function () {
                let existingHTML = editor1.getHTMLCode();
                let lastIndex = existingHTML.lastIndexOf('</p>');
                if (lastIndex !== -1) {
                    existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
                }
                let newHTML = '<span>{{email}}</span>';
                editor1.setHTMLCode(existingHTML + newHTML);
            });
            $("#phoneBtn2").on('click', function () {
                let existingHTML = editor1.getHTMLCode();
                let lastIndex = existingHTML.lastIndexOf('</p>');
                if (lastIndex !== -1) {
                    existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
                }
                let newHTML = '<span>{{phone}}</span>';
                editor1.setHTMLCode(existingHTML + newHTML);
            });
            $("#projectBtn2").on('click', function () {
                let existingHTML = editor1.getHTMLCode();
                let lastIndex = existingHTML.lastIndexOf('</p>');
                if (lastIndex !== -1) {
                    existingHTML = existingHTML.substring(0, lastIndex) + existingHTML.substring(lastIndex + 4);
                }
                let newHTML = '<span>{{project}}</span>';
                editor1.setHTMLCode(existingHTML + newHTML);
            });
        });

        function initcopy() {
            $('#copyBtn').on('click', function () {
                $('#gptmodalContent').select();
                try {
                    document.execCommand('copy');
                    toastr.success("Successfully", "Copied!")
                } catch (err) {
                    console.error('Unable to copy to clipboard', err);
                }
            });
        }
    })
    $(function() {
        $("#regstr").on("submit", function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            let editorContent = editor1.getHTMLCode();
            formdata.append("template_html", editorContent);
            $.ajax({
                url: "<?php echo base_url() . "agent-add-email-template-submit"; ?>",
                type: "post",
                data: formdata,
                processData: false, // tell jQuery not to process the data
                contentType: false, // tell jQuery not to set contentType
                cache: false,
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
                        toastr.success("Success!", "Hurray");
                        setTimeout(function() {
                            window.location = '<?php echo base_url() . 'agent-email-template-manage' ?>';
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
    })
</script>