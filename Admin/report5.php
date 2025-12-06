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
    <form action="Excel/turfreport.php" method="post">
        <div class="logo">
            <a href="./adminhome.php">
                <br> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <img src="img/logo.png" alt="">&nbsp; &nbsp;</a>
        </div><div style="width:848px; margin-top:-1%">
        <h3 align="right">Report showing the details of registered turfs</h3></div><br>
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
                                <th>  Turf Name </th>
                                <th>  Turf District Name </th>
                                <th>  Turf Location Name </th>
                                <th>  Turf Category Name </th>

                                <th>  Turf Owner Name </th>
                               


                            </tr>
                            <?php
                            $s = 1;
                            //$sql="select de.department_name,d.* from tbl_doctor d inner join tbl_department de on d.department_id=de.department_id";
                             $query = "select* from tblturf f inner join tbl_owner o on o.owner_id=f.owner_id inner join tblcategory a on a.category_id=f.category_id inner join tbllocation l on
                              l.location_id=f.location_id inner join tbldistrict d on d.district_id=l.district_id"; 

                            $result = $obj->executequery($query);
                            while ($display = mysqli_fetch_array($result)) {
                                ?>
                                <tr>
                                    <td class="py-1"><?php echo $s++; ?></td>
                                     <td> <?php echo $display["turfname"]; ?></td>
                                    <td> <?php echo $display["districtname"]; ?></td>
                                    


                                    <td> <?php echo $display["locationname"]; ?></td>
                                    <td> <?php echo $display["categoryname"]; ?></td>
                                    <td> <?php echo $display["ownername"]; ?></td>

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