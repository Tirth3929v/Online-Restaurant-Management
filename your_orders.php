<!DOCTYPE html>
<html lang="en">
<?php
include("connection/connect.php");
error_reporting(0);
session_start();

if(empty($_SESSION['user_id']))  
{
	header('location:login.php');
}
else
{
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="#">
    <title>My Orders</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style type="text/css" rel="stylesheet">
    .indent-small {
        margin-left: 5px;
    }

    .form-group.internal {
        margin-bottom: 0;
    }

    .dialog-panel {
        margin: 10px;
    }

    .datepicker-dropdown {
        z-index: 200 !important;
    }

    .panel-body {
        background: #e5e5e5;
        /* Old browsers */
        background: -moz-radial-gradient(center, ellipse cover, #e5e5e5 0%, #ffffff 100%);
        /* FF3.6+ */
        background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, #e5e5e5), color-stop(100%, #ffffff));
        /* Chrome,Safari4+ */
        background: -webkit-radial-gradient(center, ellipse cover, #e5e5e5 0%, #ffffff 100%);
        /* Chrome10+,Safari5.1+ */
        background: -o-radial-gradient(center, ellipse cover, #e5e5e5 0%, #ffffff 100%);
        /* Opera 12+ */
        background: -ms-radial-gradient(center, ellipse cover, #e5e5e5 0%, #ffffff 100%);
        /* IE10+ */
        background: radial-gradient(ellipse at center, #e5e5e5 0%, #ffffff 100%);
        /* W3C */
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#e5e5e5', endColorstr='#ffffff', GradientType=1);
        font: 600 15px "Open Sans", Arial, sans-serif;
    }

    label.control-label {
        font-weight: 600;
        color: #777;
    }

    /* 
table { 
	width: 750px; 
	border-collapse: collapse; 
	margin: auto;
	
	}

/* Zebra striping */
    /* tr:nth-of-type(odd) { 
	background: #eee; 
	}

th { 
	background: #404040; 
	color: white; 
	font-weight: bold; 
	
	}

td, th { 
	padding: 10px; 
	border: 1px solid #ccc; 
	text-align: left; 
	font-size: 14px;
	
	} */
    @media only screen and (max-width: 760px),
    (min-device-width: 768px) and (max-device-width: 1024px) {

        /* table { 
	  	width: 100%; 
	}

	
	table, thead, tbody, th, td, tr { 
		display: block; 
	} */


        /* thead tr { 
		position: absolute;
		top: -9999px;
		left: -9999px;
	}
	
	tr { border: 1px solid #ccc; } */

        /* td { 
		
		border: none;
		border-bottom: 1px solid #eee; 
		position: relative;
		padding-left: 50%; 
	}

	td:before { 
		
		position: absolute;
	
		top: 6px;
		left: 6px;
		width: 45%; 
		padding-right: 10px; 
		white-space: nowrap;
		
		content: attr(data-column);

		color: #000;
		font-weight: bold;
	} */

    }
    </style>

</head>

<body>


    <?php include("include/navbar.php");  ?>
    <div class="page-wrapper">



        <div class="inner-page-hero bg-image" data-image-src="images/img/pimg.jpg">
            <div class="container"> </div>

        </div>
        <div class="result-show">
            <div class="container">
                <div class="row">


                </div>
            </div>
        </div>

        <section class="restaurants-page">
            <div class="container">
                <div class="row">
                    <div class="col-xs-12">
                    </div>
                    <div class="col-xs-12">
                        <div class="bg-gray">
                            <div class="row">




                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home"
                                            role="tab" aria-controls="home" aria-selected="true">Profile</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile"
                                            role="tab" aria-controls="profile" aria-selected="false">Order History</a>
                                    </li>
                                  
                                </ul>
                                <div class="tab-content" id="myTabContent">

                                    <div class="mt-2 tab-pane fade show active in" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
                                        <div class="container ">
                                        <?php 
				
                                        $query_res= mysqli_query($db,"select * from users where u_id='".$_SESSION['user_id']."'");
                                        $row=mysqli_fetch_array($query_res);
                                                        
                
                                             ?>
                                            <form action="/" method="post">
                                                
                                                <!-- Username Field -->
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <label for="username">Username:</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" disabled value="<?= $row['username'];?>">
                                                    </div>
                                                </div>

                                                <!-- First Name Field -->
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <label for="firstname">First Name:</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <input type="text" class="form-control" id="firstname" name="firstname" placeholder="Enter first name" disabled value="<?= $row['f_name'];?>">
                                                    </div>
                                                </div>

                                                <!-- Last Name Field -->
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <label for="lastname">Last Name:</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Enter last name" disabled value="<?= $row['l_name'];?>">
                                                    </div>
                                                </div>

                                                <!-- Email Field -->
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <label for="email">Email:</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" disabled value="<?= $row['email'];?>">
                                                    </div>
                                                </div>

                                                <!-- Address Field -->
                                                <div class="row mt-3">
                                                    <div class="col-md-3">
                                                        <label for="address">Address:</label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter address" disabled> <?= $row['address'];?></textarea>
                                                    </div>
                                                </div>

                                             

                                            </form>
                                        </div>
                                
                                    </div>
                                    <div class="mt-2 tab-pane fade" id="profile" role="tabpanel"
                                        aria-labelledby="profile-tab">
                                    
                                    
                                    
                                        <table class="table table-bordered table-hover">
                                    <thead style="background: #404040; color:white;">
                                        <tr>

                                            <th>#Invoice ID</th>
                                            <th>Sub Total</th>
                                            <th>Tax</th>
                                            <th>Service Charge</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Invoice Date</th>
                                            <th>Orders Items</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tbody>


                                        <?php 
				
						                $query_res= mysqli_query($db,"select * from invoice where u_id='".$_SESSION['user_id']."'");
                                        if(!mysqli_num_rows($query_res) > 0 )
                                        {
                                            echo '<td colspan="6"><center>You have No orders Placed yet. </center></td>';
                                        }
                                        else
                                        {			      
                                            while($row=mysqli_fetch_array($query_res))
                                            {
						
							                ?>
                                        <tr>
                                            <td data-column="invoice_id"> #<?php echo $row['invoice_id']; ?></td>
                                            <td data-column="sub">₹<?php echo $row['sub']; ?></td>
                                            <td data-column="tax">₹<?php echo $row['tax']; ?></td>
                                            <td data-column="s_charge">₹<?php echo $row['s_charge']; ?></td>
                                            <td data-column="total">₹<?php echo $row['total']; ?></td>
                                            <td data-column="status">
                                                <?php 
                                                        $status=$row['status'];
                                                        if($status=="" or $status=="NULL")
                                                        {
                                                        ?>
                                                <button type="button" class="btn btn-info"><span class="fa fa-bars"
                                                        aria-hidden="true"></span> Dispatch</button>
                                                <?php 
																			  }
																			   if($status=="in process")
																			 { ?>
                                                <button type="button" class="btn btn-warning"><span
                                                        class="fa fa-cog fa-spin" aria-hidden="true"></span> On The
                                                    Way!</button>
                                                <?php
																				}
																			if($status=="closed")
																				{
																			?>
                                                <button type="button" class="btn btn-success"><span
                                                        class="fa fa-check-circle" aria-hidden="true"></span>
                                                    Delivered</button>
                                                <?php 
																			} 
																			?>
                                                <?php
																			if($status=="rejected")
																				{
																			?>
                                                <button type="button" class="btn btn-danger"> <i
                                                        class="fa fa-close"></i> Cancelled</button>
                                                <?php 
																			} 
																			?>


                                            </td>
                                            <td data-column="Date"> <?php echo $row['invoice_date']; ?></td>
                                            <td data-column="orders">     
                                                <?php
                                                $orders = json_decode($row['o_id']);
                                                foreach ($orders as $order) {
                                                    echo '<a href="javascript:void(0);" 
                                                          onClick="popUpWindow(\'order_item.php?order_id=' . htmlentities($order) . '\');" 
                                                          title="Update order">#' . $order . '</a></br>';
                                                     }
                                                 ?>
                                                  
                                             </td>
                                            <td data-column="Action"> 
                                                <?php
                                                if(!$status=="rejected" || !$status=="closed")
                                                {?>
                                                <a href="delete_orders.php?order_status=<?php echo $row['invoice_id'];?>"
                                                    onclick="return confirm('Are you sure you want to cancel your order?');"
                                                    class="btn btn-danger btn-flat btn-addon btn-xs m-b-10"><i
                                                        class="fa fa-trash-o" style="font-size:16px"></i> Cancel</a>
                                                <?php } ?>
                                            </td>

                                        </tr>


                                        <?php }} ?>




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

    <script language="javascript" type="text/javascript">
        var popUpWin = 0;

        function popUpWindow(URLStr, left, top, width, height) {
            if (popUpWin) {
                if (!popUpWin.closed) popUpWin.close();
            }
            popUpWin = open(URLStr, 'popUpWin',
                'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width=' +
                1000 + ',height=' + 1000 + ',left=' + left + ', top=' + top + ',screenX=' + left +
                ',screenY=' + top + '');
        }
    </script>
</body>

</html>
<?php
}
?>