<?php
require_once("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["locid"]))
{
    $locationid=$_GET["locid"];
    $sqlquery="DELETE FROM tbllocation WHERE location_id=$locationid";
    

    $result=$obj->executequery($sqlquery);

    if($result==1)
    {

        echo "<script>alert('Deleted Succesfully');window.location='locationview.php'</script>";
    }
    else
    {
        echo "<script>alert('Deletion Failed')</script>"; 
    }
}
?>