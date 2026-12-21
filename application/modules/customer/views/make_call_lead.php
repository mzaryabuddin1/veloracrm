<!DOCTYPE html>
<html>

<head>
	<title>Make an Outbound Call</title>
	<?= favicon_tags() ?>
	<!-- jQuery CDN -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<!-- Twilio Client SDK -->
	<script src="https://sdk.twilio.com/js/client/v1.13/twilio.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script>

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<!-- Bootstrap CSS CDN -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/css/bootstrap.min.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
		<style>
/*call modal css */
.loader {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  display: block;
  margin:15px auto;
  position: relative;
  background: #FFF;
  box-shadow: -24px 0 #FFF, 24px 0 #FFF;
  box-sizing: border-box;
  animation: shadowPulse 2s linear infinite;
}
@keyframes shadowPulse {
  33% {
    background: #ccc;
    box-shadow: -24px 0 #2453d6, 24px 0 #ccc;
  }
  66% {
    background: #2453d6;
    box-shadow: -24px 0 #ccc, 24px 0 #ccc;
  }
  100% {
    background: #FFF;
    box-shadow: -24px 0 #ccc, 24px 0 #2453d6;
  }
}
.callPage {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding-top: 20px;
}
.callPage img {
    max-width: 130px;
}
#make-call-btn:hover, #make-call-btn:focus, #make-call-btn:active {
    background: #1a3ea8;
    border-color: #1a3ea8;
    box-shadow: none;
}
#make-call-btn {
    background: #2453d6;
    border-color: #2453d6;
        display: inline-block;
    width: 100%;
    max-width: 200px;
}
.call_heading {
    margin: 20px 0px;
    font-size: 30px;
    font-weight: 700;
}

