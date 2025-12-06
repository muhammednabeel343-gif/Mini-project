<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["btnRegister"]))
{
    $name=$_POST["txtdisname"];
   
    $sqlquery="SELECT * FROM tbldistrict WHERE districtname='$name'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==0)
    {
        $sqlquery1="INSERT INTO tbldistrict(districtname)VALUES('$name')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
            echo "<script>alert('District Details Inserted Successfully'); window.location='districtview.php'</script>";
        
        }
        else
        {
            echo "<script>alert('District Details Insertion Failed')</script>";
        }
    }
    else
    {
        echo "<script>alert('Duplicate Exist')</script>";
    }

}
if(isset($_POST["btnCancel"]))
{
    echo "<script>alert('District Details Insertion Canncelled'); window.location='adminhome.php'</script>";
        
 
}
?>