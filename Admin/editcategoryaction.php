<?php
include_once ("../dboperation.php");
$obj = new dboperation();
if (isset($_POST["btnUpdate"])) 
{
    
    $catname = $_POST["txtcatname"];
    $photo=$_FILES["catphoto"]["name"];
    $catid=$_POST["category_id"];
    if($photo!="")
    {
        move_uploaded_file($_FILES["catphoto"]["tmp_name"],"../upload/".$photo);
        $sqlquery = "update tblcategory set categoryname='$catname',image='$photo' where category_id=$catid";
        $result = $obj->executequery($sqlquery);
        echo $result;
    }
    else{
        $sqlquery = "update tblcategory set categoryname='$catname' where category_id=$catid";
        $result = $obj->executequery($sqlquery);

    }
    
        if ($result == 1) 
        
        {
            echo "<script>alert('Category Details updated Successfully');window.location='categoryview.php'</script>";
        }
         else 
         {
            echo "<script>alert('Category Details Updation Failed')</script>";

            }

    }
    



?>