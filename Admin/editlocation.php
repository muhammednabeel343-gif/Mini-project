<?php
include_once("header.php");
include_once("../dboperation.php");
$obj=new dboperation();
$id=$_GET['locid'];
?>
    <div class="main-content container-fluid">
    <div class="page-title">
        <h3>WELCOME</h3>
        <p class="text-subtitle text-muted"><b>Muhammed Nabeel</b></p>
    </div>
    <div class="col-md-10 grid-margin stretch-card">
<div class="col-12 d-flex justify-content-end">
        
    </div>
              <div class="card" style="margin-left: 200px; margin-top:40px;margin-right: 7px">
              
                <div class="card-body">
                  <h4 class="card-title" align="center"><b>Location Edit </h4></b>
                  <p class="card-description">
                  </p>
                  <form action="editlocationaction.php" method="POST">
    <?php
    
    $sql = "select * from tbllocation l inner join tbldistrict d on l.district_id=d.district_id where l.location_id='$id'";
    $res = $obj->executequery($sql);
    while ($display = mysqli_fetch_array($res)) {
      ?>
     
     
     <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">District Name:</label>
                      <div class="col-sm-9">
                        <input type="text"  value="<?php echo $display["districtname"];?>" class="form-control" id="exampleInputUsername2" readonly>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Location Name:</label>
                      <div class="col-sm-9">
                        <input type="text"  value="<?php echo $display["locationname"];?>" class="form-control" id="exampleInputUsername2" name="lname" placeholder="Enter location Name" required>
                      </div>
                    </div>
                    <input type="hidden"  value="<?php echo $id ?>" class="form-control" id="exampleInputUsername2" name="locid" readonly>

                    
                    <button type="submit" class="btn btn-primary mr-2" name="btnUpdate">Update</button>
                    <button type="submit" class="btn btn-primary mr-2" name="btnCancel">Cancel</button>
                   
                    
                   
                    </form>
                    <?php
                    }
                ?> 
              </div>
            </div>
          </div>
          <br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>




        <?php
include ("footer.php");
?>