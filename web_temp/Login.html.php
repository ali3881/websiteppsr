
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Log In</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-primary">Log In</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Contact Start -->
<div class="container-fluid contact py-5">
    <div class="container py-5">

        <div class="row g-5">
         <div class="col-xl-3 col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
         </div>


<?php if (!empty($_SESSION['id'])): ?>
    <!-- Logged in message -->
    <div class="col-xl-6 col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
        <div class="bg-secondary p-5 rounded">
            <h4 class="text-primary mb-4">Welcome, <?= htmlspecialchars($_SESSION['signup_clnt_name']) ?>!</h4>
            <div class="alert alert-success">
                <strong>Success!</strong> You are already logged in.
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Show alerts if redirected with login status -->
    <?php if (isset($_GET['login']) && $_GET['login'] == 'success'): ?>
        <div class="alert alert-success text-center">
            <strong>Success!</strong> You are now logged in.
        </div>
    <?php elseif (isset($_GET['login']) && $_GET['login'] == 'fail'): ?>
        <div class="alert alert-danger text-center">
            <strong>Error!</strong> Invalid username or password.
        </div>
    <?php endif; ?>

    <!-- Login form -->
    <div class="col-xl-6 col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
        <div class="bg-secondary p-5 rounded">
            <h4 class="text-primary mb-4">Log In</h4>
            <form action="" method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="row g-4">

                    <div class="col-lg-12 col-xl-12">
                        <div class="form-floating">
                            <input type="text" class="form-control" name="hdusername" id="hdusername" placeholder="Username">
                            <label for="hdusername">Username/Email</label>
                            <small id="username_error" class="text-danger d-none">Username already exists</small>
                        </div>
                    </div>

                    <div class="col-12 col-lg-12">
                        <div class="form-floating">
                            <input type="password" class="form-control" id="hduserpassword" name="hduserpassword" placeholder="Password">
                            <label for="hduserpassword">Password</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-light w-100 py-3" type="submit" id="hdsignin" name="hdsignin">Log In</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>


<div class="col-xl-3 col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
</div>


</div>
</div>
</div>




