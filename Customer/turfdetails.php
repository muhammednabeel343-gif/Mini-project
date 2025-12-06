<?php
include_once('header.php');
include_once("../dboperation.php");

$obj = new dboperation();

$tid = $_GET['tid'];

$sql = "Select * from tblturf t INNER JOIN tbllocation l on t.location_id=l.location_id INNER JOIN tblcategory c on c.category_id=t.category_id INNER join tbl_owner o on o.owner_id=t.owner_id where t.turf_id='$tid'";
$result = $obj->executequery($sql);

$display = mysqli_fetch_array($result)


	?>


<!-- start banner Area -->
<section class="about-banner relative">
	<div class="overlay overlay-bg"></div>
	<div class="container">
		<div class="row d-flex align-items-center justify-content-center">
			<div class="about-content col-lg-12">
				<h1 class="text-white">
					Turf Details
				</h1>
				<p class="text-white link-nav"><a href="index.html">Home </a> <span class="lnr lnr-arrow-right"></span>
					<a href="turfdetails.php">Turf Details</a></p>
			</div>
		</div>
	</div>
</section>
<!-- End banner Area -->

<!-- Start insurence-one Area -->
<form action="booking.php" method="POST">
	<section class="insurence-one-area section-gap">
		<div class="container">
			<div class="row align-items-left">
				<div class="col-lg-4 insurence-center">
					<img class="img-fluid img-one" src="../upload/<?php echo $display["image1"]; ?>"width="500" height="500" alt="turf image">
				</div>



				<div class="col-lg-4 insurence-right">
					<h6 class="text-uppercase">About turf</h6>
					<h1><?php echo $display["turfname"]; ?></h1>
					<div class="list-wrap">
						<ul>
							<li> Location: <?php echo $display["locationname"]; ?></li>
							<li> Landmark: <?php echo $display["landmark"]; ?> </li>
							<li> Size of Turf: <?php echo $display["size"]; ?></li>
							<li> Price per head: <?php echo $display["turfamount"]; ?> Rs</li>
						</ul>
					</div>

				</div>


				<div class="col-lg-4 insurence-right">
					<h6 class="text-uppercase">BOOK TURF</h6>
					<h1><?php echo $display["turfname"]; ?></h1>
					<div class="list-wrap">
					<ul>
						<label>Date:</label>
						<input type="date" name="requireddate">
						<div class="mt-10">
							<label>Time:</label>

							<select name="ddlturftime" id="turf" class="single-input">
								<option>--Select Time-- </option>
								<?php

								$sql1 = "select * from tblturftime where turf_id='$tid'";
								$result1 = $obj->executequery($sql1);

								while ($display1 = mysqli_fetch_array($result1)) {
									?>
									<option value="<?php echo $display1["time_id"] ?>">
										<?php echo $display1["time"] ?>
									</option>
									<?php
								}
								?>

							</select><br>
							<input type="submit" class="primary-btn text-uppercase" value="BOOK NOW" name="book now">
					</ul>

					</div>

				</div>


			</div>
		</div>
		<!-- <div class="container"> -->
		
		<!-- </div> -->
	</section>
</form>
<!-- End insurence-one Area -->

<?php
include_once('footer.php');
?>