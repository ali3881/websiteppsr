
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Sign up</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-primary">Sign up</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Contact Start -->
<div class="container-fluid contact py-5">
    <div class="container py-5">

        <div class="row g-5">

            <div class="col-xl-12 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-secondary p-5 rounded">
                    <h4 class="text-primary mb-4">Sign Up</h4>
                    <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
                        <div class="row g-4">
                            <div class="col-lg-4 col-xl-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="signup_clnt_name" placeholder="Your Name" required="">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-4">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="signup_clnt_email" placeholder="Your Email">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-4">
                                <div class="form-floating">
                                    <input type="phone" class="form-control" id="phone" name="signup_clnt_phone" placeholder="Phone">
                                    <label for="phone">Your Phone</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xl-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="signup_clnt_state" id="project" placeholder="State">
                                    <label for="project">Your State</label>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" name="signup_clnt_zip_code" placeholder="Zip Code">
                                    <label for="subject">Zip Code</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-xl-6">
                              <div class="form-floating">
                                <input type="text" class="form-control" name="signup_clnt_username" id="signup_clnt_username" placeholder="Username" oninput="checkusername();">
                                <label for="signup_clnt_username">Username</label>
                                <small id="username_error" class="text-danger d-none">Username already exists</small>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                          <div class="form-floating">
                            <input type="password" class="form-control" id="signup_clnt_password" name="signup_clnt_password" placeholder="Password">
                            <label for="signup_clnt_password">Password</label>
                        </div>
                    </div>



                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" placeholder="Your Address" name="signup_clnt_address" id="message" style="height: 160px"></textarea>
                            <label for="message">Address</label>
                        </div>

                    </div>
                    <div class="col-12">
                      <button class="btn btn-light w-100 py-3" type="submit" id="submit_signup_btn" name="submit_signup_btn" >Sign Up</button>
                  </div>
              </div>
          </form>
      </div>
  </div> 




</div>
</div>
</div>

<script>
function checkusername() {
    var username = $('#signup_clnt_username').val().trim(); // fetch and trim input

    if (username.length === 0) {
        $('#username_error').addClass('d-none');
        $('#submit_signup_btn').prop('disabled', true);
        return;
    }

    $.ajax({
        url: 'models/check_username.php',
        method: 'POST',
        data: { username: username },
        success: function (response) {
            //alert(response);
            if (response === 'exists') {
                $('#username_error').removeClass('d-none');
                $('#submit_signup_btn').prop('disabled', true);
            } else {
                $('#username_error').addClass('d-none');
                $('#submit_signup_btn').prop('disabled', false);
            }
        }
    });
}

</script>


