<?php
include_once ("header.php");
include_once ("../dboperation.php");

$obj = new dboperation();
$sql = "select * from tbldistrict";
$res = $obj->executequery($sql);


$sql1 = "select * from tblcategory";
$res1 = $obj->executequery($sql1);


?>


<!-- Start banner Area -->
<section class="banner-area" id="home">
	<div class="container">
		<div class="row fullscreen d-flex align-items-center justify-content-center">
			<div class="banner-content col-lg-10">
				<h5 class="text-white text-uppercase" style="color:blue;">Now you can feel the Heat</h5>
				<h1>
					Smart New Future
				</h1>
				<a href="#" class="primary-btn text-uppercase">Buy Now</a>
			</div>
		</div>
	</div>
</section>
<!-- End banner Area -->
<!-- Start Sample Area -->
<br>



<div class="inner-information-text">
	<div class="container">
		<h3 style="text-align:center;">TURF REGISTRATION</h3>

	</div>
</div>
<section id="contant" class="contant main-heading team">
	<div class="row"></div>
	<div class="container">
		<div class="contact">
			<div class="col-md-12">

			</div>
			<form action="turfregaction.php" method="post" enctype="multipart/form-data">


				<div class="mt-10">
					<b>TURF NAME:</b>
					<input type="text" name="tname" placeholder="Enter Turf Name" required class="single-input">

				</div>


				<div class="mt-10">   
					<b>DISTRICT:</b>
					<br>
					<select name="ddldistrict" id="district" class="single-input">
						<option>--Select District-- </option>
						<?php
						while ($display = mysqli_fetch_array($res)) {
							?>
							<option value="<?php echo $display["district_id"] ?>">
								<?php echo $display["districtname"] ?>
							</option>
							<?php
						}
						?>
						
					</select>

					<b>LOCATION:</b>
					<br>
					<select name="ddllocation" id="location" class="single-input">

						<option>--Select Location--</option>


					</select>
					<div class="mt-10">   
					<b>CATEGORY:</b>
					<br>
					<select name="ddlcategory" id="category" class="single-input">
						<option>--Select Category--</option>
						<?php
						while ($display = mysqli_fetch_array($res1)) {
							?>
							<option value="<?php echo $display["category_id"] ?>">
								<?php echo $display["categoryname"] ?>
							</option>
							<?php
						}
						?>
						
					</select>






					<div class="mt-10">
						<b>LANDMARK:</b>
						<input type="text" name="lmark" placeholder="Enter Landmark" required class="single-input">


						<div class="mt-10">
							<b>TURF SIZE:</b>
							<input type="text" name="tsize" placeholder="Enter Turf Size" required class="single-input">
							

							<div class="mt-10">
								<b>AMOUNT PER HEAD</b>
								<input type="text" name="amount" placeholder="Enter Amount per Head" required
									class="single-input">
								


								<div class="mt-10">
									<b>TURF IMAGE1:</b>
									<input type="file" name="timage1" placeholder="Enter Turf Size" required
										class="single-input">
									

									<div class="mt-10">
										<b>TURF IMAGE2:</b>
										<input type="file" name="timage2" placeholder="Enter Turf Size" required
											class="single-input">
											<br>
										
										<div class="row">
											<div class="col-md-6">
												<button type="submit" name="btnRegister"
													class="btn text-white btn-block btn-primary">Register</button>

											</div>
											<div class="col-md-6">
												<button type="reset" name="btnCancel"
													class="btn text-white btn-block btn-primary">Cancel
												</button>
											</div>
										</div>
									</div>
									<div class="input-group-icon mt-10">

										<div class="form-select" id="default-select">

										</div>
									</div>


			</form>
		</div>

	</div>
	</div>
</section>
<?php
include_once ("footer.php");

?>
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