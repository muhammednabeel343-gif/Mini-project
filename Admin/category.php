<?php
include_once("header.php");
?>
<div class="col-md-10 grid-margin stretch-card">
  
              <div class="card" style="margin-left: 250px;">
                <div class="card-body">
                  <h4 class="card-title" align="center"><b>Category Registration </h4></b>
                  <p class="card-description">
                  </p>
                  <form class="forms-sample" method="POST" action="categoryaction.php" enctype="multipart/form-data">
                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-2 col-form-label"><b>Category Name:</label></b>
                      <div class="col-sm-10">
                        <input type="text" name="txtcatname" class="form-control" id="exampleInputUsername2" placeholder="Enter category Name" required>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-2 col-form-label"><b>IMAGE</label></b>
                      <div class="col-sm-10">
                        <input type="file" name="catphoto" class="form-control" id="exampleInputUsername2" placeholder="photo" required>
                      </div>
                    </div>
                    
                    <button type="submit" name="btnRegister" class="btn btn-primary mr-2">Register</button>
                    <button type="submit" name="btnCancel" class="btn btn-primary mr-2">Cancel</button>
                  </form>



                  
                </div>
              </div>
            </div>
</div>

<?php
include_once("footer.php");
?>