<?php
include_once("header.php");
?>
<div class="col-md-6 grid-margin stretch-card">
              <div class="card" style="margin-left: 172px;">
                <div class="card-body">
                  <h4 class="card-title">Category Details</h4>
                  <?php
                  if(isset($_GET["catid"]))
                  {
                    $courseid=$_GET["catid"];
                  

                  require_once("../dboperation.php");
                  $obj= new dboperation;
                  $sqlquery="SELECT * from tblcategory";
                  $result=$obj->executequery($sqlquery);
                  $row=mysqli_fetch_array($result);

                  
                  
                  ?>
                  <form class="forms-sample" method="post" action="editcategoryaction.php" enctype="multipart/form-data">
                    <div class="form-group row">
                      
                      <div class="col-sm-9">
                      
            

                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Category Name:</label>
                      <div class="col-sm-9">
                      <input type="text" value="<?php echo $row["categoryname"];?>" name="txtcatname" class="form-control" id="exampleInputEmail2" placeholder="course name">
                      </div>
                    </div>
                    <div class="form-group row">
                      
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Image:</label>
                      <div class="col-sm-9">
                      <img src="../upload/<?php echo $row["image"];?>" width="50" height="50">
                    
                        <input type="file" name="catphoto" class="form-control" id="exampleInputUsername2" placeholder="photo">
                      </div>
                    </div>
                    <input type="hidden" name="category_id" value="<?php echo $row["category_id"];?>">
                    <button type="submit" name="btnUpdate" class="btn btn-primary mr-2">Update</button>
                    <button class="btn btn-light">Cancel</button>
                    <input type="hidden" name="catid" value="<?php echo $row["category_id"];?>">
                  </form>
                </div>
              </div>
            </div>
</div>
<?php
                  }               
include_once("footer.php");
?>