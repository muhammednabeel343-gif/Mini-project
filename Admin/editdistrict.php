<?php
include_once("header.php");
?>
<div class="col-md-6 grid-margin stretch-card">
              <div class="card" style="margin-left: 172px;">
                <div class="card-body">
                  <h4 class="card-title">District Details</h4>
                  <?php
                  if(isset($_GET["disid"]))
                  {
                    $did=$_GET["disid"];
                    include_once("../dboperation.php");
                    $obj=new dboperation();
                    $sqlquery="SELECT * FROM tbldistrict where district_id=$did";
                    $result=$obj->executequery($sqlquery);
                    $row=mysqli_fetch_array($result);
                    ?>
                  
                  <form class="forms-sample" method="post" action="editdistrictaction.php">
                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">District Name</label>
                      <div class="col-sm-9">
                        <input type="text" name="txtdisname" value="<?php echo $row["districtname"];?>" class="form-control" id="exampleInputUsername2" placeholder="Enter District Name">
                      </div>
                    </div>
                   
                    
                    <button type="submit" class="btn btn-primary mr-2" name="btnUpdate">Update</button>
                    <button type="submit" class="btn btn-primary mr-2" name="btnCancel">Cancel</button>
                    <input type="hidden" name="disid" value="<?php echo $row["district_id"];?>">
                  </form>
                </div>
              </div>
            </div>
</div>
<?php
                  }
include_once("footer.php");
?>