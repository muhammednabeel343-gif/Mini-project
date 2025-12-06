<?php
include_once ('header.php');
include_once("../dboperation.php");
$obj=new dboperation();

?>

<div class="main-content container-fluid">
    <div class="col-11 d-flex justify-content-end">
       
    </div>
    <!-- Hoverable rows start -->
    <div class="row" id="table-hover-row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Owner Verification</h4>
                </div>
                <div class="card-content">

                    <!-- table hover -->
                    <div class="table-responsive">

                    <div class="form-group">
                  
                    </div>
                  <?php
                  $ownerid=$_GET['ownerid'];
                $sql="select * from tbl_owner o inner join tbllocation l on o.location_id=l.location_id inner join tbldistrict d on l.district_id=d.district_id where o.owner_id=$ownerid";
                
$res=$obj->executequery($sql);
$row=mysqli_fetch_array($res);
?>
  <table class="table table-hover">
                      <thead>
                        <tr><th>Owner Name</th><td><?php echo $row['ownername']; ?></td></tr>
                        <tr><th>House Name</th><td><?php echo $row['housename']; ?></td></tr>
                        <tr><th>Distrcit</th><td><?php echo $row['districtname']; ?></td></tr>
                        <tr><th>Location</th><td><?php echo $row['locationname']; ?></td></tr> 
                        <tr><th>Email</th><td><?php echo $row['email']; ?></td></tr>
                        <tr><th>Pincode</th><td><?php echo $row['pincode']; ?></td></tr>
                        <tr><th>Contact.No</th><td><?php echo $row['contactno']; ?></td></tr>
                        <tr><th>Licence Proof</th> <td><img src="../upload/<?php echo $row['proof'];?>" style="width:150px;height:150px;"></td></tr>
                        <tr><th>Registration Date</th><td><?php echo $row['regdate']; ?></td></tr>
                        <tr><th>Status</th><td><?php echo $row['status']; ?></td></tr>
                        <tr><td></td><td><a href="acceptowner.php?ownerid=<?php echo $row['owner_id']; ?>" class="btn btn-primary" >Accept</a>&nbsp;&nbsp;<a href="rejectowner.php?ownerid=<?php echo $row['owner_id']; ?>" class="btn btn-danger">Reject</a></td></tr>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include_once ('footer.php');
?>