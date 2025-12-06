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

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Turf Management</title>
</head>

<body>
    <form action="Excel/excel3.php" method="post">
        <div class="logo">
            <a href="./adminhome.php">
                <br> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                <img src="img/logo.png" alt="">&nbsp; &nbsp;</a>
        </div><div style="width:1200px; margin-top:-1%">
        <h3 align="center">Report showing the details of registered turf owners </h3></div>
        <div class="container" style="width:95%;margin-left:50%;margin-bottom: 18%; margin:30px;">
            <div class="row">
                <div class="col-md-12"
                    style="box-shadow: 2px 2px 10px #1b93e1; border-radius:15px; top: 106px;    margin-bottom: 9px;">
                    <div class="row" style="margin-left: 5%;margin-top: 4%;margin-bottom: -4%;">
                        <input type="submit" name="addnew" value="Export" class="btn btn-primary"
                            style="margin-left:-3.5%">
                    </div>
                    <h2 style="text-align: center;margin-top: 6%;font-family: fantasy;"> REPORT</h2>
                    <div class="form-horizontal" style="margin-left:22px;margin-right:22px  ">
                        <table class="table table-hover"
                            style="border: 2px solid #adaaaa; box-shadow: 3px 3px 11px #777777; margin-bottom:5%">

                            <tr>
                                <th> Sl.No </th>
                                <th> owner Name </th>
                                <th> District </th>
                                
                                <th> Contact Number </th>
                                <th> Proof </th>
                                <th> Email </th>

                                
                               


                            </tr>
                            <?php
                            $s = 1;
                            
                            $query = "select c.ownername,c.contactno,c.proof,c.email,d.districtname 
                            from tbl_owner c  INNER join tbldistrict d ON d.district_id=c.district_id ";



                            $result = $obj->executequery($query);
                            while ($display = mysqli_fetch_array($result)) {
                                ?>
                                <tr>
                                    <td class="py-1"><?php echo $s++; ?></td>
                                    <td> <?php echo $display["ownername"]; ?>
                                    <td> <?php echo $display["districtname"]; ?></td>
                                    
                                    <td> <?php echo $display["contactno"]; ?></td>
                                    <td><img class="img-fluid" src="../upload/<?php echo $display['proof']?>" 
                                    alt="" style="width:100px;height:100px;"></td>
                                    <td> <?php echo $display["email"]; ?></td>




                                    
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