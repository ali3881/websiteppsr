<style type="text/css">
  :root {
    --darkgreen: white;
    --white: #fff;
  }
  * {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
  }
  /*/Profile setting css/*/
  .tabs-to-dropdown .nav-wrapper {
    padding-top: 20px;
  }
  .tabs-to-dropdown .nav-wrapper a {
    color: var(--darkgreen);
  }
  .tabs-to-dropdown .nav-pills .nav-link.active {
    background:#fff;
    color: #18151C;
    border: 1px solid #18151C;
  }
  .tabs-to-dropdown .nav-pills .nav-link{
    background: #18151C;
    color:#fff;
  }
  .tabs-to-dropdown .nav-pills li:not(:last-child) {
    margin-right: 5px;
    margin-bottom: 10px;
  }
  .tabs-to-dropdown .tab-content .container-fluid { 
    max-width: 1250px;
    padding-top: 30px;
  }
  .tabs-to-dropdown .dropdown-menu {
    border: none; 
  }
  .tabs-to-dropdown .dropdown-item:active {
    color: var(--white);
  }
  @media (min-width: 1280px) {
    .tabs-to-dropdown .nav-wrapper {
      /*border-bottom: 3px solid  #31D78A;*/
    }
  }
  .file-upload {
    background-color: #ffffff;
    width: 600px;
    margin: 0 auto;
    padding: 20px;
  }
  .file-upload-btn {
    width:100%;
    color: #fff;
    border: none;
    padding: 10px 0;
    border-radius: 4px;
    transition: all .2s ease;
    outline: none;
    text-transform: uppercase;
    font-weight: 700;
  }
  .file-upload-btn:active {
    border: 0;
    transition: all .2s ease;
  }
  .file-upload-content {
    display: none;
    text-align: center;
    padding-bottom: 30px;
  }
  .file-upload-input {
    position: absolute;
    margin: 0;
    padding: 0;
    outline: none;
    opacity: 0;
    cursor: pointer;
  }
  .image-upload-wrap {
    padding-bottom: 30px;
    position: relative;
  }
  .image-dropping:hover {
    background-color: #18151C;
  }
  .image-title-wrap {
    color: #18151C;
  }
  .drag-text{
    text-align: center;
  }
  .drag-text h4{
    font-weight: 100;
    text-transform: uppercase;
    color: #18151C;
    padding: 60px 0;
  }
</style>


<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->

