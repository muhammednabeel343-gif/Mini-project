<?php
include_once("header.php");
require_once("../dboperation.php");
$obj=new dboperation();

 $sqlquery="SELECT * FROM tbldistrict";
$result=$obj->executequery($sqlquery);
?>

<div class="col-md-10 grid-margin stretch-card">
              <div class="card" style="margin-left: 250px;">
                <div class="card-body">
                  <h4 class="card-title"align="center"><b>District Details </h4></b>
                  <p class="card-description">
                  </p>

                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>SI No</th>
                          <th>District Name</th>
                          
                          <th>Edit</th>
                          <th>Delete</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $i=1;
                        while($display=mysqli_fetch_array($result))
                        {
                            ?>
                        <tr>
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $display["districtname"]; ?></td>
                          
                          
                          
                          <td>
                            <a href="editdistrict.php?disid=<?php echo $display["district_id"];?>">Edit</a>
                        </td>
                          <td>
                            <a href="deletedistrict.php?disid=<?php echo $display["district_id"];?>"onclick="return confirm('Are you sure you want to delete???')">Delete</a>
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
<?php
include_once("footer.php");