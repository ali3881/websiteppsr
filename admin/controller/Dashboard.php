<?php
$current_date = date('Y-m-d');
$current_month = date('m');
$current_month2 = date('F');
$current_year = date('Y');

$user_email = $_SESSION['user_email'];
$user_name = $_SESSION['user_name'];
$user_id = $_SESSION['id']; 
$fetch = "SELECT * FROM wt_users WHERE email = '".$user_email."' AND status = '1' AND close = '1' AND type = 'admin'";
$execuit = mysqli_query($con,$fetch);

$current_date = date('Y-m-d');


?>