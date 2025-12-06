<?php
require_once("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["disid"]))
{
    $did=$_GET["disid"];
    $sqlquery="DELETE FROM tbldistrict WHERE district_id=$did";
    $result=$obj->executequery($sqlquery);

    if($result==1)
    {

        echo "<script>alert('Deleted Succesfully');window.location='districtview.php'</script>";
    }
    else
    {
        echo "<script>alert('Deletion Failed')</script>"; 
    }
}
?>
