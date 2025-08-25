<?php
require '../env/main_config.php'; // Adjust path if needed

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);

    $stmt = $con->prepare("SELECT 1 FROM sign_up_clients WHERE signup_clnt_username = ? AND close = 1 AND status = 1 LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo 'exists';
    } else {
        echo 'available';
    }

    $stmt->close();
}
?>
