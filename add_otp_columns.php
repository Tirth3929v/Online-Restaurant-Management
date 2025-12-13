<?php
include("connection/connect.php");

$sql = "ALTER TABLE users ADD COLUMN otp VARCHAR(6) DEFAULT NULL, ADD COLUMN otp_expiry DATETIME DEFAULT NULL";

if ($db->query($sql) === TRUE) {
    echo "OTP columns added successfully to users table";
} else {
    echo "Error adding columns: " . $db->error;
}

$db->close();
?>
