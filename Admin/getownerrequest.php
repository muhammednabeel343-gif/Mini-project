<?php
require_once("../dboperation.php");
$obj=new dboperation();
$date=$_POST["date"];//1
$sqlquery="select * from tbl_owner where regdate='$date' and status='Requested'";
$result=$obj->executequery($sqlquery);
$i=1;
while($display1=mysqli_fetch_array($result))
{
  ?>
  <tr>
    <td> <?php echo $i++; ?></td>
    <td> <?php echo $display1['ownername']; ?></td>
    <td><img src="../upload/<?php echo $display1['proof'];?>" style="width:150px;height:150px;"></td>
    <td> <?php echo $display1['status']; ?></td>
    <td><a href="viewmoreowner.php?ownerid=<?php echo $display1['owner_id'];?>">View more</a></td>
  </tr>
  <?php
                        
}
?>
                  