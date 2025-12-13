<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

if(empty($_SESSION["adm_id"]))
{
	header('location:index.php');
}
else
{
    if(isset($_POST['send_otp'])) {
        $user_id = $_POST['user_id'];
        $otp = rand(100000, 999999); // Generate 6-digit OTP
        $otp_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes')); // OTP valid for 10 minutes

        // Get user email
        $user_query = "SELECT email FROM users WHERE u_id = '$user_id'";
        $user_result = mysqli_query($db, $user_query);
        $user = mysqli_fetch_assoc($user_result);
        $email = $user['email'];

        // Update OTP in database
        $update_query = "UPDATE users SET otp = '$otp', otp_expiry = '$otp_expiry' WHERE u_id = '$user_id'";
        $result = mysqli_query($db, $update_query);

        if($result) {
            // Send OTP email (similar to contact form)
            $subject = "Your OTP Code";
            $message = "
            <html>
            <head>
                <title>OTP Code</title>
            </head>
            <body>
                <h2>Your One-Time Password (OTP)</h2>
                <p>Dear User,</p>
                <p>Your OTP code is: <strong>$otp</strong></p>
                <p>This code will expire in 10 minutes.</p>
                <p>Please use this code to verify your identity.</p>
                <br>
                <p>Best regards,<br>Food Order System Admin</p>
            </body>
            </html>
            ";

            // Email headers
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= 'From: admin@foodordersystem.com' . "\r\n";

            // Use PHPMailer to send OTP
            require '../email_config.php';
            require '../PHPMailer-master/src/Exception.php';
            require '../PHPMailer-master/src/PHPMailer.php';
            require '../PHPMailer-master/src/SMTP.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);

            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host       = SMTP_HOST;
                $mail->SMTPAuth   = true;
                $mail->Username   = SMTP_USERNAME;
                $mail->Password   = SMTP_PASSWORD;
                $mail->SMTPSecure = SMTP_ENCRYPTION === 'tls' ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = SMTP_PORT;

                //Recipients
                $mail->setFrom(FROM_EMAIL, FROM_NAME . ' Admin');
                $mail->addAddress($email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body    = $message;

                $mail->send();
                $success = "OTP sent successfully to $email";
            } catch (Exception $e) {
                $error = "Failed to send OTP email";
            }
        } else {
            $error = "Failed to generate OTP";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Admin Panel - Send OTP</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="fix-header">

    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>

    <div id="main-wrapper">

        <div class="header">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">

                <div class="navbar-header">
                    <a class="navbar-brand" href="dashboard.php">
                        <span><img src="images/icn.png" alt="homepage" class="dark-logo" /></span>
                    </a>
                </div>

                <div class="navbar-collapse">
                    <ul class="navbar-nav mr-auto mt-md-0">
                    </ul>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted  " href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="images/bookingSystem/user-icn.png" alt="user" class="profile-pic" /></a>
                        <div class="dropdown-menu dropdown-menu-right animated zoomIn">
                            <ul class="dropdown-user">
                                <li><a href="logout.php"><i class="fa fa-power-off"></i> Logout</a></li>
                            </ul>
                        </div>
                    </li>
                </div>
            </nav>
        </div>

        <div class="left-sidebar">
            <div class="scroll-sidebar">
                <?php include("include/side_nav.php");?>
            </div>
        </div>

        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="col-lg-12">
                    <div class="card card-outline-primary">
                        <div class="card-header">
                            <h4 class="m-b-0 text-white">Send OTP to User</h4>
                        </div>
                        <div class="card-body">
                            <?php
                            if(isset($success)) {
                                echo '<div class="alert alert-success">' . $success . '</div>';
                            }
                            if(isset($error)) {
                                echo '<div class="alert alert-danger">' . $error . '</div>';
                            }
                            ?>

                            <form method="post" action="">
                                <div class="form-group">
                                    <label for="user_id">Select User:</label>
                                    <select class="form-control" id="user_id" name="user_id" required>
                                        <option value="">Choose a user...</option>
                                        <?php
                                        $users_query = "SELECT u_id, username, f_name, l_name, email FROM users ORDER BY username";
                                        $users_result = mysqli_query($db, $users_query);
                                        while($user = mysqli_fetch_assoc($users_result)) {
                                            echo '<option value="' . $user['u_id'] . '">' . $user['username'] . ' (' . $user['email'] . ')</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <button type="submit" name="send_otp" class="btn btn-primary">Generate & Send OTP</button>
                                <a href="all_users.php" class="btn btn-secondary">Back to Users</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php include "include/footer.php" ?>
        </div>
    </div>

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>

</body>

</html>
<?php
}
?>
