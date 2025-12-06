<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["btnRegister"]))
{
    $cname=$_POST["custname"];
    $email=$_POST["custemail"];
    $district=$_POST["ddldistrict"];
    $location=$_POST["ddllocation"]; 
    $contact=$_POST["cono"];
    $username=$_POST["txtusername"];
    $password=$_POST["txtpassword"];
    $reg=$_POST["txtdate"];

    $sqlquery="SELECT * FROM tblcustomer WHERE customeremail='$email'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==0)
    {
        
         $sqlquery1="INSERT INTO tblcustomer(customername,customeremail,contactno,district_id,location_id,regdate,username,password)
        
        VALUES('$cname','$email','$contact','$district','$location','$reg','$username','$password')";
        
        $result1=$obj->executequery($sqlquery1);

        if($result1==1)
        {
            echo "<script>alert('Customer Registration Successfull'); window.location='login.php'</script>";
        
        }
        else
        {
            echo "<script>alert('Customer Registration Failed');  '</script>";
        }
    }
    else
    {
        echo "<script>alert('Duplicate Exist')</script>";
    }

}
if(isset($_POST["btnCancel"]))
{
    echo "<script>alert('Owner Registration Canncelled'); window.location='playsports.php'</script>";
        
 
}
?>