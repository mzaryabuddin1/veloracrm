<?php

$pagetab = 'Leads';

$pagename = 'Management';

?>
<?php require('common/header.php'); ?>
<?php require('common/navigation.php'); ?>
<?php require('common/sidenav.php'); ?>


<style>
    /* lead detail page start  */
.leadmain {
  background: #fff;
}
.leadwrap {
  padding-top: 90px;
}
.leadheader h2 {
  font-size: 35px;
  font-weight: 600;
  margin: 0;
}
.leadheader {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 0px;
}
.leadhright {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
}
.leadhicon i {
  font-size: 18px;
  margin-right: 10px;
  cursor: pointer;
  color: #48515c;
}
.leadhright a {
  display: inline-block;
  background: #2453d6;
  color: #fff;
  font-size: 16px;
  padding: 10px;
  border-radius: 5px;
  transition: all .3s ease-in-out;
  text-align: center;
  width: 120px;
}
.leadhright a:hover {
  background: #2453d6c9;
}
.leadprofilesec {
  padding: 30px 0px;
  border-bottom: 1px solid #cccccc8f;
  border-top: 1px solid #cccccc8f;
}
.leadprofilebox {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    justify-content: flex-start;
}
.leadprofilebox img {
    max-width: 90px;
}
.numberinner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 21px;
}
.leadnumbox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 13px;
}
.commitbox strong {
  display: block;
  font-size: 17px;
  font-weight: 600;
  color: #000;
}
.leadnumbox img {
    max-width: 50px;
}
.commitbox small {
    font-size: 14px;
    display: block;
}
.leadboxcontact a {
  display: block;
}
.lprofilestatus {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  margin-top: 15px;
}
.lprofilestatus p {
  font-size: 14px;
}
.l-active:before {
  content: "";
  background: #38b474;
  position: absolute;
  top: 5px;
  left: 6px;
  width: 8px;
  height: 8px;
  border-radius: 50%;
}
.lprofilestatus .l-active {
  display: inline-block;
  background: transparent;
  color: #000;
  border: 1px solid #7d746f38;
  border-radius: 20px;
  width: 65px;
  text-align: end;
  font-size: 12px;
  padding: 0px 5px;
  position: relative;
  font-weight: 600;
}
.profilecontent h3 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 10px;
}
.leadboxcontact i {
  margin-right: 5px;
}
.leadboxcontact a {
  font-size: 15px;
  color: #6f6f6f;
  font-weight: 500;
  margin-bottom: 5px;
}
.balancereset {
  display: flex;
  justify-content: flex-end;
  gap: 30px;
}
.balancereset i {
  font-size: 17px;
  margin-right: 5px;
}
.balancereset a {
  font-weight: 500;
  font-size: 15px;
  display: flex;
  align-items: center;
  line-height: 1.3;
}
.numberinner i {
  margin-bottom: 50px;
  cursor: pointer;
}
.lprofilestatus p strong {
  font-weight: 500;
}
.leadtabswrap .nav.nav-pills > .nav-item > .nav-link.active {
  background-color: transparent !important;
  color: #2453d6;
  border-bottom: 1px solid #ccc;
}
.leadtabswrap .nav.nav-pills > .nav-item > .nav-link {
  border-radius: 0;
  margin-left: 0.25rem;
  margin-right: 0.25rem;
  font-weight: 600;
  border-bottom: 1px solid transparent;
  color: #777272;
}
.leadbody {
    padding-top: 20px;
}
.connectionbox img {
  max-width: 45px;
}
.connectinner {
  display: flex;
  align-items: center;
  gap: 15px;
}
.connectionbox {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 20px 10px 0px;
}
.connectioncnt h5 {
  margin-bottom: 0px;
  font-size: 17px;
  font-weight: 600;
}
.connectioncnt p {
  font-size: 15px;
}
.connectionwrap h3 {
  font-size: 24px;
  font-weight: 600;
}
.addnewconnect a, .addnewtask a {
  font-size: 17px;
  font-weight: 500;
  margin-top: 10px;
  display: inline-block;
}
.relatedtask {
  margin-top: 20px;
}
.relatedtask {
  margin-top: 20px;
}
.relatedhead {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 15px;
}
.relatedhead h3 {
  font-size: 22px;
  font-weight: 600;
  margin: 0;
}
.relatedhead a {
  border: 1px solid #ccc;
  padding: 5px 10px;
  font-size: 15px;
  border-radius: 5px;
  font-weight: 500;
  transition: all .3s ease-in-out;
}
.relatedhead a:hover {
  background: #0e8fa6;
  color: #fff;
}
.relatedbox {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 13px;
}
.selectdel {
  display: flex;
  align-items: center;
  gap: 10px;
}
.selectdel input {
  margin: 0;
}
.selectdel i {
  color: #0e8fa6;
  margin-top: 2px;
}
.relatedbox p {
  color: #000;
  font-size: 17px;
  font-weight: 500;
}
.relatedbox p i {
  color: #d35853;
}
.selectdel .form-check-input[type=checkbox] {
  border-radius: 50% !important;
}
.infobox {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  gap: 10px;
}
.accountinfo{
  padding-top: 10px;
}
.accountinfoinner h3 {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 15px;
}
.accountinfoinner .infobox {
  margin-bottom: 8px;
  transition: all .3s ease-in-out;
  padding: 7px 10px;
  border-radius: 5px;
}
.accountinfoinner .infobox:hover{
 background: #2453d645;
}
.infobox strong {
  color: #363d49;
  font-weight: 600;
  overflow: scroll;
  max-width: 220px;
  width: 100%;
}
.infobox select {
      color: #878787 !important;
}
.infobox select option {
    color: #000 !important;
}
.infobox:hover select {
    background: transparent;
    background-image: none !important;
}
.infobox .form-select:focus {
  box-shadow: none !important;
}
.infobox input:focus, .infobox textarea:focus {
  border: 0;
  box-shadow: none !important;
  outline: 0;
}
.infobox button:hover {
  background: #0e8fa6;
  color: #fff;
}

