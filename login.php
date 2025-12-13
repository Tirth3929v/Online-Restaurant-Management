
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login || Code Camp BD</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">

    <link rel='stylesheet prefetch' href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900|RobotoDraft:400,100,300,500,700,900'>
    <link rel='stylesheet prefetch' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css'>

    <link rel="stylesheet" href="css/login.css">

    <style type="text/css">
    #buttn {
        color: #fff;
        background-color: #5c4ac7;
    }
    </style>

    

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

</head>


<body>
  <?php include("include/navbar.php");  ?>
  
    <div style=" background-image: url('images/img/pimg.jpg');">

        <?php
include("connection/connect.php");
error_reporting(0);
session_start();

if(isset($_POST['submit'])) {
	$username = $_POST['username'];
	$password = $_POST['password'];

	if(!empty($_POST["submit"])) {
		$loginquery ="SELECT * FROM users WHERE username='$username' && password='".md5($password)."'"; //selecting matching records
		$result=mysqli_query($db, $loginquery); //executing
		$row=mysqli_fetch_array($result);

		if(is_array($row)) {
			// Generate OTP
			$otp = rand(100000, 999999);
			$otp_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

			// Update OTP in database
			$update_otp = "UPDATE users SET otp='$otp', otp_expiry='$otp_expiry' WHERE u_id='".$row['u_id']."'";
			mysqli_query($db, $update_otp);

			// Send OTP email
			$email = $row['email'];
			$subject = "Your Login OTP Code";
			$message = "
			<html>
			<head>
				<title>Login OTP Code</title>
			</head>
			<body>
				<h2>Your Login Verification Code</h2>
				<p>Dear ".$row['f_name'].",</p>
				<p>Your OTP code for login is: <strong>$otp</strong></p>
				<p>This code will expire in 10 minutes.</p>
				<p>Please enter this code to complete your login.</p>
				<br>
				<p>Best regards,<br>Food Order System</p>
			</body>
			</html>
			";

			// Use PHPMailer to send OTP
			require 'email_config.php';
			require 'PHPMailer-master/src/Exception.php';
			require 'PHPMailer-master/src/PHPMailer.php';
			require 'PHPMailer-master/src/SMTP.php';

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
				$mail->setFrom(FROM_EMAIL, FROM_NAME);
				$mail->addAddress($email);

				// Content
				$mail->isHTML(true);
				$mail->Subject = $subject;
				$mail->Body    = $message;

				$mail->send();
				$_SESSION["temp_user_id"] = $row['u_id'];
				$_SESSION["otp_sent"] = true;
				$message = "OTP sent to your email. Please enter it below.";
			} catch (Exception $e) {
				$message = "Failed to send OTP. Please try again.";
			}
		} else {
			$message = "Invalid Username or Password!";
		}
	}
}

if(isset($_POST['verify_otp'])) {
	$entered_otp = $_POST['otp'];

	if(!empty($_SESSION["temp_user_id"])) {
		$user_id = $_SESSION["temp_user_id"];

		// Check OTP
		$otp_query = "SELECT * FROM users WHERE u_id='$user_id' AND otp='$entered_otp' AND otp_expiry > NOW()";
		$otp_result = mysqli_query($db, $otp_query);
		$otp_row = mysqli_fetch_array($otp_result);

		if(is_array($otp_row)) {
			// OTP valid, complete login
			$_SESSION["user_id"] = $user_id;
			unset($_SESSION["temp_user_id"]);
			unset($_SESSION["otp_sent"]);

			// Clear OTP
			$clear_otp = "UPDATE users SET otp=NULL, otp_expiry=NULL WHERE u_id='$user_id'";
			mysqli_query($db, $clear_otp);

			header("refresh:1;url=index.php");
			$success = "Login successful! Redirecting...";
		} else {
			$message = "Invalid or expired OTP. Please try logging in again.";
			unset($_SESSION["temp_user_id"]);
			unset($_SESSION["otp_sent"]);
		}
	}
}
?>

        

        <div class="pen-title">
            < </div>

                <div class="module form-module">
                    <div class="toggle">

                    </div>
                    <div class="form">
                        <?php if(isset($_SESSION["otp_sent"]) && $_SESSION["otp_sent"] == true): ?>
                            <h2>Enter OTP Code</h2>
                            <span style="color:red;"><?php echo $message; ?></span>
                            <span style="color:green;"><?php echo $success; ?></span>
                            <form action="" method="post">
                                <input type="text" placeholder="Enter 6-digit OTP" name="otp" maxlength="6" pattern="[0-9]{6}" required />
                                <input type="submit" id="buttn" name="verify_otp" value="Verify OTP" />
                            </form>
                            <div class="cta"><a href="login.php" style="color:#5c4ac7;">Back to Login</a></div>
                        <?php else: ?>
                            <h2>Login to your account</h2>
                            <span style="color:red;"><?php echo $message; ?></span>
                            <span style="color:green;"><?php echo $success; ?></span>
                            <form action="" method="post">
                                <input type="text" placeholder="Username" name="username" autocomplete="username" />
                                <input type="password" placeholder="Password" name="password" autocomplete="current-password" />
                                <input type="submit" id="buttn" name="submit" value="Login" />
                            </form>
                            <div class="cta">Not registered?<a href="registration.php" style="color:#5c4ac7;"> Create an account</a></div>
                        <?php endif; ?>
                    </div>
                </div>
                <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>


                


                <div class="container-fluid pt-3">
                    <p></p>
                </div>



                <?php include "include/footer.php" ?>

                


</body>

</html>