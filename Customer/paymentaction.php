<?php
session_start();
include_once("../dboperation.php");
$obj=new dboperation();
$bookingid=$_POST['bookingid'];
$amount=$_POST['initialamount'];

$paymentdate=date('y-m-d');


   
   
    
     $sqlquery1="INSERT INTO tblpayment(initial_amount,booking_id,status,paymentdate)VALUES('$amount','$bookingid','Paid','$paymentdate')";
        $result=$obj->executequery($sqlquery1);
        if($result==1)
        {
            $s="update tblbooking set status='Paid' where booking_id=$bookingid";
            $result1=$obj->executequery($s);
            echo "<script>alert('Paid Successfully');window.location='index.php'</script>";
        }
      
   
   


?>