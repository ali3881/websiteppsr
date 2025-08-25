<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8" />
    <title> <?php echo $_SESSION['cm_name']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="../files/profix_logo.png">

    <!-- Plugins css -->
    <link href="../assets/libs/quill/quill.core.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/quill/quill.bubble.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/quill/quill.snow.css" rel="stylesheet" type="text/css" />

    <!-- Plugins css -->
    <link href="../assets/libs/mohithg-switchery/switchery.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/multiselect/css/multi-select.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/selectize/css/selectize.bootstrap3.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" type="text/css" />

    <!-- Sweet Alert-->
    <link href="../assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

    <!-- Plugins css -->
    <link href="../assets/libs/dropzone/min/dropzone.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/dropify/css/dropify.min.css" rel="stylesheet" type="text/css" />

    <!-- Datatables css -->
    <link href="../assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/libs/datatables.net-select-bs5/css//select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!-- Datatables css end -->



    <!-- App css -->

    <link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- icons -->
    <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />

</head>
<script type="text/javascript">

    function date_time(id)
    {
        // alert('hello');
        date = new Date;
        year = date.getFullYear();
        month = date.getMonth();
        months = new Array('January', 'February', 'March', 'April', 'May', 'June', 'Jully', 'August', 'September', 'October', 'November', 'December');
        d = date.getDate();
        day = date.getDay();
        days = new Array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
        h = date.getHours();
        if(h<10)
        {
            h = "0"+h;
        }
        m = date.getMinutes();
        if(m<10)
        {
            m = "0"+m;
        }
        s = date.getSeconds();
        if(s<10)
        {
            s = "0"+s;
        }
        result = ''+days[day]+' - '+d+' '+months[month]+' - '+h+':'+m+'</b>:'+s;
        document.getElementById(id).innerHTML = result;
        setTimeout('date_time("'+id+'");','1000');
        return true;
    }
</script>
<style type="text/css">
    .date_time_div{
        color: white;
        float: left!important;
        margin-right: 40px!important;
        font-size: 14px!important;
        padding-top: 25px!important;
        font-weight: bolder;
    }

    @media only screen and (min-width: 991px) {
      .topnav {
        height: 30px!important;
    }
}

.dropdown-item:hover{
    color: #000!important;
}


@media only screen and (min-width: 1040px) {
  .navbar.navbar-light.navbar-expand-lg.topnav-menu {
      margin-top: -10px!important;
  }
}

.navbar-custom .topnav-menu .nav-link {
    line-height: 60px!important;
}



@media only screen and (max-width: 1700px) {
    #header_title_area{
       width: 25%!important; 
       text-align: center!important;
   }
}

