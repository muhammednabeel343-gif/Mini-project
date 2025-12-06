<?php
include("../dboperation.php");

$obj = new dboperation();
if (isset($_POST["btnUpdate"])) {
    $oid = $_POST["id"];
    $oname = $_POST["oname"];
    $oemail = $_POST["oemail"];

    $ophone = $_POST["ophone"];
    $ophoto = $_FILES["ophoto"]["name"];

    $sqlquery = "SELECT *from tbl_owner where owner_id='$oid'";
    $result = $obj->executequery($sqlquery);

    if ($ophoto != "") {
        move_uploaded_file($_FILES["ophoto"]["tmp_name"], "../upload/" . $ophoto);
        $sqlquery = "update tbl_owner set proof='$ophoto',ownername='$oname',email='$oemail',contactno='$ophone'    where owner_id=$oid";
     
        $result = $obj->executequery($sqlquery);
        
    } else {
        $sqlquery = "update tbl_owner set ownername='$oname',email='$oemail',contactno='$ophone'    where owner_id=$oid";
        $result = $obj->executequery($sqlquery);
        
    }

    if ($result == 1) {
       echo "<script>alert('updated Successfully');window.location='profile.php'</script>";
    } else {
        echo "<script>alert('Updation Failed')window.location='editprofile.php'</script>";

    }


}




?>