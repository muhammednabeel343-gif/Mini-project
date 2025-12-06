<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["btnRegister"]))
{
    $oname=$_POST["ownname"];
    $hname=$_POST["hname"];
    $district=$_POST["ddldistrict"];
    $location=$_POST["ddllocation"]; 
    $pin=$_POST["pin"];
    $contact=$_POST["cono"];
    $email=$_POST["email"];
    $photo=$_FILES["ophoto"]['name'];
    move_uploaded_file($_FILES["ophoto"]['tmp_name'],"../upload/".$photo);
    $username=$_POST["txtusername"];
    $password=$_POST["txtpassword"];
    $reg=$_POST["txtdate"];

   
    

   
    $sqlquery="SELECT * FROM tbl_owner WHERE username='$username'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==0)
    {
        
        echo $sqlquery1="INSERT INTO tbl_owner(ownername,housename,district_id,location_id,email,pincode,contactno,proof,username,password,regdate,status)
        
        VALUES('$oname','$hname','$district','$location','$email','$pin','$contact','$photo','$username','$password','$reg','Requested')";
        
        $result1=$obj->executequery($sqlquery1);

        if($result1==1)
        {
            echo "<script>alert('Owner Registration Successfull'); window.location='ownerreg.php'</script>";
        
        }
        else
        {
            echo "<script>alert('Owner Registration Failed'); window.location='ownerreg.php' '</script>";
        }
    }
    else
    {
        echo "<script>alert('Duplicate Exist');window.location='ownerreg.php'</script>";
    }

}
if(isset($_POST["btnCancel"]))
{
    echo "<script>alert('Owner Registration Canncelled'); window.location='ownerreg.php'</script>";
        
 
}
?>