<?php
include_once("header.php");
include_once("../dboperation.php");
$obj = new dboperation();
$name = $_POST['lname'];
$id = $_POST['locid'];

if (isset($_POST['btnUpdate'])) {
   echo   $sql = "update tbllocation set locationname='$name' where location_id='$id'";
    $result = $obj->executequery($sql);
    if ($result == 1) {
        echo "<script>alert('updated successfully');window.location='locationview.php'</script>";
    } 
} 



if(isset($_POST["btnCancel"]))
{
echo "<script>alert('Updation Canncelled'); window.location='adminhome.php'</script>";


}
?>