@media only screen and (min-width: 1701px) {
    #header_title_area{
       width: 30%!important; 
       text-align: center!important;
   }
}
</style>
<body class="loading" data-layout-mode="horizontal" data-layout-color="light" data-layout-size="fluid" data-topbar-color="dark" data-leftbar-position="fixed">

    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <div class="navbar-custom" style="background: #000!important; padding: 0px!important; height: 60px!important; ">

            <ul class="list-unstyled topnav-menu float-end mb-0" >

                <li class="d-none d-lg-block" style="padding: 0px!important;">
                    <div class="date_time_div"  style="padding-top: 20px!important;">
                        <span id="date_time"></span>
                        <script type="text/javascript">window.onload = date_time('date_time');</script>
                    </div>
                </li>


                <li class="dropdown notification-list topbar-dropdown" style="padding: 0px!important;">
                 <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" style="font-size: 12px!important;">

                     <?php
                     $defaultImg = "../files/Reserve_image.jpg";


                     ?>
                     <img style="height: 40px!important; width: 40px!important;" src="<?php echo $defaultImg; ?>" alt="user-image" class="rounded-circle">



                     <span class="pro-user-name ms-1" style="font-size: 14px!important; font-weight: bolder;">
                        <?php echo $_SESSION['signup_clnt_name']; ?> <i class="mdi mdi-chevron-down"></i> 
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                    <!-- item-->
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Welcome !</h6>
                    </div>

                    <!-- item-->
                    <a href="profile-setting" class="dropdown-item notify-item">
                        <i class="fe-user"></i>
                        <span>My Account</span>
                    </a>

                    <!-- item-->
                    <a href="passwordsetting" class="dropdown-item notify-item">
                        <i class="fe-lock"></i>
                        <span>Password Setting</span>
                    </a>

                    <div class="dropdown-divider"></div>

                    <!-- item-->
                    <a href="log-out" class="dropdown-item notify-item">
                        <i class="fe-log-out"></i>
                        <span>Logout</span>
                    </a>

                </div>
            </li>



    <!--     <li class="dropdown notification-list" style="padding: 0px!important;">
            <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">
                <i class="fe-settings noti-icon"></i>
            </a>
        </li> -->

    </ul>

    <ul class="list-unstyled topnav-menu float-end mb-0" id="header_title_area">

        <li style="padding: 0px!important; ">
            <h4 class="page-title-main" style="line-height: 60px!important;"><?php  echo $head_title1 = ucwords(str_replace("_", " ", $head_title));?></h4>
        </li>

    </ul>



    <!-- LOGO -->
    <div class="logo-box" style="padding: 0px!important;">
        <a href="dashboard" class="logo logo-light text-center">
            <span class="logo-sm" style="line-height: 60px!important;">
                <img src="../files/PPSR_logo.png" alt="" height="30">
            </span>
            <span class="logo-lg" style="line-height: 60px!important;">
                <img src="../files/PPSR_logo.png" alt="" height="60">
            </span>
        </a>
        <a href="dashboard" class="logo logo-dark text-center">
            <span class="logo-sm" style="line-height: 60px!important;">
                <img src="../files/PPSR_logo.png" alt="" height="30">
            </span>
            <span class="logo-lg" style="line-height: 60px!important;">
                <img src="../files/PPSR_logo.png" alt="" height="60">
            </span>
        </a>
    </div>



    <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">

      <li style="padding: 0px!important;">
        <!-- Mobile menu toggle (Horizontal Layout)-->
        <a class="navbar-toggle nav-link" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
            <div class="lines">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </a>
        <!-- End mobile menu toggle-->
    </li>



</ul>



</div>
<!-- end Topbar -->






<div class="topnav" style="background: #000000!important; color: #fff!important; padding-bottom: 0px!important; margin-top: 60px!important;">

    <nav class="navbar navbar-light navbar-expand-lg topnav-menu" style="padding: 0px!important;">

        <div class="collapse navbar-collapse" id="topnav-menu-content" style="padding: 0px!important;">
            <ul class="navbar-nav mx-auto" style="padding: 0px!important;">
                <li class="nav-item dropdown" style="font-size: 15px!important; font-weight: bolder; color: #fff!important; padding: 0px!important;">
                    <a class="nav-link arrow-none" href="dashboard" id="topnav-dashboard" role="button"
                    aria-haspopup="true" aria-expanded="false" 
                    style="font-size: 15px!important; font-weight: bolder; color: #fff!important; padding: 10px 15px; line-height: 1.5;">
                    <i class="mdi mdi-view-dashboard me-1" style="color: #35B7DF!important;"></i> Dashboard
                </a>
            </li>





            <li class="nav-item dropdown" style="font-size: 15px!important; font-weight: bolder; color: #fff!important; margin-bottom: 10px!important; margin-bottom: 0px!importantl">
                <a class="nav-link arrow-none" href="users" id="topnav-components" role="button"
                aria-haspopup="true" aria-expanded="false"
                style="font-size: 15px!important; font-weight: bolder; color: #fff!important; padding: 10px 15px; line-height: 1.5;">
                <i class="fas fa-users me-1" style="color: #35B7DF!important;"></i> Users
            </a>
        </li>




    </ul> <!-- end navbar-->
</div> <!-- end .collapsed-->
</nav>

</div> <!-- end topnav-->









