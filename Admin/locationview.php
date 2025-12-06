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
            
            $("#ddldistrict").change(function()
        {
          
            var district_id=$(this).val();
            
            $.ajax({
                type: "POST",
                url: "getlocation.php",
                data: "did="+district_id,
                success: function(data){
                    $("#details").html(data);
                }
                });
                    
                });
        });
        </script>
<div class="main-content container-fluid">
    <div class="col-11 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary mr-1 mb-3" onclick='window.location.href="Registration.php"'>Add
            New
        </button>
    </div>
    <!-- Hoverable rows start -->
    <div class="row" id="table-hover-row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Sample Table</h4>
                </div>
                <div class="card-content">

                    <!-- table hover -->
                    <div class="table-responsive">
                    <select class="form-control" name="ddldistrict" id="ddldistrict"><option>--select--</option>
                                            <?php
                                            while($display=mysqli_fetch_array($res))
                                            {
                                                ?>
                                                <option value="<?php echo $display["district_id"]?>">
                                                <?php echo $display["districtname"]?>
                                            </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                        <?php
 $sqlquery="SELECT * FROM tbllocation";
$result=$obj->executequery($sqlquery);
?>
  <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>SI No</th>
                          <th>Location Name</th>
                          
                          <th>Edit</th>
                          <th>Delete</th>
                        </tr>
                      </thead>
                      <tbody id="details">
                      <?php
                        $i=1;
                        while($display=mysqli_fetch_array($res))
                        {
                            ?>
                        <tr>
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $display["locationname"]; ?></td>
                          
                          
                          
                          <td>
                            <a href="editlocation.php?locid=<?php echo $display["location_id"];?>">Edit</a>
                        </td>
                          <td>
                            <a href="deletelocation.php?locid=<?php echo $display["location_id"];?>"onclick="return confirm('Are you sure you want to delete???')">Delete</a>
                        </td>
                        </tr>
                    <?php
                        }
                        ?>
                   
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