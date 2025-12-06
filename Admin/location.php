<?php
include_once ('header.php');
include_once("../dboperation.php");
$obj=new dboperation();
$sql="SELECT * FROM tbldistrict";
$res=$obj->executequery($sql);
?>
<div class="main-content container-fluid">
    <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-primary mr-1 mb-3" onclick='window.location.href="view.php"'>View
            Data </button>
    </div>
    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Location Registeration Form</h4>

                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form" method="POST" action="locationaction.php">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="first-name-column">District Name</label>
                                            <select class="form-control" name="ddldistrict"><option>--select--</option>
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
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="last-name-column">Location</label>
                                            <input type="text" id="last-name-column" class="form-control"
                                                placeholder="Enter Location" name="txtlocname" required>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end mt-5">
                                        <button type="submit" name="btnsubmint" class="btn btn-primary mr-2">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php
include_once ('footer.php');
?>