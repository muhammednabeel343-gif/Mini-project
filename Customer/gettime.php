<?php
require_once("../dboperation.php");
$obj=new dboperation();
$date=$_POST["date"];
$tid=$_POST["tid"];
 $sqlquery="select * from tblturftime tt inner join tblbooking b on b.time_id != tt.time_id where b.requireddate='$date' and b.status='Paid' and tt.turf_id=$tid";
$result=$obj->executequery($sqlquery);
if(mysqli_num_rows($result)==0)
{
    $s="select * from tblturftime where turf_id=$tid";
    $result=$obj->executequery($s);
    ?>
<option>--Select Time--</option>
<?php
while($display1=mysqli_fetch_array($result))
{
  ?>
<option value="<?php echo $display1['time_id']; ?>"><?php echo $display1['time']; ?></option>
  <?php
                        
}
}
else{
?>
<option>--Select Time--</option>
<?php
while($display1=mysqli_fetch_array($result))
{
  ?>
<option value="<?php echo $display1['time_id']; ?>"><?php echo $display1['time']; ?></option>
  <?php
                        
}
}
?>