                <!DOCTYPE html>
                <html lang="en">
                <?php
include("../connection/connect.php");
error_reporting(0);
session_start();

?>


                <head>
                    <meta charset="utf-8">
                    <meta http-equiv="X-UA-Compatible" content="IE=edge">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <meta name="description" content="">
                    <meta name="author" content="">
                    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
                    <title>All Orders</title>
                    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
                    <link href="css/helper.css" rel="stylesheet">
                    <link href="css/style.css" rel="stylesheet">



                </head>

                <body class="fix-header fix-sidebar">

                    <div class="preloader">
                        <svg class="circular" viewBox="25 25 50 50">
                            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2"
                                stroke-miterlimit="10" />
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

                                    <ul class="navbar-nav my-lg-0">



                                        <li class="nav-item dropdown">

                                            <div class="dropdown-menu dropdown-menu-right mailbox animated zoomIn">
                                                <ul>
                                                    <li>
                                                        <div class="drop-title">Notifications</div>
                                                    </li>

                                                    <li>
                                                        <a class="nav-link text-center" href="javascript:void(0);">
                                                            <strong>Check all notifications</strong> <i
                                                                class="fa fa-angle-right"></i> </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>


                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle text-muted  " href="#"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img
                                                    src="images/bookingSystem/user-icn.png" alt="user"
                                                    class="profile-pic" /></a>
                                            <div class="dropdown-menu dropdown-menu-right animated zoomIn">
                                                <ul class="dropdown-user">
                                                    <li><a href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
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

                                <div class="row">
                                    <div class="col-12">


                                        <div class="col-lg-12">
                                            <div class="card card-outline-primary">
                                                <div class="card-header">
                                                    <h4 class="m-b-0 text-white">All Messages</h4>
                                                </div>

                                                <div class="table-responsive m-t-40">
                                                    <table id="myTable" class="table table-bordered table-striped">
                                                        <thead class="thead-dark">
                                                            <tr>
                                                               
                                                                <th>Email</th>
                                                                <th>Phone</th>
                                                                <th>Subject of Inquiry</th>
                                                                <th>Message</th>
                                                                <th>Enquiry Date</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
        $sql = "SELECT * FROM enquiries"; // Assuming 'enquiries' is the correct table name
        $query = mysqli_query($db, $sql);

        if (mysqli_num_rows($query) == 0) {
            echo '<td colspan="10"><center>No Enquiries</center></td>';
        } else {
            while ($rows = mysqli_fetch_array($query)) {
                ?>
                                                            <tr>
                                                                <td><?php echo $rows['email']; ?></td>
                                                               
                                                                <td><?php echo $rows['phone']; ?></td>
                                                                <td><?php echo $rows['subject']; ?></td>
                                                                <td><?php echo $rows['message']; ?></td>
                                                                <td><?php echo $rows['created_at']; ?></td>
                                                                <td>
                                                                <a href="mailto:<?=  $rows['email']; ?>"
                                                                        class="btn btn-info btn-sm"><i
                                                                            class="fa fa-reply"></i> Reply</a>

                                                                    <a href="delete_contact.php?enquiry_del=<?php echo $rows['id']; ?>"
                                                                        onclick="return confirm('Are you sure?');"
                                                                        class="btn btn-danger btn-sm"><i
                                                                            class="fa fa-trash-o"></i> Delete</a>
                                                                    
                                                                </td>
                                                            </tr>
                                                            <?php
            }
        }
        ?>
                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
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
                    <script src="js/lib/datatables/datatables.min.js"></script>
                    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js">
                    </script>
                    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
                    <script src="js/lib/datatables/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
                    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js">
                    </script>
                    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
                    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
                    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>

                </body>

                </html>