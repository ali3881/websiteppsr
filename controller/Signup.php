<?php

if (isset($_POST['submit_signup_btn'])) {
    $name = mysqli_real_escape_string($con, $_POST['signup_clnt_name']);
    $email = mysqli_real_escape_string($con, $_POST['signup_clnt_email']);
    $phone = mysqli_real_escape_string($con, $_POST['signup_clnt_phone']);
    $state = mysqli_real_escape_string($con, $_POST['signup_clnt_state']);
    $zip = mysqli_real_escape_string($con, $_POST['signup_clnt_zip_code']);
    $username = mysqli_real_escape_string($con, $_POST['signup_clnt_username']);
    $password = mysqli_real_escape_string($con, $_POST['signup_clnt_password']);
    $address = mysqli_real_escape_string($con, $_POST['signup_clnt_address']);

    // Check for duplicate username
    $check = mysqli_query($con, "SELECT * FROM sign_up_clients WHERE signup_clnt_username = '$username' AND close = 1 AND status = 1");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username already exists.'); window.history.back();</script>";
        exit;
    }

    $query = "INSERT INTO sign_up_clients 
    (signup_clnt_name, signup_clnt_phone, signup_clnt_email, signup_clnt_state, signup_clnt_address, signup_clnt_zip_code, signup_clnt_username, signup_clnt_password, close, status) 
    VALUES 
    ('$name', '$phone', '$email', '$state', '$address', '$zip', '$username', '$password', 1, 1)";

    if (mysqli_query($con, $query)) {
        // Get the newly inserted user
        $user_id = mysqli_insert_id($con);
        $_SESSION['user_loginName'] = $username;
        $_SESSION['user_email'] = $email;
        $_SESSION['id'] = $user_id;
        $_SESSION['signup_clnt_name'] = $name;
        $_SESSION['user_type'] = 'client';

        // Redirect to login page or home with success
        header('Location: login?login=success'); // or home?welcome=1
        exit;
    } else {
        echo "<script>alert('Error: Could not save data.'); window.history.back();</script>";
        exit;
    }
}
?>
