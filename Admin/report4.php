<?php
include_once('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

 $sqlquery="select * from tblpayment p inner join tblbooking d on d.booking_id=p.booking_id inner join tblcustomer c on
  c.customer_id=d.customer_id";
$result = $obj->executequery($sqlquery);
$i=1;

?>
<div class="main-content container-fluid">
    <div class="page-title">
        <h3>WELCOME</h3>
        <p class="text-subtitle text-muted"><b>Muhammed Nabeel</b></p>
    </div>

<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-9">
            <div style="width:1150px; margin-top:3%">
                <h4 align="center"class="fw-bold py-3 mb-4"><span class="text-muted fw-light" ></span> 
                <b>Payment details</b></h4>
            </div>

           
            <div class="card-body">
                <label for="exampleInputName1"><b>Select date:</b> </label>
                <input type="date" name="date" id="date">
            </div>
        </div>
        <div class="row">

            <div class="col-md-12">

                <div class="table-responsive " id="payment_id">


                <table class="table card-table">
                        <thead>
                            <tr>
                                <th><b>SI NO.</th>
                                <th>Customer Name</th>
                               
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                        <?php
                         while($display=mysqli_fetch_array($result))
                        {
                        ?>
                            <tr>   
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $display["customername"];?></td>  
                              
                                <td><?php echo $display["initial_amount"];?></td>
                               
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


</div>



<br>
<br>
<br>
<br>
<br>



<?php
include_once('footer.php');
?>
<script src="../jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        //alert("a");
        $("#date").change(function () {
            var date = $(this).val(); //departmentid
            $.ajax({
                type: "POST",
                url: "datewise.php",
                data: "date=" + date, //deptid =2
                success: function (data) {
                    $("#payment_id").html(data);
                }
            });
        });
    });
</script>