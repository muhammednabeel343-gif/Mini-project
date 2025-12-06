<?php
include("header.php");
include("../dboperation.php");
$obj = new dboperation();

?>
<div class="main-content container-fluid">
    <div class="page-title">
        <h3>WELCOME</h3>
        <p class="text-subtitle text-muted"><b>Muhammed Nabeel</b></p>
    </div>


<body>
    <form action="Excel/excel1.php" method="post">
        <div class="logo">
            <a href="./adminhome.php">
                <br> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <img src="img/logo.png" alt="">&nbsp; &nbsp;</a>
        </div><div style="width:925px; margin-top:-1%">
        <h3 align="right">Report showing the total bookings from each district</h3></div><br>
        <div class="container" style="width:85%;margin-left:6%;margin-bottom: 8%; padding-left:40px;">
            <div class="row">
                <div class="col-md-12"
                    style="box-shadow: 2px 2px 10px #1b93e1; border-radius:15px; top: 106px;    margin-bottom: 59px;">
                    <div class="row" style="margin-left: 5%;margin-top: 4%;margin-bottom: -4%;">
                        <input type="submit" name="addnew" value="Export" class="btn btn-primary"
                            style="margin-left:-3.5%">
                    </div>
                    <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;"> REPORT</h2>
                    <div class="form-horizontal" style="margin-left:22px;margin-right:22px  ">
                        <table class="table table-hover"
                            style="border: 4px solid #adaaaa; box-shadow: 3px 3px 11px #777777; margin-bottom:5%">

                            <tr>
                                <th> Sl.No </th>
                                <th> District Name </th>
                               


                                <th>Booking count</th>
                            </tr>
                            <?php
                            $s = 1;
                            //$sql="select de.department_name,d.* from tbl_doctor d inner join tbl_department de on d.department_id=de.department_id";
                             $query = "select d.districtname, count(c.booking_id) as bookingcount from tblbooking c INNER join tblturf t ON t.turf_id=c.turf_id
inner join tbllocation l on t.location_id=l.location_id inner join tbldistrict d on d.district_id=l.district_id group by d.districtname";


                            $result = $obj->executequery($query);
                            while ($display = mysqli_fetch_array($result)) {
                                ?>
                                <tr>
                                    <td class="py-1"><?php echo $s++; ?></td>
                                    <!-- <td> <?php echo $display["turfname"]; ?></td> -->
                                    <td> <?php echo $display["districtname"]; ?></td>

                                    <td> <?php echo $display["bookingcount"]; ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </table>

                    </div>
                </div>
            </div>
            <div> </div>
        </div>
        </div>
    </form>
</body>

</html>
<?php
include("footer.php");
?>