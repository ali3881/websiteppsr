<!-- ============================================================== -->
<!-- Start Page Content here -->
<!-- ============================================================== -->

<div class="content-page">
  <div class="content">

    <!-- Start Content-->
    <div class="container-fluid">


      <div class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-body">

              <?php if(!empty($message)){ ?>
                <p style="color: red; text-align: center;"><?php echo $message; ?></p>
              <?php } ?>

              <form action="" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="form-group col-md-6">
                    <label>Password</label>
                    <input type="password" class="form-control" required="required" name="password" data-required="true" id="password" onkeyup='check();' autofocus>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Confirm Password</label>
                    <input type="password" class="form-control" name="confirm_password" required="required" data-required="true" id="confirm_password"  onkeyup='check();'>
                  </div>
                  <div class="form-group col-md-12">
                    <span id='message'></span>
                  </div>
                  <div class="col-md-12 mt-3">
                    <input type="submit" name="change" class="btn btn-danger btn-out" style="float: right;" value="Change Password" id="change_button" disabled>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> <!-- container-fluid -->
</div> <!-- content -->

<!-- ============================================================== -->
<!-- End Page content -->
<!-- ============================================================== -->

<script type="text/javascript">
  var check = function() {
    if (document.getElementById('password').value == document.getElementById('confirm_password').value) {
      document.getElementById('message').style.color = 'green';
      document.getElementById('message').innerHTML = '**Passwords match**';
      document.getElementById('change_button').disabled = false; // Enable the button
    } else {
      document.getElementById('message').style.color = 'red';
      document.getElementById('message').innerHTML = '**Passwords do not match**';
      document.getElementById('change_button').disabled = true; // Disable the button
    }
  }
</script>
