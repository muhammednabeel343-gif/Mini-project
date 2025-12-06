<?php
require_once("../dboperation.php");
$obj=new dboperation();
$districtid=$_POST["did"];//1
$sqlquery="select * from tbllocation where district_id=$districtid";
$result=$obj->executequery($sqlquery);
$i=1;
while($display1=mysqli_fetch_array($result))
{
  ?>
  <tr>
    <td> <?php echo $i++; ?></td>
    <td> <?php echo $display1['locationname']; ?></td>
    <td><a href="">Edit</a></td>
    <td><a href="deletelocation.php?locid=<?php echo $display1['location_id'];?>">Delete</a></td>
  </tr>
  <?php
                        
}
?>
                  