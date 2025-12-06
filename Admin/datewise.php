<?php
require_once("../dboperation.php");
$obj=new dboperation();
 $date=$_POST["date"];
  $sqlquery="select * from tblpayment p inner join tblbooking d on d.booking_id=p.booking_id inner join tblcustomer c on c.customer_id=d.customer_id
   where p.paymentdate='$date'";
$result = $obj->executequery($sqlquery);
$i=1;
$t=0;
?>
<table class="table card-table">
                        <thead>
                            <tr>
                                <th>SI NO:</th>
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
                                <?php $t+= $display["initial_amount"];?>
                            </tr>
                       <?php     
                        }
?>
                        </tbody>
                    </table>
                    <br>
                    <br>
                    <h1 align="center">TOTAL:<?php echo $t ?></h1>
                    <br>
