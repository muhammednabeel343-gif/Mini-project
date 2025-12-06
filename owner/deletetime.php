<?php
require_once("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["id"]))
{
    $id=$_GET["id"];
    $sqlquery="DELETE FROM tblturftime WHERE time_id='$id'";
    $result=$obj->executequery($sqlquery);

    if($result==1)
    {

        echo "<script>alert('Deleted Succesfully');window.location='turftimeview.php'</script>";
    }
    else
    {
        echo "<script>alert('Deletion Failed')</script>"; 
    }
}
?>
