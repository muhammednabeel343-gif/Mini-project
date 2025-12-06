<?php
session_start();
include_once ("../dboperation.php");
$obj = new dboperation();
if (isset($_POST["btnRegister"])) {
    $tname = $_POST["tname"];
    $ddldistrict = $_POST["ddldistrict"];
    $ddllocation = $_POST["ddllocation"];
    $ddlcategory = $_POST["ddlcategory"];
    
    $lmark = $_POST["lmark"];
    $amount = $_POST["amount"];
    $owner = $_SESSION["owner_id"];
    $tsize = $_POST["tsize"];

    $image1 = $_FILES["timage1"]['name'];
    move_uploaded_file($_FILES["timage1"]['tmp_name'], "../upload/" . $image1);



    $image2 = $_FILES["timage2"]['name'];
    move_uploaded_file($_FILES["timage2"]['tmp_name'], "../upload/" . $image2);




    $sqlquery = "SELECT * FROM tblturf WHERE location_id='$ddllocation'";
    $result = $obj->executequery($sqlquery);
    $rows = mysqli_num_rows($result);
    if ($rows == 0) {
    $sqlquery1 = "INSERT INTO tblturf(turfname,owner_id,district_id,location_id,category_id,size,turfamount,landmark,image1,image2)
       VALUES('$tname','$owner','$ddldistrict','$ddllocation','$ddlcategory','$tsize','$amount','$lmark','$image1','$image2')";
        $result1 = $obj->executequery($sqlquery1);
        if ($result1 == 1) {
            echo "<script>alert('Inserted Successfully');window.location='turfview.php'</script>";

        } else {
             echo "<script>alert('Insertion Failed')</script>";
        }
    } else {
         echo "<script>alert('Duplicate Exist')</script>";
    }

}

?>