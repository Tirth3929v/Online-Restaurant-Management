<?php
include("connection/connect.php");

if(isset($_POST['email'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);

    $query = "SELECT email FROM users WHERE email = '$email'";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result) > 0) {
        echo 'exists';
    } else {
        echo 'available';
    }
}
?>
