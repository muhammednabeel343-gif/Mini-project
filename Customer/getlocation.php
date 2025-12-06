<?php
require_once("../dboperation.php");
$obj=new dboperation();
$districtid=$_POST["did"];
echo $sqlquery="select * from tbllocation where district_id='$districtid'";
$result=$obj->executequery($sqlquery);
?>
<option>--Select Location--</option>
<?php
while($display1=mysqli_fetch_array($result))
{
  ?>
<option value="<?php echo $display1['location_id']; ?>"><?php echo $display1['locationname']; ?></option>
  <?php
                        
}
?>
