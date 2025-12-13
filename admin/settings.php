<!DOCTYPE html>
<html lang="en">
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
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Admin Panel - Settings</title>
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
                            <h4 class="m-b-0 text-white">Settings</h4>
                        </div>
                        <div class="card-body">
                            <?php
                            if(isset($_POST['submit'])) {
                                $tax = $_POST['tax'];
                                $service_charge = $_POST['service_charge'];

                                $update_query = "UPDATE settings SET tax='$tax', service_charge='$service_charge' WHERE tax IS NOT NULL";
                                $result = mysqli_query($db, $update_query);

                                if($result) {
                                    echo '<div class="alert alert-success">Settings updated successfully!</div>';
                                } else {
                                    echo '<div class="alert alert-danger">Error updating settings: ' . mysqli_error($db) . '</div>';
                                }
                            }

                            $settings_query = "SELECT * FROM settings LIMIT 1";
                            $settings_result = mysqli_query($db, $settings_query);
                            $settings = mysqli_fetch_assoc($settings_result);
                            ?>
                            <form method="post" action="">
                                <div class="form-group">
                                    <label for="tax">Tax Rate (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="tax" name="tax" value="<?php echo $settings['tax'] * 100; ?>" required>
                                    <small class="form-text text-muted">Enter tax rate as percentage (e.g., 5 for 5%)</small>
                                </div>
                                <div class="form-group">
                                    <label for="service_charge">Service Charge (₹)</label>
                                    <input type="number" step="0.01" class="form-control" id="service_charge" name="service_charge" value="<?php echo $settings['service_charge']; ?>" required>
                                </div>
                                <button type="submit" name="submit" class="btn btn-primary">Update Settings</button>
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
