<?php
include_once ("header.php");
include_once ("../dboperation.php");

$obj = new dboperation();
$sql = "select * from tbldistrict";
$res = $obj->executequery($sql);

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
		<h3 style="text-align:center;">TIME VIEW</h3>

	</div>
</div>
<section id="contant" class="contant main-heading team">
	<div class="row"></div>
	<div class="container">
		<div class="contact">
			<div class="col-md-12">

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