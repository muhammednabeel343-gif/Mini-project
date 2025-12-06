<?php
include_once("header.php");
?>
<div class="col-md-10 grid-margin stretch-card">
  
              <div class="card" style="margin-left: 250px;">
                <div class="card-body">
                  <h4 class="card-title" align="center"><b>District Registration </h4></b>
                  <p class="card-description">
                  </p>
                  <form class="forms-sample" method="POST" action="districtaction.php">
                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-2 col-form-label"><b>District Name:</label></b>
                      <div class="col-sm-10">
                        <input type="text" name="txtdisname" class="form-control" id="exampleInputUsername2" placeholder="Enter District Name">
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