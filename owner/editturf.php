<?php
include_once("header.php");
include_once("../dboperation.php");

$obj = new dboperation();
$tid = $_GET["tid"];

$sql = "SELECT * FROM tblturf t 
        INNER JOIN tbllocation l ON t.location_id = l.location_id
        INNER JOIN tbldistrict d ON l.district_id = d.district_id
        INNER JOIN tblcategory c ON c.category_id = t.category_id 
        WHERE turf_id = '$tid'";

$res = $obj->executequery($sql);
$display = mysqli_fetch_array($res);
?>

<!-- Add JavaScript to scroll to the "TURF EDIT" title -->
<script>
    window.onload = function() {
        var targetSection = document.getElementById("turf-edit-title");  // Target the "TURF EDIT" title
        if (targetSection) {
            window.scrollTo({
                top: targetSection.offsetTop - 100,  // Adjust the offset value (100px for example)
                behavior: "smooth"  // Smooth scroll
            });
        }
    };
</script>

<!-- Start banner Area -->
<section class="banner-area" id="home" style="height:325px;">
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-center">
            <div class="banner-content col-lg-10">
                <h5 class="text-white text-uppercase" style="color:black;">On these turfs, we find our </h5>
                <h1>STRENGTH AND UNITY</h1>
            </div>
        </div>
    </div>
</section>
<br>
<br>
<!-- End banner Area -->

<!-- Start Turf Edit Area -->
<div class="inner-information-text">
    <div class="container">
        <h3 id="turf-edit-title" style="text-align:center;">TURF EDIT</h3> <!-- Added id="turf-edit-title" for scrolling -->
    </div>
</div>

<section id="contant" class="contant main-heading team">
    <div class="row"></div>
    <div class="container">
        <div class="contact">
            <div class="col-md-12"></div>
            <form action="editturfaction.php" method="post" enctype="multipart/form-data">

                <div class="mt-10">
                    <b>TURF NAME:</b>
                    <input type="text" name="tname" placeholder="Enter Turf Name" class="single-input" value="<?php echo $display['turfname']; ?>" readonly>
                </div>

                <div class="mt-10">
                    <b>TURF DISTRICT:</b>
                    <input type="text" name="tdis" placeholder="Enter Turf District" class="single-input" value="<?php echo $display['districtname']; ?>" readonly>
</div>
<div class="mt-10">
                    <b>TURF LOCATION:</b>
                    <input type="text" name="tloc" placeholder="Enter Turf Location" class="single-input" value="<?php echo $display['locationname']; ?>" readonly>
</div>
                <div class="mt-10">
                    <b>LANDMARK:</b>
                    <input type="text" name="lmark" placeholder="Enter Landmark" value="<?php echo $display['landmark']; ?>" class="single-input" readonly>
                </div>

                <div class="mt-10">
                    <b>TURF SIZE:</b>
                    <input type="text" name="tsize" placeholder="Enter Turf Size" class="single-input" value="<?php echo $display['size']; ?>" readonly>
                </div>

                <div class="mt-10">
                    <b>AMOUNT PER HEAD</b>
                    <input type="text" name="amount" class="single-input" value="<?php echo $display['turfamount']; ?>">
                </div>

                <div class="mt-10">
                    <b>DESCRIPTION</b>
                    <textarea name="description" required class="single-input"><?php echo $display['description']; ?></textarea>
                </div>

                <div class="mt-10 flex items-center">
                    <b>TURF IMAGE 1:</b>
                    <img src="../upload/<?php echo $display['image1']; ?>" alt="Turf Image" width="100" height="100" class="mr-4">
                    <input type="file" id="timage2" name="timage2" class="single-input border rounded p-2">
                </div>

                <input type="hidden" name="tid" value="<?php echo $tid; ?>">

                <br>
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" name="btnUpdate" class="btn text-white btn-block btn-primary">Update</button>
                    </div>
                    <div class="col-md-6">
                        <button type="button" onclick="window.location.href='turfview.php'" class="btn text-white btn-block btn-primary">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<br>
<br>

<?php include_once("footer.php"); ?>

<script src="../jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $("#district").change(function () {
            var district_id = $(this).val();
            $.ajax({
                type: "POST",
                url: "getturflocation.php",
                data: "did=" + district_id,
                success: function (data) {
                    $("#location").html(data);
                }
            });
        });
    });
</script>
