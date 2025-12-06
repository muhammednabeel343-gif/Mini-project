<?php
session_start();
$username = $_POST["txtusername"];
$password = $_POST["txtpassword"];
require_once ("../dboperation.php");
$obj = new dboperation();

$sqlquery = "SELECT * from tbladminlogin where username='$username' and password='$password'";
$result = $obj->executequery($sqlquery);


if (mysqli_num_rows($result) == 1) {
    header("location:..\Admin\adminhome.php");
} else if (mysqli_num_rows($result) == 0) {
    echo $sqlquery = "SELECT * from tbl_owner where username='$username' and password='$password'";
    $result = $obj->executequery($sqlquery);


    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        if($row['status']=="accepted")
        {
        $_SESSION["username"] =$row["username"];
        $_SESSION["owner_id"] = $row["owner_id"];
        header("location:..\owner\index.php");
        }
        else{
            echo "<script>alert('You are not verified Yet!!!'); window.location='login.php'</script>";
        }

    } 
    
    else if (mysqli_num_rows($result) == 0) {

        $sqlquery = "SELECT * from tblcustomer where username='$username' and password='$password'";
        $result = $obj->executequery($sqlquery);
        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_array($result);
            $_SESSION["username"] = $row["usernamee"];
            $_SESSION["customerid"] = $row["customerid"];
            header("location:..\customer\index.php");

        }
        else{
            echo "<script>alert('Invalid Username or password'); window.location='login.php'</script>";
        }

    }
}

?>
?>