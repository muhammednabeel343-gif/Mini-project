<?php
include_once('header.php');
include_once("../dboperation.php");

$tid = $_GET['tid'];
$sql = "SELECT * FROM tblturf t 
           INNER JOIN tbllocation l on t.location_id=l.location_id  
           INNER JOIN tbl_owner o ON o.owner_id = t.owner_id WHERE t.turf_id = '$tid'";

$obj = new dboperation();

$res = $obj->executequery($sql);
$row = mysqli_fetch_array($res);
?>

<script src="../jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        // Scroll to the "Turf Details" title when the page loads
        $('html, body').animate({
            scrollTop: $('#turfDetailsTitle').offset().top
        }, 1000); // Scroll duration (1000ms = 1 second)
    });
</script>

<section class="banner-area" id="home" style="height: 325px;">
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-center">
            <div class="banner-content col-lg-10 text-center">
            <h5 class="text-white text-uppercase" style="color:black;">On these turfs, we find our </h5>
				<h1>
				STRENGTH AND UNITY
				</h1>
            </div>
        </div>
    </div>
</section>
<br>
<br>
<div class="main-content container-fluid mt-4">
    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <div class="card">
                <div class="card-header text-center">
                    <!-- Added id="turfDetailsTitle" here -->
                    <h4 class="card-title" id="turfDetailsTitle">Turf Details</h4>
                </div>
                
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5><?php echo $row['turfname']; ?></h5>
                        
                        <h6><p class="text-muted"><?php echo $row['locationname']; ?></p></h6>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <img src="../upload/<?php echo $row['image1']; ?>" class="img-fluid rounded mb-3" alt="Turf Image 1" style="height: 250px; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <img src="../upload/<?php echo $row['image2']; ?>" class="img-fluid rounded mb-3" alt="Turf Image 2" style="height: 250px; object-fit: cover;">
                        </div>
                    </div>

                    <table class="table">
                        <tbody>
                            <tr>
                                <th>Size</th>
                                <td><?php echo $row['size']; ?></td>
                            </tr>
                            <tr>
                                <th>Turf Amount</th>
                                <td><?php echo $row['turfamount']; ?></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?php echo $row['description']; ?></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="text-center mt-1">
                        <a href="editturf.php?tid=<?php echo $tid; ?>" class="btn text-white btn-block btn-primary">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<br>

<?php include_once('footer.php'); ?>



