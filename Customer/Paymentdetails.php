<?php
session_start();
include_once('header.php');
include_once("../dboperation.php");

$obj = new dboperation();


$cid=$_SESSION['customerid'];
$date=date('Y-m-d');
 $sql = "Select * from tblpayment p INNER JOIN tblbooking b on p.booking_id=b.booking_id INNER JOIN tbl_turf t on b.turf_id=t.turf_id INNER JOIN tblturftime tt on tt.time_id=b.time_id INNER join tbllocation l on t.location_id=l.location_id inner join tbldistrict d on d.district_id=l.district_id inner join tblcategory c on t.category_id=c.category_id where b.requireddate >='$date' and b.status='Paid' and b.customer_id=$cid;";
$result = $obj->executequery($sql);




	?>
    
<!-- start banner Area -->
<section class="about-banner relative">
	<div class="overlay overlay-bg"></div>
	<div class="container">
		<div class="row d-flex align-items-center justify-content-center">
			<div class="about-content col-lg-12">
				<h1 class="text-white">
					Payment Details
				</h1>
				<p class="text-white link-nav"><a href="index.html">Home </a> <span class="lnr lnr-arrow-right"></span>
					<a href="turfdetails.php">Turf Details</a></p>
			</div>
		</div>
	</div>
</section>
<!-- End banner Area -->

<!-- Start insurence-one Area -->
<form >
	<section class="insurence-one-area section-gap">
		<div class="container">
			<div class="row align-items-left">
				<div class="col-12">

                <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>SI No</th>
                          <th>Turf Details</th>
                          <th>Category</th>
                          <th>Required Date</th>
                          <th>Time Slot</th>
                          <th>Total Amount</th>
                          <th>Paid Amount</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody id="details">
                      <?php
                        $i=1;
                        while($display=mysqli_fetch_array($result))
                        {
                            ?>
                        <tr>
                          <td><?php echo $i++; ?></td>
                          <td><?php echo $display["turfname"]; ?><br>
                         <?php echo $display["locationname"]; ?><br>
                         <?php echo $display["districtname"]; ?></td>
                          <td><?php echo $display["categoryname"]; ?></td>
                          <td><?php echo $display["requireddate"]; ?></td>
                          <td><?php echo $display["time"]; ?></td>
                          <td><?php echo $display["totalamount"]; ?></td>
                          
                          <td><?php echo $display["initial_amount"]; ?></td>
                          <td><?php echo $display["status"]; ?></td>
                       
                        </tr>
                    <?php
                        }
                        ?>
                   
                      </tbody>
                    </table>



						</div>



			</div>
		</div>
		<!-- <div class="container"> -->
		
		<!-- </div> -->
	</section>
</form>

<?php
include_once('footer.php');
?>
