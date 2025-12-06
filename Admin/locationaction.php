<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["btnsubmint"]))
{

    $name=$_POST["txtlocname"];
    $district=$_POST["ddldistrict"];  
    $sqlquery="SELECT * FROM tbllocation WHERE locationname='$name'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==0)
    {
        $sqlquery1="INSERT INTO tbllocation(locationname,district_id)VALUES('$name','$district')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
            echo "<script>alert('Location Details Inserted Successfully'); window.location='locationview.php'</script>";
        
        }
        else
        {
            echo "<script>alert('Location Details Insertion Failed')</script>";
        }
    }
    else
    {
        echo "<script>alert('Duplicate Exist')</script>";
    }

}

?>