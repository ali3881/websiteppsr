<?php 
if (isset($_POST['hdsignin'])) {
    $log_email = $_POST['hdusername'];
    $log_pass = $_POST['hduserpassword'];

    // Step 1: Check in sign_up_clients (plain password)
    $log_sql = "SELECT * FROM sign_up_clients 
    WHERE (signup_clnt_username = '$log_email' OR signup_clnt_email = '$log_email') 
    AND signup_clnt_password = '$log_pass' 
    AND close = '1' 
    AND status = '1'";

    $log_sql_ex = mysqli_query($con, $log_sql);

    if (mysqli_num_rows($log_sql_ex) == 1) {
        $fetch = mysqli_fetch_assoc($log_sql_ex);

        $_SESSION['user_loginName'] = $fetch['signup_clnt_username'];
        $_SESSION['user_email'] = $fetch['signup_clnt_email'];
        $_SESSION['id'] = $fetch['signup_clnt_id'];
        $_SESSION['signup_clnt_name'] = $fetch['signup_clnt_name'];
        $_SESSION['user_type'] = 'client';

        header("Location: login?login=success");
        exit;
    }
    
    else {
        // Step 2: Check in wt_users (MD5 password)
        $md5_pass = md5($log_pass);

        $log_sql2 = "SELECT * FROM wt_users 
        WHERE (login_username = '$log_email' OR email = '$log_email') 
        AND password = '$md5_pass' 
        AND close = '1' 
        AND status = '1'";

        $log_sql_ex2 = mysqli_query($con, $log_sql2);

        if (mysqli_num_rows($log_sql_ex2) == 1) {
            $fetch2 = mysqli_fetch_assoc($log_sql_ex2);

            $_SESSION['user_loginName'] = $fetch2['login_username'];
            $_SESSION['user_email'] = $fetch2['email'];
            $_SESSION['id'] = $fetch2['id'];
            $_SESSION['signup_clnt_name'] = $fetch2['fname'] . ' ' . $fetch2['lname'];
            $_SESSION['user_type'] = $fetch2['type']; // Make sure 'usertype' exists in table

            // Redirect based on type
            if ($_SESSION['user_type'] == 'admin') {
                header('Location: admin/dashboard');
            }
            exit;
        } else {
            // No match in either table
            session_unset();
            header('Location: login?login_error');
            exit;
        }
    }
}
?>