.callmodalwrap .modal-content {
    border-radius: 1rem;
    overflow: hidden;
}
.callmodalwrap .modal-footer {
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 0;
    border: 0;
    background: #2453d6;
}
.callmodalwrap .modal-footer a {
    display: inline-block;
    margin: 0;
    padding: 15px 30px;
    color: #fff;
    transition: all .3s ease-in-out;
    width: 100%;
    max-width: 130px;
    text-decoration: none;
}
.callmodalwrap .modal-footer a i {
    margin-right: 5px;
}
.callmodalwrap .modal-footer a:hover {
    background: #ab5a9d7d;
}
.callmodalwrap .mbhead {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.callmodalwrap .modal-body h6 {
    font-size: 30px;
        margin: 10px 0px;
}
.callmodalwrap .modal-body {
    text-align: center;
}
.mbhead span {
    display: inline-block;
    background: #2453d6bd;
    color: #fff;
    border-radius: 25px;
    width: 100%;
    max-width: 120px;
    font-size: 15px;
    padding: 4px 0px;
}
.callmodalwrap .modal-header {
    padding: 0.7rem 1rem;
    border-color: #2453d6;
    /*cursor: move;*/
}

.holdbg, .mutebg {
    background: #ab5a9d7d ;
}
.callmodalwrap{
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 999999 !important;
    width: 100%;
    max-width: 400px;
    cursor: pointer;
    margin: 0 auto;
    right: 0;
}
.callmodalwrap.callmodalopened{
    display: block !important;
}
.modal-header a {
    font-size: 22px;
    color: #2453d6;
}
.mbhead span small {
    font-size: unset;
}
/*/call modal css */
@media only screen and (max-width: 425px) {
    .callmodalwrap .modal-footer a {
      max-width: 106px;
      padding: 15px 20px;
    }
    .callmodalwrap .modal-body h6 {
        font-size: 25px;
    }
  }
</style>
</head>

<body>
	<!--<h1 id="pleasewait" class="d-none" >Please Wait</h1>-->
	<!--<input type="text" id="phone-number" class="d-none" placeholder="Enter phone number" value="<?= html_escape(isset($_GET['phone']) ? $_GET['phone'] : '') ?>" />-->
	<!--<button id="make-call-btn" class="btn btn-primary" disabled>Please Wait......</button>-->

	<!-- Call popup window -->
	<!--<div id="call-popup" class="modal fade" role="dialog">-->
	<!--	<div class="modal-dialog">-->
	<!--		<div class="modal-content">-->
	<!--			<div class="modal-header">-->
	<!--				<h4 class="modal-title">Call in Progress</h4>-->
	<!--			</div>-->
	<!--			<div class="modal-body">-->
	<!--				<div id="call-status">Connecting...</div>-->
	<!--				<button id="mute-btn" class="btn btn-primary">Mute</button>-->
	<!--				<button id="unmute-btn" class="btn btn-primary" style="display: none">-->
	<!--					Unmute-->
	<!--				</button>-->
	<!--				<button id="accept-btn" class="btn btn-success" style="display: none">-->
	<!--					Accept-->
	<!--				</button>-->
	<!--				<button id="reject-btn" class="btn btn-danger" style="display: none">-->
	<!--					Reject-->
	<!--				</button>-->
	<!--				<button id="hangup-btn" class="btn btn-danger">Hang Up</button>-->
	<!--			</div>-->
	<!--		</div>-->
	<!--	</div>-->
	<!--</div>-->
<div class="callPage">
    <img src="<?= base_url() ?>assets/img/brand/logo.png" class="img-fluid" />
    	<p class="call_heading">Click Below To Proceed Call</p>
        <h1 id="pleasewait" class="d-none" >Please Wait</h1>
        <input type="text" id="phone-number" class="d-none" placeholder="Enter phone number" value="<?= html_escape(isset($_GET['phone']) ? $_GET['phone'] : '') ?>" />
        <button id="make-call-btn" class="btn btn-primary" disabled>Please Wait......</button>
</div>
    <!-- call Modal -->
    <div class="callmodalwrap" id="movemodal">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="callingheading" id="exampleModalLabel">Calling...</h5>
          <a href="#" id="closecallmodal"><i class="bi bi-x"></i></a>
        </div>
        <div class="modal-body">
            <div class="mbhead">
                <span>Active call</span>
                <span><small id="hours"></small>:<small id="minutes"></small>:<small id="seconds"></small></span>
            </div>
          <h6 id="lead_name">John Doe</h6>
          <span class="loader"></span>
        </div>
        <div class="modal-footer">
          <!--<a href="javascript:void(0)" id="accept-btn" class="holdd"><i class="bi bi-pause"></i> Hold</a>-->
          <a href="javascript:void(0)" id="mute-btn" class="mutee"><i class="bi bi-mic-mute"></i> Mute</a>
          <a href="javascript:void(0)" id="hangup-btn" class="endd" data-bs-dismiss="modal"><i class="bi bi-telephone-x"></i> End</a>
        </div>
      </div>
    </div>
  <!--/ call modal -->

	<script>
		$(document).ready(function() {

			// Swal.fire({
			// 	title: 'Are you sure?',
			// 	text: "You won't be able to revert this!",
			// 	icon: 'warning',
			// 	showCancelButton: true,
			// 	confirmButtonColor: '#3085d6',
			// 	cancelButtonColor: '#d33',
			// 	confirmButtonText: 'Yes, Call!'
			// }).then((result) => {
			// 	if (result.isConfirmed) {
			// 		$("#make-call-btn").click()
			// 	}else{
			// 		$("#pleasewait").text("Disconnected")
			// 	}
			// })


			// Route AJAX call to get Twilio capability token
			$.ajax({
				url: "<?= base_url()?>customer-capability-token", // Replace with the server-side URL to generate token
				success: function(data) {

					setTimeout(() => {
						$("#make-call-btn").attr("disabled" , false)
						$("#make-call-btn").text("Make Call")
					}, 2000)
					
					// Initialize Twilio client with capability token
					Twilio.Device.setup(data);

					// Handle Twilio client errors
					Twilio.Device.error(function(error) {
						console.log("Twilio.Device Error: " + error.message);
					});
					Twilio.Device.offline(function(device) {
						console.log("Twilio.Device Offline: " + device);
					});
					Twilio.Device.ready(function(device) {
						console.log("Twilio.Device Ready: " + device);
					});
					Twilio.Device.connect(function(connection) {
						console.log("Twilio.Device Connect: " + connection);
						getAudioDevices();
						showCallPopup();
					});
					Twilio.Device.disconnect(function(connection) {
						console.log("Twilio.Device Disconnect: " + connection);
						// window.close();
						hideCallPopup();
					});
					Twilio.Device.cancel(function(connection) {
						console.log("Twilio.Device Cancel: " + connection);
					});
					Twilio.Device.incoming(function(connection) {
						console.log("Twilio.Device Incoming: " + connection);
						showIncomingCallPopup(connection);
					});

					// Make an outbound call when "Make Call" button is clicked
					$("#make-call-btn").click(function() {
						var phoneNumber = $("#phone-number").val();
						if (phoneNumber.length > 0) {
							var params = {
								To: phoneNumber,
							};
							Twilio.Device.connect(params);
						}
					});

					// Handle call control events
					$("#mute-btn").click(function() {
						Twilio.Device.activeConnection().mute(true);
						$("#mute-btn").hide();
						$("#unmute-btn").show();
					});
					$("#unmute-btn").click(function() {
						Twilio.Device.activeConnection().mute(false);
						$("#unmute-btn").hide();
						$("#mute-btn").show();
					});
					$("#accept-btn").click(function() {
						Twilio.Device.activeConnection().accept();
						$("#accept-btn").hide();
						$("#reject-btn").hide();
					});
					$("#reject-btn").click(function() {
						Twilio.Device.activeConnection().reject();
						$("#accept-btn").hide();
						$("#reject-btn").hide();
					});
					$("#hangup-btn").click(function() {
						Twilio.Device.disconnectAll();
						window.close()
					});
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.log(
						"Error getting Twilio capability token: " + errorThrown
					);
				},
			});
			const id = "<?= html_escape(isset($_GET['leadid']) ? $_GET['leadid'] : '') ?>"
			$.ajax({
				url: "<?= base_url() ?>get-lead-via-id",
				type: "POST",
				data: {id},
				success: function(res){
					let resjson = JSON.parse(res)
					$("#lead_name").text(resjson.first_name + " " + resjson.last_name);
				}

			})

			// Display call popup window
			function showCallPopup() {
				$.ajax({
						url: '<?= base_url(); ?>customer-update-call-lead',
						data: {
							id: '<?= html_escape(isset($_GET['leadid']) ? $_GET['leadid'] : '') ?>'
						},
						type: 'POST',
						success: function(res) {
							let obj = JSON.parse(res);
							if (obj.error) {
								// alert("Error while updating call log!");
								// window.close();
							}
						}
					})
				$("#call-popup").modal({
					backdrop: "static",
					keyboard: false,
					show: true,
				});
				$("#pleasewait").hide()
				$("#mute-btn").show();
				$("#unmute-btn").hide();
				$("#accept-btn").hide();
				$("#reject-btn").hide();
			}

			// Display incoming call popup window
			function showIncomingCallPopup(connection) {
				$("#call-popup").modal({
					backdrop: "static",
					keyboard: false,
					show: true,
				});
				$("#call-status").text(
					"Incoming Call from " + connection.parameters.From
				);
				$("#mute-btn").hide();
				$("#unmute-btn").hide();
				$("#accept-btn").show();
				$("#reject-btn").show();
			}

			// Hide call popup window
			function hideCallPopup() {
				$("#call-popup").modal("hide");
			}

			// Get a list of available audio devices
			function getAudioDevices() {
				Twilio.Device.audio.availableOutputDevices.forEach(function(
					device,
					index
				) {
					console.log("Output Device #" + index + ": " + device.label);
				});
				Twilio.Device.audio.availableInputDevices.forEach(function(
					device,
					index
				) {
					console.log("Input Device #" + index + ": " + device.label);
				});
			}

			// setTimeout(() => {  }, 1000);

			// $("#make-call-btn").click()
			// $( "#make-call-btn" ).trigger( "click" )

		});
	</script>
		<script>
	  // modal open/close 
        $(document).ready(function () {
            $("#make-call-btn").click(function(){
          $(".callmodalwrap").addClass("callmodalopened");
        });
        $("#closecallmodal").click(function(){
          $(".callmodalwrap").removeClass("callmodalopened");
        });
        
    });
	  // hold button 
	$(document).ready(function() {
		$(".holdd").click(function() {
			$(".holdd").toggleClass("holdbg");
			$(".bi-pause").toggleClass("bi-play");
		});

		$(".mutee").click(function() {
			$(".mutee").toggleClass("mutebg");
		});
	});
// 	counter
      let sec = -1;
        function pad(val) { return val > 9 ? val : "0" + val; }
        setInterval(function () {
                $("#seconds").html(pad(++sec % 60));
                $("#minutes").html(pad(parseInt(sec / 60, 10) % 60));
                $("#hours").html(pad(parseInt(sec / 3600, 10)));
        }, 1000);
	</script>
</body>

</html>