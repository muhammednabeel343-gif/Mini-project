<?php
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST["btnUpdate"])) {

    $time = $_POST["time"];
    $timeid = $_POST["timeid"];


    $sqlquery = "update tblturftime set time='$time'  where time_id=$timeid";
    $result = $obj->executequery($sqlquery);

}

if ($result == 1) {
    echo "<script>alert('updated Successfully');window.location='turftimeview.php'</script>";
} else {
    echo "<script>alert('Updation Failed')</script>";

}
if(isset($_POST["btnCancel"]))
{
    echo "<script>alert('Turf Time Details Updation Canncelled'); window.location='edittime.php'</script>";
        
 
}






?>