.infobox button {
  background: transparent;
  transition: all .3s ease-in-out;
  color: #0e8fa6;
  border: 1px solid #0e8fa6;
  border-radius: 5px;
  font-size: 15px;
  padding: 0px 5px;
}
.infobox .edit-icon{
  display: none;
  transition: all .3s ease-in-out;
}
.infobox:hover .edit-icon{
  display: block;
}
.infobox p i {
  margin-right: 5px;
}
.trackleadwrap h3 {
  border-bottom: 1px solid #ccc;
  padding: 10px 0px;
  font-weight: 600;
}
.trackleadbody {
  padding: 10px 0px;
}
.leadtrackbox {
  position: relative;
  padding: 0px 0px 35px 20px;
  margin-left: 20px;
  border-left: 1px solid #ccc;
}
.leadtrackbox:before {
  content: "";
  position: absolute;
  top: 0px;
  left: -10px;
  width: 20px;
  height: 20px;
  background: #fff;
  border: 5px solid #2453d6;
  border-radius: 50%;
  transition: all .3s ease-in-out;
}
.trackleadbody h4 {
  margin-bottom: 30px;
}
.leadtrackbox a {
  font-size: 16px;
  font-weight: 600;
  padding-bottom: 5px;
  display: inline-block;
  color: #2453d6;
}
.leadtrackbox p {
  font-size: 15px;
}
.timeline p i{
    margin-right: 5px;
}
/* width */
.infobox strong::-webkit-scrollbar {
  width: 1px;
  height: 3px;
}

/* Track */
.infobox strong::-webkit-scrollbar-track {
  background: transparent;
}

/* Handle */
.infobox strong::-webkit-scrollbar-thumb {
  background: #0e8fa6;
}

