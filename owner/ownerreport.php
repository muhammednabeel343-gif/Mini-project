<?php
include_once ("header.php");
include_once ("../dboperation.php");

$obj = new dboperation();



?>
<section class="banner-area" id="home" style="height:470px;" >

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
	<h3 style="text-align:center;">DATEWISE INCOME</h3>

</div>
</div>
<section id="contant" class="contant main-heading team">
<div class="row"></div>
<div class="container">
	<div class="contact">
		<div class="col-md-12">

		</div>
        <div class="container" style="width:70%;margin-bottom: 5%;padding-top:0%">
            <div class="col-md-12"
                style="box-shadow: 4px 2px 15px #1b93e1; border-radius:0px; top: -15px; margin-left:-7px;background-color:white">
                <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;padding-top:2%"></h2>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label><b>From date:</b></label>
                    </div>
                    <div class="col-md-6">
                        <input style="width:500px;" class="form-control valid" name="fromdate" id="fromdate" type="date" required <?php echo 'max="' . date('Y-m-d').'"';?> onchange="updateToDate()" required>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label><b>To date:</b></label>
                    </div>
                    <div class="col-md-6">
                        <input type="date" class="form-control" name="todate" id="todate" style="width:500px;" required <?php echo 'max="' . date('Y-m-d').'"';?> required>
                    </div>
                </div>
                <br>
                <div class="row">
                    <input type="submit" name="btnsubmit" value="Submit" id="btnsubmit" class="btn btn-primary" style="width:100px; margin-left: 400px;">
                </div>
                <br>
            </div>
        </div>
    </form>

    <?php
    if (isset($_POST["btnsubmit"])) {
        $fromdate = $_POST["fromdate"];
        $todate = $_POST["todate"];
        $_SESSION['fdate'] = $fromdate;
        $_SESSION['tdate'] = $todate;

        $s = 1;
        ?>
        <div class="col-md-8" style="margin-left: 200px;box-shadow: 2px 2px 10px #1b93e1; border-radius:50px;margin-top:-15px;background-color:white">
            <br>
            <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;">DATEWISE TURF BOOKING REPORT</h2>
            <br>
            <div class="row">
                <div class="col-md-3" style="text-align:right">
                    <label><b>From date:</b></label>
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" name="fromdate" readonly value="<?php echo $fromdate ?>" style="width:500px;">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-3" style="text-align:right">
                    <label><b>To date:</b></label>
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" name="todate" readonly value="<?php echo $todate ?>" style="width:500px;">
                </div>
            </div>
            <br>
            <br>
            <div style="padding-bottom:4%">
                <table class="table table-hover" style="border: 2px solid;margin-left: -10px #adaaaa;margin-left:67px; box-shadow: 3px 3px 11px #777777; padding-bottom:content;background-color:white">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>District Name</th>
                            <th>Location Name</th>

                            <th>Turf Name</th>
                            <th>Category</th>
                            <th>Booked date</th>
                            
                            
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                       $sql = "select initial_amount from tblpayment p inner join tblbooking d on d.booking_id=p.booking_id inner join 
                       
                       tbl_owner c on c.owner_id=d.turf_id inner join tblturf t on t.turf_id=d.turf_id;>= '$fromdate' AND o.bookingdate<= '$todate' ";
                        $res = $obj->executequery($sql);

                        while ($display = mysqli_fetch_array($res)) {
                            echo "<tr>";
                            echo "<td>" . $s++ . "</td>";
                            echo "<td>" . $display["districtname"] . "</td>";
                            echo "<td>" . $display["locationname"] . "</td>";
                           
                            echo "<td>" . $display["turfname"] . "</td>";
                            echo "<td>" . $display["categoryname"] . "</td>";
                            echo "<td>" . $display["bookingdate"] . "</td>";

                            
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
    }
    ?>

    <script src="../jquery-3.6.0.min.js"></script>
    <script>
        function updateToDate() {
            var fromDateInput = document.getElementById('fromdate');
            var fromDateValue = fromDateInput.value;
            if (fromDateValue) {
                var toDateInput = document.getElementById('todate');
                toDateInput.setAttribute('min', fromDateValue);
                // Clear the To date if it is before the new minimum
                if (toDateInput.value < fromDateValue) {
                    toDateInput.value = '';
                }
            }
        }
    </script>

    <?php
    include("footer.php");
    ?>
</body>
</html>