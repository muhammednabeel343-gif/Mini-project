<?php
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST["btnUpdate"])) {

    $photo = $_FILES["timage2"]["name"];
    $tamount = $_POST["amount"];
    $tdes = $_POST["description"];
    $tid = $_POST["tid"];


    if ($photo != "") {
        move_uploaded_file($_FILES["timage2"]["tmp_name"], "../upload/" . $photo);
        echo $sqlquery = "update tblturf set image1='$photo',turfamount='$tamount',description='$tdes'  where turf_id=$tid";
        $result = $obj->executequery($sqlquery);
        echo $result;
    } else {
        $sqlquery = "update tblturf set turfamount='$tamount',description='$tdes'  where turf_id=$tid";
        $result = $obj->executequery($sqlquery);

    }

    if ($result == 1) {
        echo "<script>alert('updated Successfully');window.location='turfview.php'</script>";
    } else {
        echo "<script>alert('Updation Failed');window.location='turfview.php'</script>";

    }
   


}




?>