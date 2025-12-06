<?php 
include_once('header.php');
include_once("../dboperation.php");

$obj = new dboperation();


$oid=$_SESSION['owner_id'];
$date=date('Y-m-d');
 $sql = "Select * from tblpayment p INNER JOIN tblbooking b on p.booking_id=b.booking_id INNER JOIN tblcustomer ct on b.customer_id=ct.customer_id inner join tbl_turf t on t.turf_id=b.turf_id INNER JOIN tblturftime tt on tt.time_id=b.time_id  inner join tblcategory c on t.category_id=c.category_id where b.requireddate >='$date' and b.status='Paid' and t.owner_id=$oid;";
$result = $obj->executequery($sql);




	?>

<!-- Start banner Area -->
<section class="banner-area" id="home" style="height:300px;">
	<div class="container">
		<div class="row fullscreen d-flex align-items-center justify-content-center">
			<div class="banner-content col-lg-10" style="margin-top:-500px;">
			<h3 style="text-align:center;color:white;" >PAYMENT DETAILS</h3>
				
			</div>
		</div>
	</div>
</section>
<!-- End banner Area -->
<!-- Start Sample Area -->
<br>



<div class="inner-information-text">
	<div class="container">
		

	</div>
</div>
<section id="contant" class="contant main-heading team">

	<div class="container">
		<div class="row">
			<div class="col-12">
            <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>SI No</th>
                          <th>Customer Details</th>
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
                          <td><?php echo $display["customername"]; ?><br>
                         <?php echo $display["customeremail"]; ?><br>
                         <?php echo $display["contactno"]; ?></td>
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