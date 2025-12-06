<?php
include_once("header.php");
include_once("../dboperation.php");

$obj = new dboperation();
$id = $_GET["id"];

$sql = "SELECT * FROM tblturftime WHERE time_id='$id'";
$res = $obj->executequery($sql);
$display = mysqli_fetch_array($res);
?>

<!-- Start banner Area -->
<section class="banner-area" id="home" style="height:325px;">
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-center">
            <div class="banner-content col-lg-10 text-center">
                <h5 class="text-white text-uppercase" style="color:blue;">Now you can feel the Heat</h5>
                <h1>Smart New Future</h1>
                <!-- <a href="#" class="primary-btn text-uppercase">Buy Now</a> -->
            </div>
        </div>
    </div>
</section>
<!-- End banner Area -->

<!-- Start Turf Edit Area -->
<div class="inner-information-text">
    <div class="container">
        <h3 class="text-center">Turf Edit</h3>

        <form action="edittimeaction.php" method="post">
            <div class="form-group mt-4">
                <label for="turfName"><b>Turf Name:</b></label>
                <input type="text" id="time" name="time" placeholder="Enter Turf Name" class="form-control"
                    value="<?php echo $display['time']; ?>" required>


                <input type="hidden" id="timeid" name="timeid" placeholder="" class="form-control"
                    value="<?php echo $id ?>" required>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <button type="submit" name="btnUpdate" class="btn btn-primary btn-block">Update</button>
                </div>
                <div class="col-md-6">
                <button type="button" onclick="window.location.href='turftimeview.php'" class="btn text-white btn-block btn-primary">
                Cancel</button>
                </div>

            </div>
            </br>
        </form>
    </div>
</div>
<!-- End Turf Edit Area -->

<br>
<br>
<br>
<br>
<br>
<?php
include_once("footer.php");
?>