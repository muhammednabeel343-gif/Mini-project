<?php
include_once("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["btnRegister"]))
{
    $name=$_POST["txtcatname"];
    $photo=$_FILES["catphoto"]['name'];
    move_uploaded_file($_FILES["catphoto"]['tmp_name'],"../upload/".$photo);
    
    $sqlquery="SELECT * FROM tblcategory WHERE categoryname='$name'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==0)
    {
        $sqlquery1="INSERT INTO tblcategory(categoryname,image)VALUES('$name','$photo')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
            echo "<script>alert('Category Details Inserted Successfully'); window.location='categoryview.php'</script>";
        
        }
        else
        {
            echo "<script>alert('Category Details Insertion Failed')</script>";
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