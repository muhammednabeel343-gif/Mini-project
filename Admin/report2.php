<?php
include("header.php");
include("../dboperation.php");
$obj = new dboperation();
$date=date('y-m-d')
?>
<div class="main-content container-fluid">
    <div class="page-title">
        <h3>WELCOME</h3>
        <p class="text-subtitle text-muted"><b>Muhammed Nabeel</b></p>
    </div>

<!DOCTYPE html>
<html>
<head>
    <title>Cosmic PCB's</title>
</head>

<body style="background-image:url(../Guest/images/account-bg.jpg)">
    <form action="" method="POST">
        <div class="logo">
            <a href="./index.php">
                <br> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <img src="img/logo.png" alt="">&nbsp; &nbsp;</a>
        </div>
        <div class="container" style="width:70%;margin-bottom: 5%;padding-top:0%">
            <div class="col-md-12"
                style="box-shadow: 4px 2px 15px #1b93e1; border-radius:0px; top: 14px; margin-left:-7px;background-color:white">
                <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;padding-top:2%">DATEWISE TURF BOOKING</h2>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label><b>From date:</b></label>
                    </div>
                    <div class="col-md-6">
                        <input style="width:500px;" class="form-control valid" name="fromdate" id="fromdate" type="date" required <?php echo 'max="' . date('Y-m-d').'"';?> onchange="updateToDate()">
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-3" style="text-align:right">
                        <label><b>To date:</b></label>
                    </div>
                    <div class="col-md-6">
                        <input type="date" class="form-control" name="todate" id="todate" style="width:500px;" <?php echo 'max="' . date('Y-m-d').'"';?> required>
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
        <div class="col-md-8" style="margin-left: 20px;box-shadow: 2px 2px 10px #1b93e1; border-radius:50px;margin-top:-15px;background-color:white; width:1160px;" >
            <br>
            <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;">DATEWISE TURF BOOKING REPORT</h2>
            <br>
            <div class="row">
                <div class="col-md-3" style="text-align:right">
                    <label><b>From date:</b></label>
                </div>
                <div class="col-md-6">
                    <input  type="text" class="form-control" name="fromdate" readonly value="<?php echo $fromdate ?>" style="width:584px;">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-3" style="text-align:right">
                    <label><b>To date:</b></label>
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" name="todate" readonly value="<?php echo $todate ?>" style="width:584px;">
                </div>
            </div>
            <br>
            <br>
            <div style="padding-bottom:4%">
                <table class="table table-hover" style="border: 2px solid;width:1000px; margin-left: -10px #adaaaa;margin-left:79px; box-shadow: 3px 3px 11px #777777; padding-bottom:content;background-color:white">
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
                       $sql = "SELECT p.turfname,c.categoryname,bookingdate,districtname,locationname FROM tblturf p 
                       INNER JOIN tbllocation l on p.location_id=l.location_id
                        INNER JOIN tbldistrict d on l.district_id=d.district_id
                         INNER JOIN tblcategory c ON p.category_id = c.category_id
                          INNER JOIN tblbooking o ON p.turf_id = o.turf_id 
                          WHERE  o.bookingdate>= '$fromdate' AND o.bookingdate<= '$todate' ";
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
    <br>
    <br>
    <br>
    <br>

    <?php
    include("footer.php");
    ?>
</body>
</html>