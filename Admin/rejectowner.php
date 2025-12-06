<?php
include("../dboperation.php");
$obj=new dboperation();
$owner_id=$_GET['ownerid'];
     $sql="UPDATE tbl_owner SET status='rejected' where owner_id='$owner_id'";
     $res=$obj->executequery($sql);
    if($res==1)
    {
        echo "<script>alert('rejectd .');
        window.location='ownerverification.php'</script>";
    }
    else
    {
        echo "<script>alert('rejectd failed.');
        window.location='ownerverification.php'</script>";
    }
?>
~~