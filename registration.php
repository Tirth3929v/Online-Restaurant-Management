
<!DOCTYPE html>
<html lang="en">
<?php

session_start();
error_reporting(0);
include("connection/connect.php");

if(isset($_POST['submit'])) {
    if(empty($_POST['firstname']) ||
       empty($_POST['lastname'])||
       empty($_POST['email']) ||
       empty($_POST['phone'])||
       empty($_POST['password'])||
       empty($_POST['cpassword']) ||
       empty($_POST['cpassword']))
    {
        $message = "All fields must be Required!";
    }
    else
    {
        $check_username= mysqli_query($db, "SELECT username FROM users where username = '".$_POST['username']."' ");
        $check_email = mysqli_query($db, "SELECT email FROM users where email = '".$_POST['email']."' ");

        if($_POST['password'] != $_POST['cpassword']){
            $message = "Password not match";
        }
        elseif(strlen($_POST['password']) < 6)
        {
            $message = "Password Must be >=6";
        }
        elseif(strlen($_POST['phone']) < 10)
        {
            $message = "Invalid phone number!";
        }
        elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
        {
            $message = "Invalid email address please type a valid email!";
        }
        elseif(mysqli_num_rows($check_username) > 0)
        {
            $message = "Username Already exists!";
        }
        elseif(mysqli_num_rows($check_email) > 0)
        {
            $message = "Email Already exists!";
        }
        else{
            // Store registration data in session
            $_SESSION['reg_data'] = $_POST;
            $_SESSION['reg_data']['password'] = md5($_POST['password']); // Hash password

            // Generate OTP
            $otp = rand(100000, 999999);
            $otp_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Store OTP in session (temporary, will be verified)
            $_SESSION['reg_otp'] = $otp;
            $_SESSION['reg_otp_expiry'] = $otp_expiry;
            $_SESSION['otp_sent'] = true;

            // Send OTP email
            $email = $_POST['email'];
            $subject = "Your Registration OTP Code";
            $message_email = "
            <html>
            <head>
                <title>Registration OTP Code</title>
            </head>
            <body>
                <h2>Your Registration Verification Code</h2>
                <p>Dear ".$_POST['firstname'].",</p>
                <p>Your OTP code for registration is: <strong>$otp</strong></p>
                <p>This code will expire in 10 minutes.</p>
                <p>Please enter this code to complete your registration.</p>
                <br>
                <p>Best regards,<br>Food Order System</p>
            </body>
            </html>
            ";

            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= 'From: admin@foodordersystem.com' . "\r\n";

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
                $mail->Body    = $message_email;

                $mail->send();
                $message = "OTP sent to your email. Please enter it below.";
            } catch (Exception $e) {
                $message = "Failed to send OTP. Please try again.";
                unset($_SESSION['reg_data'], $_SESSION['reg_otp'], $_SESSION['reg_otp_expiry'], $_SESSION['otp_sent']);
            }
        }
    }
}

if(isset($_POST['verify_otp'])) {
    $entered_otp = $_POST['otp'];

    if(!empty($_SESSION['reg_otp']) && $_SESSION['reg_otp'] == $entered_otp && strtotime($_SESSION['reg_otp_expiry']) > time()) {
        // OTP valid, complete registration
        $reg_data = $_SESSION['reg_data'];

        $mql = "INSERT INTO users(username,f_name,l_name,email,phone,password,address) VALUES('".$reg_data['username']."','".$reg_data['firstname']."','".$reg_data['lastname']."','".$reg_data['email']."','".$reg_data['phone']."','".$reg_data['password']."','".$reg_data['address']."')";
        mysqli_query($db, $mql);

        // Clear session
        unset($_SESSION['reg_data'], $_SESSION['reg_otp'], $_SESSION['reg_otp_expiry'], $_SESSION['otp_sent']);

        header("refresh:1;url=login.php");
        $success = "Registration successful! Redirecting to login...";
    } else {
        $message = "Invalid or expired OTP. Please try registering again.";
        unset($_SESSION['reg_data'], $_SESSION['reg_otp'], $_SESSION['reg_otp_expiry'], $_SESSION['otp_sent']);
    }
}


?>



<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="#">
    <title>Registration</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>


