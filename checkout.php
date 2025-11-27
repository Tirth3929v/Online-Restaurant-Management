

<!DOCTYPE html>
<html lang="en">
<?php
include("connection/connect.php");
include_once 'product-action.php';
error_reporting(0);
session_start();


function function_alert() { 
      

    echo "<script>alert('Thank you. Your Order has been placed!');</script>"; 
    echo "<script>window.location.replace('your_orders.php');</script>"; 
} 

if(empty($_SESSION["user_id"]))
{
	header('location:login.php');
}
else {
   
    if(isset($_POST['submit']))
        {
                // Retrieve settings from the database
                $settingsQuery = "SELECT * FROM settings";
                $settingsResult = $db->query($settingsQuery);

                if (!$settingsResult) {
                    echo "Error: " . $settingsQuery . "<br>" . $db->error;
                } else {
                    $settingsRow = $settingsResult->fetch_assoc();
                    $taxPercentage = $settingsRow['tax'];
                    $serviceCharge = $settingsRow['service_charge'];
                    
                    foreach ($_SESSION["cart_item"] as $item)
                    {
                        $item_total += ($item["price"]*$item["quantity"]);
                        $main="insert into users_orders(u_id,title,quantity,price) values('".$_SESSION["user_id"]."','".$item["title"]."','".$item["quantity"]."','".$item["price"]."')";

                               $response = mysqli_query($db,$main);
                               $lastInsertId = mysqli_insert_id($db);

                               $order_array[] = $lastInsertId;

                                 if (!$response) {
                                    echo "Error: " . $response . "<br>" . mysqli_error($db);
                                } else {
                                
                                    unset($_SESSION["cart_item"]);
                                    unset($item["title"]);
                                    unset($item["quantity"]);
                                    unset($item["price"]);
                                    $success = "Thank you. Your order has been placed!";

                                    function_alert();
                                }           
                                 
                                
                    }
                    // Calculate tax and other values
                    $taxRate = $taxPercentage;
                    $tax = $item_total * $taxRate;

                    // Calculate grand total
                   $grandTotal = $item_total + $tax + $serviceCharge;

                   $json_order_array = json_encode($order_array);
                    // Insert into the 'invoice' table
                    $invoiceQuery = "INSERT INTO invoice (u_id, o_id, sub, tax, s_charge, total) 
                                    VALUES ('".$_SESSION["user_id"]."','".$json_order_array."','".$item_total."', '".$tax."', '".$serviceCharge."', '".$grandTotal."')";

                    $invoiceResult = mysqli_query($db, $invoiceQuery);
                   

                    if (!$invoiceResult) {
                        echo "Error: " . $invoiceQuery . "<br>" . mysqli_error($db);
                    }
                }
        }

        $item_total =0;
        foreach ($_SESSION["cart_item"] as $item)
        {
            $item_total += ($item["price"]*$item["quantity"]);
        }

?>


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="#">
    <title>Checkout || Online Food Ordering System </title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    
    <div class="site-wrapper">
    <?php include("include/navbar.php");  ?>
        <div class="page-wrapper">
            <div class="top-links">
                <div class="container">
                    <ul class="row links">

                        <li class="col-xs-12 col-sm-4 link-item"><span>1</span><a href="restaurants.php">Choose Restaurant</a></li>
                        <li class="col-xs-12 col-sm-4 link-item "><span>2</span><a href="#">Pick Your favorite food</a></li>
                        <li class="col-xs-12 col-sm-4 link-item active"><span>3</span><a href="checkout.php">Order and Pay</a></li>
                    </ul>
                </div>
            </div>

            <div class="container">

                <span style="color:green;">
                    <?php if(!empty($success)){
                        echo $success;
                    } ?>
                </span>

            </div>


            

            <div class="container m-t-30">
                <form action="" method="post">
                    <div class="widget clearfix">

                        <div class="widget-body">
                            <form method="post" action="#">
                                <div class="row">

                                    <div class="col-sm-12">
                                        <div class="cart-totals margin-b-20">
                                            <div class="cart-totals-title">
                                                <h4>Cart Summary</h4>
                                            </div>
                                            <div class="cart-totals-fields">

                                                <table class="table">
                                                    <tbody>

                                                     <?php 
                                                     
                                                        $sql = "SELECT * FROM settings";
                                                        $result = $db->query($sql);
                                                       
                                                        $row = $result->fetch_assoc();
                                                        $tax_percentage = $row['tax'];
                                                        $service_charge = $row['service_charge'];
                                                        $tax_rate = $tax_percentage;
                                                        $tax = $item_total * $tax_rate;
                                                    ?>

                                                        <tr>
                                                            <td>Cart Subtotal</td>
                                                            <td> <?php echo "₹".$item_total; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>TAX (<?php echo ($tax_rate * 100)."%"; ?>)</td>
                                                            <td> <?php echo "₹".$tax; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Service Charge</td>
                                                            <td> <?php echo "₹".$service_charge; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Delivery Charges</td>
                                                            <td>Free</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-color"><strong>Total</strong></td>
                                                            <td class="text-color"><strong> <?php echo "₹".$total = $item_total + $service_charge + $tax; ?></strong></td>
                                                        </tr>
                                                    </tbody>

                                                    


                                                </table>
                                            </div>
                                        </div>
                                        <div class="payment-option">
                                            <ul class=" list-unstyled">
                                                <li>
                                                    <label class="custom-control custom-radio  m-b-20">
                                                        <input name="mod" id="radioStacked1" checked value="COD" type="radio" class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description">Cash on Delivery</span>
                                                    </label>
                                                </li>
                                                <li>
                                                    <label class="custom-control custom-radio  m-b-10">
                                                        <input name="mod" type="radio" value="paypal" disabled class="custom-control-input"> <span class="custom-control-indicator"></span> <span class="custom-control-description">Paypal <img src="images/paypal.jpg" alt="" width="90"></span> </label>
                                                </li>
                                            </ul>
                                            <p class="text-xs-center"> <input type="submit" onclick="return confirm('Do you want to confirm the order?');" name="submit" class="btn btn-success btn-block" value="Order Now"> </p>
                                        </div>
                            </form>
                        </div>
                    </div>

            </div>
        </div>
        </form>
    </div>
    
    <?php include "include/footer.php" ?>
    </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/tether.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/animsition.min.js"></script>
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/headroom.js"></script>
    <script src="js/foodpicky.min.js"></script>
</body>

</html>

<?php
}
?>

