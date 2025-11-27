                
                <?php
include("../connection/connect.php");
error_reporting(0);
session_start();

mysqli_query($db,"DELETE FROM invoice WHERE invoice_id = '".$_GET['order_del']."'");
header("location:all_orders.php");  

?>
                