<body>
    

    <div style=" background-image: url('images/img/pimg.jpg');">
    <?php include("include/navbar.php");  ?>
        <div class="page-wrapper">

            <div class="container">
                <ul>


                </ul>
            </div>
            

            <section class="contact-page inner-page">
                <div class="container ">
                    <div class="row ">
                        <div class="col-md-12">
                            <div class="widget">
                                <div class="widget-body">

                                    <?php if(isset($_SESSION["otp_sent"]) && $_SESSION["otp_sent"] == true): ?>
                                        <h2>Enter OTP Code</h2>
                                        <span style="color:red;"><?php echo $message; ?></span>
                                        <span style="color:green;"><?php echo $success; ?></span>
                                        <form action="" method="post">
                                            <div class="form-group">
                                                <label for="otp">Enter 6-digit OTP sent to your email:</label>
                                                <input type="text" class="form-control" name="otp" id="otp" maxlength="6" pattern="[0-9]{6}" required>
                                            </div>
                                            <input type="submit" id="buttn" name="verify_otp" value="Verify OTP" class="btn theme-btn">
                                        </form>
                                        <div class="cta"><a href="registration.php" style="color:#5c4ac7;">Back to Registration</a></div>
                                    <?php else: ?>
                                        <form action="" method="post" id="registrationForm">
                                            <div class="row">
                                                <div class="form-group col-sm-12">
                                                    <label for="exampleInputEmail1">User-Name</label>
                                                    <input class="form-control" type="text" name="username" id="username-input" required>
                                                    <small id="username-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <label for="exampleInputEmail1">First Name</label>
                                                    <input class="form-control" type="text" name="firstname" id="firstname-input" required>
                                                    <small id="firstname-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <label for="exampleInputEmail1">Last Name</label>
                                                    <input class="form-control" type="text" name="lastname" id="example-text-input-2" required>
                                                    <small id="lastname-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <label for="exampleInputEmail1">Email Address</label>
                                                    <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" autocomplete="username" required>
                                                    <small id="email-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <label for="exampleInputEmail1">Phone number</label>
                                                    <input class="form-control" type="tel" name="phone" id="example-tel-input-3" required>
                                                    <small id="phone-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <label for="exampleInputPassword1">Password</label>
                                                    <input type="password" class="form-control" name="password" id="exampleInputPassword1" autocomplete="new-password" required>
                                                    <small id="password-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-6">
                                                    <label for="exampleInputPassword1">Confirm password</label>
                                                    <input type="password" class="form-control" name="cpassword" id="exampleInputPassword2" autocomplete="new-password" required>
                                                    <small id="cpassword-error" class="text-danger"></small>
                                                </div>
                                                <div class="form-group col-sm-12">
                                                    <label for="exampleTextarea">Delivery Address</label>
                                                    <textarea class="form-control" id="exampleTextarea" name="address" rows="3" required></textarea>
                                                    <small id="address-error" class="text-danger"></small>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <p> <input type="submit" value="Register" name="submit" class="btn theme-btn"> </p>
                                                </div>
                                            </div>
                                        </form>
                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </section>
            


            <?php include "include/footer.php" ?>

        </div>

        <script src="js/jquery.min.js"></script>
        <script src="js/tether.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/animsition.min.js"></script>
        <script src="js/bootstrap-slider.min.js"></script>
        <script src="js/jquery.isotope.min.js"></script>
        <script src="js/headroom.js"></script>
        <script src="js/foodpicky.min.js"></script>

        <script>
        $(document).ready(function() {
            // Function to show error messages
            function showError(elementId, message) {
                $('#' + elementId).text(message);
            }

            // Function to clear error messages
            function clearError(elementId) {
                $('#' + elementId).text('');
            }

            // Username validation
            function validateUsername() {
                var username = $('#username-input').val().trim();
                clearError('username-error');

                if (username === '') {
                    showError('username-error', 'Username is required');
                    return false;
                }

                if (username.length < 3) {
                    showError('username-error', 'Username must be at least 3 characters');
                    return false;
                }

                if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                    showError('username-error', 'Username can only contain letters, numbers, and underscores');
                    return false;
                }

                // Check username availability via AJAX
                $.ajax({
                    url: 'check_username.php',
                    type: 'POST',
                    data: {username: username},
                    success: function(response) {
                        if (response === 'exists') {
                            showError('username-error', 'Username already exists');
                        } else {
                            clearError('username-error');
                        }
                    }
                });

                return true;
            }

            // Email validation
            function validateEmail() {
                var email = $('#exampleInputEmail1').val().trim();
                clearError('email-error');

                if (email === '') {
                    showError('email-error', 'Email is required');
                    return false;
                }

                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    showError('email-error', 'Please enter a valid email address');
                    return false;
                }

                // Check email availability via AJAX
                $.ajax({
                    url: 'check_email.php',
                    type: 'POST',
                    data: {email: email},
                    success: function(response) {
                        if (response === 'exists') {
                            showError('email-error', 'Email already exists');
                        } else {
                            clearError('email-error');
                        }
                    }
                });

                return true;
            }

            // Phone validation
            function validatePhone() {
                var phone = $('#example-tel-input-3').val().trim();
                clearError('phone-error');

                if (phone === '') {
                    showError('phone-error', 'Phone number is required');
                    return false;
                }

                if (phone.length < 10) {
                    showError('phone-error', 'Phone number must be at least 10 digits');
                    return false;
                }

                if (!/^\d{10,}$/.test(phone)) {
                    showError('phone-error', 'Phone number must contain only digits');
                    return false;
                }

                clearError('phone-error');
                return true;
            }

            // Password validation
            function validatePassword() {
                var password = $('#exampleInputPassword1').val();
                clearError('password-error');

                if (password === '') {
                    showError('password-error', 'Password is required');
                    return false;
                }

                if (password.length < 6) {
                    showError('password-error', 'Password must be at least 6 characters');
                    return false;
                }

                clearError('password-error');
                return true;
            }

            // Confirm password validation
            function validateConfirmPassword() {
                var password = $('#exampleInputPassword1').val();
                var confirmPassword = $('#exampleInputPassword2').val();
                clearError('cpassword-error');

                if (confirmPassword === '') {
                    showError('cpassword-error', 'Please confirm your password');
                    return false;
                }

                if (password !== confirmPassword) {
                    showError('cpassword-error', 'Passwords do not match');
                    return false;
                }

                clearError('cpassword-error');
                return true;
            }

            // First name validation
            function validateFirstName() {
                var firstname = $('#firstname-input').val().trim();
                clearError('firstname-error');

                if (firstname === '') {
                    showError('firstname-error', 'First name is required');
                    return false;
                }

                if (firstname.length < 2) {
                    showError('firstname-error', 'First name must be at least 2 characters');
                    return false;
                }

                clearError('firstname-error');
                return true;
            }

            // Last name validation
            function validateLastName() {
                var lastname = $('#example-text-input-2').val().trim();
                clearError('lastname-error');

                if (lastname === '') {
                    showError('lastname-error', 'Last name is required');
                    return false;
                }

                if (lastname.length < 2) {
                    showError('lastname-error', 'Last name must be at least 2 characters');
                    return false;
                }

                clearError('lastname-error');
                return true;
            }

            // Address validation
            function validateAddress() {
                var address = $('#exampleTextarea').val().trim();
                clearError('address-error');

                if (address === '') {
                    showError('address-error', 'Delivery address is required');
                    return false;
                }

                if (address.length < 10) {
                    showError('address-error', 'Please provide a complete address');
                    return false;
                }

                clearError('address-error');
                return true;
            }

            // Event listeners
            $('#username-input').on('blur keyup', function() {
                validateUsername();
            });

            $('#exampleInputEmail1').on('blur keyup', function() {
                validateEmail();
            });

            $('#example-tel-input-3').on('blur keyup', function() {
                validatePhone();
            });

            $('#exampleInputPassword1').on('blur keyup', function() {
                validatePassword();
                if ($('#exampleInputPassword2').val() !== '') {
                    validateConfirmPassword();
                }
            });

            $('#exampleInputPassword2').on('blur keyup', function() {
                validateConfirmPassword();
            });

            $('#firstname-input').on('blur keyup', function() {
                validateFirstName();
            });

            $('#example-text-input-2').on('blur keyup', function() {
                validateLastName();
            });

            $('#exampleTextarea').on('blur keyup', function() {
                validateAddress();
            });

            // Form submission validation
            $('#registrationForm').on('submit', function(e) {
                var isValid = true;

                if (!validateUsername()) isValid = false;
                if (!validateEmail()) isValid = false;
                if (!validatePhone()) isValid = false;
                if (!validatePassword()) isValid = false;
                if (!validateConfirmPassword()) isValid = false;
                if (!validateFirstName()) isValid = false;
                if (!validateLastName()) isValid = false;
                if (!validateAddress()) isValid = false;

                if (!isValid) {
                    e.preventDefault();
                    alert('Please correct the errors before submitting the form.');
                }
            });
        });
        </script>
</body>


</html>
