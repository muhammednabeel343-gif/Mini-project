<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["btnRegister"]))
{ 
    $turf=$_POST["ddlturfreg"];
    $ttime=$_POST["time"];
    
   
    

   
    $sqlquery="SELECT * FROM tblturftime WHERE time='$ttime'and turf_id='$turf'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows>0)
    {
        echo "<script>alert('Duplicate Exist');window.location='turftime.php'</script>";
    }
    else
    {
        
         $sqlquery1="INSERT INTO tblturftime(turf_id,time) VALUES('$turf','$ttime')";
        
        $result1=$obj->executequery($sqlquery1);

        if($result1==1)
        {
            echo "<script>alert('Time Registration Successfull'); window.location='turftime.php'</script>";
        
        }
        else
        {
            echo "<script>alert('Time Registration Failed'); window.location='turftime.php'</script>";
        }
    }
   

}

?>