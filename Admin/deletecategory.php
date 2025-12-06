<?php
require_once("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["catid"]))
{
    $did=$_GET["catid"];
    $sqlquery="DELETE FROM tblcategory WHERE category_id=$did";
    $result=$obj->executequery($sqlquery);

    if($result==1)
    {

        echo "<script>alert('Deleted Succesfully');window.location='categoryview.php'</script>";
    }
    else
    {
        echo "<script>alert('Deletion Failed')</script>"; 
    }
}
?>
