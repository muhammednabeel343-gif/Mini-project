<?php
include_once("../dboperation.php");
$obj=new dboperation();   
if(isset($_POST["btnUpdate"]))
{
    $did=$_POST["disid"]; 
    $name=$_POST["txtdisname"];
   
          

    $sqlquery="UPDATE tbldistrict SET districtname='$name'WHERE district_id='$did'";
     $result=$obj->executequery($sqlquery);  
     if($result==1)
     {
         echo "<script>alert('District Details Updated Successfully');window.location='districtview.php'</script>";
     }
    else
    {
        echo "<script>alert('District Details Updation Failed')</script>";
    }
}
if(isset($_POST["btnCancel"]))
{
    echo "<script>alert('District Details Updation Cancelled');window.location='districtview.php'</script>";
}
?>