<?php
include_once("header.php");
include_once("../dboperation.php");

$obj = new dboperation();
$sql = "select * from tbldistrict";
$res = $obj->executequery($sql);
$sql1 = "select * from tblcategory";
$res1 = $obj->executequery($sql1);
?>




<!-- start banner Area -->
<section class="banner-area relative">
	<div class="overlay overlay-bg"></div>
	<div class="container">
		<div class="row fullscreen align-items-center justify-content-between">
			<div class="col-lg-6 col-md-6 banner-left">
				<h6 class="text-white">Away from monotonous life</h6>
				<h1 class="text-white">Magical Travel</h1>
				<p class="text-white">
					If you are looking at blank cassettes on the web, you may be very confused at the difference in
					price. You may see some for as low as $.17 each.
				</p>
				<a href="#" class="primary-btn text-uppercase">Get Started</a>
			</div>
			<div class="col-lg-4 col-md-6 banner-right">

				<div class="tab-content" id="myTabContent">
					<div class="tab-pane fade show active" id="flight" role="tabpanel" aria-labelledby="flight-tab">
						<form class="form-wrap" method ="post" action="#">
							
						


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
							<br>

							<b>LOCATION:</b>
							<br>
							<select name="ddllocation" id="location" class="single-input">

								<option>--Select Location--</option>


							</select><br>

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

							</select><br>

							
<input type="submit" class="primary-btn text-uppercase" value="search" name="search">
							
						</form>
					</div>
					<div class="tab-pane fade" id="hotel" role="tabpanel" aria-labelledby="hotel-tab">
						<form class="form-wrap">
							<input type="text" class="form-control" name="name" placeholder="From "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'From '">
							<input type="text" class="form-control" name="to" placeholder="To "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'To '">
							<input type="text" class="form-control date-picker" name="start" placeholder="Start "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'Start '">
							<input type="text" class="form-control date-picker" name="return" placeholder="Return "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'Return '">
							<input type="number" min="1" max="20" class="form-control" name="adults"
								placeholder="Adults " onfocus="this.placeholder = ''"
								onblur="this.placeholder = 'Adults '">
							<input type="number" min="1" max="20" class="form-control" name="child" placeholder="Child "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'Child '">
							<a href="#" class="primary-btn text-uppercase">Search Hotels</a>
						</form>
					</div>
					<div class="tab-pane fade" id="holiday" role="tabpanel" aria-labelledby="holiday-tab">
						<form class="form-wrap">
							<input type="text" class="form-control" name="name" placeholder="From "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'From '">
							<input type="text" class="form-control" name="to" placeholder="To "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'To '">
							<input type="text" class="form-control date-picker" name="start" placeholder="Start "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'Start '">
							<input type="text" class="form-control date-picker" name="return" placeholder="Return "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'Return '">
							<input type="number" min="1" max="20" class="form-control" name="adults"
								placeholder="Adults " onfocus="this.placeholder = ''"
								onblur="this.placeholder = 'Adults '">
							<input type="number" min="1" max="20" class="form-control" name="child" placeholder="Child "
								onfocus="this.placeholder = ''" onblur="this.placeholder = 'Child '">
							<a href="#" class="primary-btn text-uppercase">Search Holidays</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End banner Area -->
<?php
if(isset($_POST["search"]))
{

$ddldistrict = $_POST["ddldistrict"]; 
$location = $_POST["ddllocation"]; 
$ddlcategory = $_POST["ddlcategory"];

  $sqlquery1="select * from tblturf t inner join tbldistrict d on t.district_id=d.district_id inner join tbllocation l on l.location_id=t.location_id INNER join tblcategory c on c.category_id=t.category_id";
if ($ddldistrict != 0) 
{ 
	 $sqlquery1 .= " AND d.district_id = $ddldistrict"; 
} 
  
 else  
 if ($location != 0) 
 { 
     $sqlquery1 .= " AND l.location_id = $location "; 
 } 
 else 
 if ($ddlcategory != 0) 
 { 
    $sqlquery1 .= " AND c.category_id = $ddlcategory"; 
 }

 $sqlquery1;

$result1=$obj->executequery($sqlquery1);

	?>




<!-- Start popular-destination Area -->
<section class="popular-destination-area section-gap">
	<div class="container">
		<div class="row d-flex justify-content-center">
			<div class="menu-content pb-70 col-lg-8">
				<div class="title text-center">
					<h1 class="mb-10">Popular Turfs</h1>
				</div>
			</div>
		</div>

<?php
while(
	$display1=mysqli_fetch_array($result1)
){
	?>

		<div class="row">
			<div class="col-lg-4">
				<div class="single-destination relative">
					<div class="thumb relative">
						<div class="overlay overlay-bg"></div>
						<img class="img-fluid" src="../upload/<?php echo $display1['image1']?>"width="100" height="100" alt="">
					</div>
					<div class="desc">
						<a href="turfdetails.php?tid=<?php echo $display1['turf_id']?>" class="price-btn"><?php echo $display1['turfname']?></a>
						<h4><?php echo $display1['turfname']?></h4>
						<p><?php echo $display1['locationname']?></p>
					</div>
				</div>
			</div>
		
		</div>


		<?php
}
		?>
	</div>

</section>




<?php
}
?>
<!-- End popular-destination Area -->


<!-- Start price Area -->

<?php
include_once('footer.php');
?>
<script src="../jquery-3.7.1.min.js"></script>
<script>

	$(document).ready(function () {
		$("#district").change(function () {

			var district_id = $(this).val();

			$.ajax({
				type: "POST",
				url: "getlocation.php",
				data: "did=" + district_id,
				success: function (data) {
					$("#location").html(data);
				}
			});

		});
	});
</script>