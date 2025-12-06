<?php
include_once ('header.php');
include_once("../dboperation.php");
$obj=new dboperation();
$sql="SELECT * FROM tbldistrict";
$res=$obj->executequery($sql);
?>
<script src="../jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function()
        {
            
            $("#date").change(function()
        {
          
            var date=$(this).val();
            
            $.ajax({
                type: "POST",
                url: "getownerrequest.php",
                data: "date="+date,
                success: function(data){
                    $("#details").html(data);
                }
                });
                    
                });
        });
        </script>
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
                    <label for="first-name-column"  >Date</label>
                    </div>
                    <input type="date" name="date" id="date" class="form-control">
                
  <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>SI No</th>
                          <th>Owner name</th>
                          
                          <th>Proof
                          </th>
                          <th>Status</th>
                          <th>View more</th>
                        </tr>
                      </thead>
                      <tbody id="details">
                     
                      
                   
                      </tbody>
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