<div class="content-page">
  <div class="content">

    <!-- Start Content-->
    <div class="container-fluid">


            <!-- <div class="page-wrapper">
              <div class="page-body"> -->
                <div class="row">
                  <div class="col-sm-12">
                    <div class="card">
                      <div class="card-body">






                       <div id="basicwizard">

                        <ul class="nav nav-pills bg-light nav-justified form-wizard-header mb-4">
                          <li class="nav-item">
                            <a href="#basictab1" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2"> 
                              <i class="mdi mdi-account-circle me-1"></i>
                              <span class="d-none d-sm-inline">User info</span>
                            </a>
                          </li>
                          <li class="nav-item">
                            <a href="#basictab2" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                              <i class="mdi mdi-face-profile me-1"></i>
                              <span class="d-none d-sm-inline">Company info</span>
                            </a>
                          </li>
                          <li class="nav-item">
                            <a href="#basictab3" data-bs-toggle="tab" data-toggle="tab" class="nav-link rounded-0 pt-2 pb-2">
                              <i class="mdi mdi-checkbox-marked-circle-outline me-1"></i>
                              <span class="d-none d-sm-inline">SMS</span>
                            </a>
                          </li>
                        </ul>

                        <div class="tab-content b-0 mb-0 pt-0">
                          <div class="tab-pane" id="basictab1">
                           <form action="" method="post" enctype="multipart/form-data">
                             <div class="row">
                               <?php while ($user_row = mysqli_fetch_array($user_update)){ ?>
                                <div class="col-md-12">
                                  <div class="form-group col-md-6">
                                    <label class="mt-2 mb-1">First Name <span class="req-data">*</span></label>
                                    <input value="<?php echo $user_row['fname'];?>" type="text" class="form-control" name="fname" data-required="true" required="required" >
                                  </div>
                                  <div class="form-group col-md-6">
                                    <label class="mt-2 mb-1">Last Name <span class="req-data">*</span></label>
                                    <input value="<?php echo $user_row['lname'];?>" type="text" class="form-control" name="lname" data-required="true" required="required" >
                                  </div>
                                                        <!-- <div class="form-group col-md-6">
                                                        <label >Phone No <span class="req-data">*</span></label>
                                                        <input value="<?php echo $user_row['e_contact_no'];?>" type="number" class="form-control" name="phoneno" data-required="true" required="required">
                                                      </div>   -->        
                                                    <?php } ?>

                                                    <div class="col-md-12">
                                                      <hr>
                                                      <button id="submit" type="submit" name="update" class="btn btn-dark btn-out btn-out search green_back"><i class="fa fa-spinner"></i> Update</button>
                                                    </div>
                                                  </div>

                                                </div>
                                              </form>
                                            </div>

                                            <div class="tab-pane" id="basictab2">
                                              <form action="" method="post" enctype="multipart/form-data">
                                                <div class="row">
                                                  <?php 
                                                  $company = "SELECT * FROM company_info WHERE close ='1' AND status = '1'";
                                                  $company_ex = mysqli_query($con,$company);
                                                  foreach ($company_ex as $row)
                                                  {
                                                    ?>
                                                    <div class="col-md-8">
                                                      <div class="form-group col-md-12">
                                                        <label class="mt-2 mb-1">Company Name <span class="req-data">*</span></label>
                                                        <input value="<?php echo $row['com_name'] ;?>" type="text" class="form-control" name="companyname" data-required="true" required="required" >
                                                      </div>
                                                      <div class="form-group col-md-12">
                                                        <label class="mt-2 mb-1">Company Phone <span class="req-data">*</span></label>
                                                        <input value="<?php echo $row['com_phone'] ;?>" type="text" class="form-control" name="companyphone" data-required="true" required="required" >
                                                      </div>

                                                      <div class="form-group col-md-12">
                                                        <label class="mt-2 mb-1">Company Email <span class="req-data">*</span></label>
                                                        <input value="<?php echo $row['com_email'] ;?>" type="email" class="form-control" name="companyemail" data-required="true" required="required" >
                                                      </div>
                                                      <div class="form-group col-md-12">
                                                        <label class="mt-2 mb-1">Company Address <span class="req-data">*</span></label>
                                                        <textarea class="form-control" name="companyaddress" data-required="true" required="required"><?php echo $row['com_address'] ;?></textarea>
                                                      </div>
                                                    </div>
                                                    <div class="col-sm-12 col-lg-3 col-md-4">
                                                      <div class="form-group col-sm-12">
                                                        <div class="S-Image text-centre" style="width: 300px; height: 200px">
                                                          <img src='../files/<?php echo $row['com_logo']?>'  id='image' style="height: 180px; width: 180px;">
                                                        </div>
                                                      </div>
                                                      <label id="img_button" class="btn btn-dark" style="margin-left: 20%; margin-top: 10px; color: #fff!important;"><i class="fa fa-picture-o"></i>&nbsp;Browse<input type="file" name="logo_photo" style="display: none;"   onchange="showImage.call(this)">
                                                      </label>
                                                    </div>
                                                    <div class="col-md-12" style="padding-top: 20px;">
                                                      <hr>
                                                      <button id="submit" type="submit" name="updatecompany" class="btn btn-dark btn-out search green_back"><i class="fa fa-spinner"></i> Update</button>
                                                    </div>
                                                  </div>
                                                <?php } ?>          
                                              </form>
                                            </div>

                                            <div class="tab-pane" id="basictab3">
                                             <form action="" method="post" enctype="multipart/form-data">
                                              <div class="row">
                                                <div class="col-md-12">
                                                  <?php foreach ($sms_ex as $sms){?>
                                                    <div class="col-md-12">
                                                      <div class="row">
                                                        <div class="form-group col-md-6">
                                                          <label class="mt-2 mb-1">User Name <span class="req-data">*</span></label>
                                                          <input value="<?php echo $sms['sms_username'] ;?>" type="text" class="form-control" name="smsuname" data-required="true" required="required" >
                                                        </div>

                                                        <div class="form-group col-md-6">
                                                          <label class="mt-2 mb-1">Password <span class="req-data">*</span></label>
                                                          <input value="<?php echo $sms['sms_password'] ;?>" type="text" class="form-control" name="smspassword" data-required="true" required="required" >
                                                        </div>

                                                      </div>
                                                    </div>
                                                    
                                                    <div class="form-group col-md-12">
                                                      <label class="mt-2 mb-1">Link <span class="req-data">*</span></label>
                                                      <input value="<?php echo $sms['sms_link'] ;?>" type="text" class="form-control" name="smslink" data-required="true" required="required" >
                                                    </div>
                                                  </div>
                                                  <div class="col-md-12" style="padding-top: 20px;">
                                                    <hr>
                                                    <button id="submit" type="submit" name="updatesms" class="btn btn-dark search green_back"><i class="fa fa-spinner"></i> Update</button>
                                                  </div>
                                                </div>
                                              <?php } ?>          
                                            </form>
                                          </div>



                                        </div> <!-- tab-content -->
                                      </div> <!-- end #basicwizard-->








                                    </div>
                                  </div>
                    <!-- </div>
                    </div> -->
                  </div>
                </div>





              </div> <!-- container-fluid -->

            </div> <!-- content -->



          </div>
          <!-- ============================================================== -->
          <!-- End Page content -->
          <!-- ============================================================== -->

          <script type="text/javascript">

            function showImage(){
              if(this.files && this.files[0]){
                var obj = new FileReader();
                obj.onload = function(data){
                  var image = document.getElementById("image");
                  image.src = data.target.result;
                  image.style.display="block";
                }
                obj.readAsDataURL(this.files[0]);
              }
            }

          </script>