/* Handle on hover */
.infobox strong::-webkit-scrollbar-thumb:hover {
  background: #0e8fa6;
}
.leadtrackbox:hover:before{
  transform: scale(1.4);
}
.editlead_modal .modal-dialog{
    max-width: 1000px;
}
.editlead_modal .infobox input, .editlead_modal .infobox textarea {
    border: 1px solid #3b3b3b9c;
    max-width: 250px;
    width: 100%;
    color: #000;
}
.editlead_modal .infobox textarea{
    resize: vertical;
}
.editlead_modal .infobox .form-select {
    width: 100%;
    max-width: 250px;
    font-size: 14px;
    border: 1px solid #3b3b3b9c;
    padding: 6px !important;
    background-image: #000;
     font-weight: 500;
}
.editlead_modal .infobox {
    justify-content: space-between;
}
.infobox select {
    user-select: none !important;
}
.editlead_modal .infobox:hover {
    background: transparent;
}
.form-control:hover:not(:disabled):not([readonly]), .form-select:hover:not(:disabled):not([readonly]), .wizard > .content > .body input:hover:not(:disabled):not([readonly]), .dd-handle:hover:not(:disabled):not([readonly]) {
    border-color: #2453d6 !important;
}
.editlead_modal .btn.btn-primary {
    background: #2453d6;
    border-color: #2453d6;
}
.editlead_modal .btn.btn-primary:hover,.editlead_modal .btn.btn-primary:active, .editlead_modal .btn.btn-primary:focus {
    background: #2453d6;
    border-color: #2453d6;
    box-shadow: none;
}
</style>
<style>
    @media only screen and (max-width:1480px){
    /* lead details  */
    .infobox strong {
        max-width: 140px;
        font-size: 15px;
    }
    .infobox input, .infobox textarea {
        font-size: 14px;
    }
    .infobox .form-select {
        font-size: 14px;
    }
    .infobox {
        font-size: 13px;
    }
}
@media only screen and (max-width:1366px){
    .lprofilestatus {
        gap: 10px;
        flex-wrap: wrap;
    }

    .connectioncnt h5 {
        font-size: 15px;
    }
    
}
@media only screen and (max-width:1280px){
    .leadheader h2 {
        font-size: 30px;
    }
    .leadhright a {
        font-size: 14px;
    }
    .leadboxcontact a {
        font-size: 14px;
    }
    .trackleadwrap h3 {
        font-size: 25px;
    }
    .trackleadbody h4 {
        font-size: 20px;
    }
}
@media only screen and (max-width:1199px){
    .leadmain {
        margin-left: 0 !important;
    }
}
@media only screen and (max-width:991px){
 /* lead detail  */
    .connectionwrap {
        margin: 30px 0px;
    }
    .infobox strong {
        max-width: 250px;
    }
    .profilenumberbox {
        margin-top: 20px;
    }
    .leadwrap {
        padding-top: 70px;
        margin: 0px 20px;
    }
    .leadtabswrap .nav.nav-pills > .nav-item > .nav-link {
        font-size: 14px;
    }
   
}
@media only screen and (max-width:768px){
    /* lead page  */
    .connectionwrap h3 {
        font-size: 22px;
    }
    .relatedbox p {
        font-size: 15px;
    }
    .infobox strong {
        max-width: 160px;
    }
    .profilecontent h3 {
        font-size: 20px;
    }

}
@media only screen and (max-width:767px){
        .editlead_modal .modal-dialog {
            max-width: 500px;
        }
}
@media only screen and (max-width:575px){
    /* lead detail  */
    .numberinner {
        padding-top: 10px;
        flex-direction: column;
        align-items: center;
        gap: 30px;
    }
}
@media only screen and (max-width:480px){
    /* lead page  */
    
    .leadheader h2 {
        font-size: 26px;
    }
    .leadhright {
        gap: 10px;
    }
    .commitbox strong {
        font-size: 14px;
    }
    .leadnumbox img {
        max-width: 40px;
    }
    .numberinner {
        margin-bottom: 10px;
    }
    .lprofilestatus {
        margin-top: 10px;
    }
    .relatedhead h3 {
        font-size: 20px;
    }
    .addnewconnect a, .addnewtask a {
        font-size: 15px;
    }
    .connectioncnt h5 {
        font-size: 16px;
    }
    .trackleadwrap h3 {
        font-size: 22px;
    }
    .trackleadwrap h3 {
        font-size: 22px;
    }
    
}
@media only screen and (max-width:375px){
    /* lead -page  */
    .leadheader {
        flex-wrap: wrap;
        gap: 20px;
    }
    .leadprofilebox {
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        text-align: center;
    }
    .lprofilestatus {
        align-items: center;
        justify-content: center;
    }
    .balancereset {
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .leadtabswrap ul {
        flex-direction: column;
    }
    .infobox strong {
        max-width: 110px;
        font-size: 14px;
    }
    .infobox p i {
        margin-right: 0;
    }
   .leadwrap{
    margin: 0;
   }
}
@media only screen and (max-width:320px){
    /* lead box  */
    .infobox strong {
        max-width: 80px;
    }
}
</style>
<!-- Main Content -->
        <div class="dashmainwrap leadmain">
            <div class="container-fluid">
                <div class="leadwrap">
                    <div class="leadheader">
                        <h2>Lead Information</h2>
                        <div class="leadhright">
                            <div class="leadhicon">
                                <i class="bi bi-question-circle-fill"></i>
                            </div>
                            <a href="" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit Lead</a>
                        </div>
                    </div>
                    <div class="leadbody">
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-8">
                               <div class="leadtabswrap">
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Accounts Overview</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                      <button class="nav-link" id="pills-interact-tab" data-bs-toggle="pill" data-bs-target="#pills-interact" type="button" role="tab" aria-controls="pills-interact" aria-selected="false">Interaction</button>
                                    </li>
                                  </ul>
                                  <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                        <div class="accountinfo">
                                            <div class="row">
                                                <div class="col-12 col-md-6 col-lg-6">
                                                    <div class="accountinfoinner">
                                                        <h3>Account Information</h3>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-person-fill"></i> First Name:</p>
                                                            <strong><?= $data->first_name ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-person-fill"></i> Last Name:</p>
                                                            <strong><?= $data->last_name ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-person-check"></i> Lead Source:</p>
                                                            <strong><?= $data->lead_source == null ? '-' : $data->lead_source ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-person-bounding-box"></i> Project Name:</p>
                                                            <select class="form-select" aria-label="Default select example" disabled>
                                                            <?php foreach ($projects as $project) : ?>
                                                                <option <?= $data->lead_project_id == $project->id ? 'selected' : '' ?> value="<?= $project->id; ?>"><?= $project->name; ?></option>
                                                            <?php endforeach; ?>
                                                              </select>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-pencil-square"></i> Remarks:</p>
                                                            <strong><?= $data->remarks == "" ? '-' : $data->remarks ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 col-lg-6">
                                                    <div class="accountinfoinner" id="infoContainer">
                                                        <h3>Contact Info</h3>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-globe"></i> Country:</p>
                                                            <strong><?= $data->nicename == null ? '-' : $data->nicename ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-building"></i> City:</p>
                                                            <strong><?= $data->cityname == null ? '-' : $data->cityname ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-geo-alt-fill"></i> Address:</p>
                                                            <strong><?= $data->address == null ? '-' : $data->address ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-file-earmark-zip-fill"></i> Zip Code/Post Code:</p>
                                                            <strong><?= $data->zip == null ? '-' : $data->zip ?></strong>
                                                        </div>
                                                        <div class="infobox">
                                                            <p><i class="bi bi-telephone-fill"></i> Phone #:</p>
                                                            <strong><?= $data->phone_number == null ? '-' : $data->phone_number ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="pills-interact" role="tabpanel" aria-labelledby="pills-interact-tab">
                                        <div class="trackleadwrap">
                                            <h3>Lead Tracking Data</h3>
                                            <?php if($data->log) {?>
                                              <?php $arr = json_decode($data->log, true); $arr = array_reverse($arr);?>
                                              
                                              <div class="container-fluid mt-5 mb-5">
                                                <div class="row">
                                                  <div class="col-md-6">
                                                    <h4>Latest Track</h4>
                                                    <ul class="timeline">
                                                      <?php foreach($arr as $row): ?>
                                                        <li>
                                                          <a href="#"><?= $row['heading'] . ' ' . date('d-M-Y h:i A',strtotime($row['affected_at']))?></a>
                                                          <p><i class="bi bi-envelope"></i><?= 'User: ' . $row['affected_by']?></p>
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
<!--                                             
                                            <div class="trackleadbody">
                                                <h4>Latest Track</h4>
                                                <div class="leadtrackbox">
                                                    <a href="#">Lead Assigned 2023-08-07 17:20:41</a>
                                                    <p>Affted by: hamza@admin.com</p>
                                                    <p>Lead has been assigned to agent@admin.com.</p>
                                                </div>
                                                <div class="leadtrackbox">
                                                    <a href="#">Lead Assigned 2023-08-07 17:20:41</a>
                                                    <p>Affted by: hamza@admin.com</p>
                                                    <p>Lead has been assigned to agent@admin.com.</p>
                                                </div>
                                                <div class="leadtrackbox">
                                                    <a href="#">Lead Assigned 2023-08-07 17:20:41</a>
                                                    <p>Affted by: hamza@admin.com</p>
                                                    <p>Lead has been assigned to agent@admin.com.</p>
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                  </div>
                               </div>
                            </div>
                            <div class="col-12 col-md-12 col-lg-4">
                                <div class="connectionwrap" id="connectionsContainer">
                                    <h3>Assigned Agents</h3>
                                    <div class="connectionbox">
                                        <div class="connectinner">
                                            <img src="<?= base_url() ?>assets/img/velora/default-avatar.svg" alt="user" class="img-fluid">
                                            <div class="connectioncnt">
                                                <h5><?= $data->agentname == null ? 'Not assigned yet' : $data->agentname ?></h5>
                                                <p>Agent</p>
                                            </div>
                                        </div>
                                        <i class="bi bi-three-dots"></i>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


<!--edit lead modal -->
<div class="modal editlead_modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="regstr">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Lead</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="accountinfo">
              <div class="row">
                  <div class="col-12 col-md-6 col-lg-6">
                      <div class="accountinfoinner">
                          <div class="infobox">
                              <p><i class="bi bi-person-fill"></i> First Name:</p>
                              <input type="text" class="form-control" id="firstName" name="first_name" value="<?= $data->first_name ?>" placeholder="your first name">
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-person-fill"></i> Last Name:</p>
                              <input type="text" class="form-control" id="lasttName" name="last_name" value="<?= $data->last_name ?>" placeholder="your last name">
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-envelope"></i> Email:</p>
                              <input class="form-control" placeholder="Enter your email id" value="<?= $data->email ?>" name="email" type="email" required>
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-person-check"></i> Lead Source:</p>
                              <input type="text" class="form-control" id="leadSource" name="lead_source" value="<?= $data->lead_source ?>" placeholder="lead source">
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-person-bounding-box"></i> Project Name:</p>
                              <select class="form-select" name="lead_project_id" aria-label="Default select example">
                              <?php foreach ($projects as $project) : ?>
                                  <option <?= $data->lead_project_id == $project->id ? 'selected' : '' ?> value="<?= $project->id; ?>"><?= $project->name; ?></option>
                              <?php endforeach; ?>
                              </select>
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-pencil-square"></i> Remarks:</p>
                              <textarea class="form-control" id="exampleFormControlTextarea1" name="remarks" placeholder="Leave remaks here" value="<?= $data->remarks ?>" rows="5"></textarea>
                          </div>
                      </div>
                  </div>
                  <div class="col-12 col-md-6 col-lg-6">
                      <div class="accountinfoinner" id="infoContainer">
                          <div class="infobox">
                              <p><i class="bi bi-globe"></i> Country:</p>
                              <select class="form-select" name="country" id="country" aria-label="Default select example">
                              <option value="">Select</option>
                              <?php foreach ($countries as $country) : ?>
                                  <option <?= $data->country == $country->id ? 'selected' : '' ?> data-iso="<?= $country->iso ?>" value="<?= $country->id; ?>"><?= $country->nicename; ?></option>
                              <?php endforeach; ?>
                              </select>
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-building"></i> City:</p>
                              <select class="form-select" name="city" id="city" aria-label="Default select example">
                              <option value="">Select</option>
                              </select>
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-geo-alt-fill"></i> Address:</p>
                              <input type="text" class="form-control" name="address" id="address" value="<?= $data->address ?>" placeholder="your address">
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-file-earmark-zip-fill"></i> Zip Code/Post Code:</p>
                            <input type="text" class="form-control" name="zip" id="zipCode" value="<?= $data->zip ?>" placeholder="zip code">
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-telephone-fill"></i> Phone #:</p>
                              <input type="text" class="form-control" id="phone" name="phone_number" value="<?= $data->phone_number ?>" placeholder="phone">
                          </div>
                          <div class="infobox">
                              <p><i class="bi bi-globe"></i> Lead Status:</p>
                              <select name="lead_status" id="lead_status" class="form-select">
                                  <?php foreach ($lead_statuses as $key => $value) : ?>
                                      <option <?= $data->lead_status_id == $value['id'] ? 'selected' : '' ?> value="<?= $value['id'] ?>"><?= $value['name'] ?></option>
                                  <?php endforeach ?>
                              </select>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require('common/footer.php'); ?>

<script>

    $(function() {

        $("#country").on('change', function(e){
          e.preventDefault()
          let iso = $(this).find('option:selected').data('iso')
          $.ajax({
            url: "<?php echo base_url()?>get-cities-via-countryiso",
            type: 'POST',
            data: {iso: iso},
            success: function(res){
              let cities = JSON.parse(res)
              let html
              cities.forEach(val => {
                html += "<option value='"+ val['id'] +"' >"+ val['name'] +"</option>"
              });
              $('#city').html(html)
            }
          })
        })

        $("#regstr").on("submit", function(e) {

            e.preventDefault();

            var formdata = new FormData(this);



            formdata.append('id', <?= $data->id ?>)



            $.ajax({

                url: "<?php echo base_url() . "agent-edit-leads-submit"; ?>",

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

                            window.location = '<?php echo base_url() . 'agent-leads-view' ?>';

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