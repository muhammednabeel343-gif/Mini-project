<?php
include_once ("header.php");

include_once ("../dboperation.php");

$obj = new dboperation();
$sql = "select * from tbldistrict";
$res = $obj->executequery($sql);

?>
<script src="../jquery-3.7.1.min.js"></script>
<script>
   $(document).ready(function () {

      $("#district").change(function () {

         var district_id = $(this).val();

         $.ajax({
            type: "POST",
            url: "getownerlocation.php",
            data: "did=" + district_id,
            success: function (data) {
               $("#location").html(data);
            }
         });

      });
   });
</script>
<div class="inner-page-banner">
   <div class="container">
   </div>
</div>
<div class="inner-information-text">
   <div class="container">
      <h3>OWNER</h3>
      <ul class="breadcrumb">

         <li class="active">REGISTRATION</li>
      </ul>
   </div>
</div>
</section>
<section id="contant" class="contant main-heading team">
   <div class="row">
      <div class="container">
         <div class="contact">
            <div class="col-md-12">

            </div>
            <div class="col-md-6">


               <div class="contact-us">

                  <form class="forms-sample" method="POST" action="ownerregaction.php" enctype="multipart/form-data">

                     <div class="kode-section-title" style="text-align:left;">

                        <b>Owner Name:</b>
                        <input type="text" name="ownname" placeholder="Enter Owner Name"><br>
                        <b>House Name:</b>


                        <input type="text" name="hname" placeholder="Enter House Name:"><br>
                        <label for="state">District:</label>

                        <select class="form-control form-control-sm" name="ddldistrict" id="district">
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

                        </select><br>

                        <label for="state">Location:</label>

                        <select class="form-control form-control-sm" name="ddllocation" id="location">

                           <option>--Select Location--</option>
                        </select>

                        <br>
                        <b>Pin Code:</b>


                        <input type="text" name="pin" placeholder="Enter Pin Code:"><br>
                        <b>Contact:</b>


                        <input type="text" name="cono" placeholder="Enter Contact:"><br>


                        <div class="hidden-me" id="contact_form_responce"></div>
                        <br>
                        
                        
                        
                        <button type="submit" name="btnRegister"
                           class="btn text-white btn-block btn-primary">Register</button>

                     </div>
               </div>
            </div>
            <div class="col-md-6">

               <div class="contact-us">
               
                     <div class="kode-section-title" style="text-align:left;">

                        <b>Email:</b>
                         <input type="text" name="email" placeholder="Enter Email:"><br>
                        
                         <b>License Proof:</b>
                        <input type="file" name="ophoto" placeholder="Enter Proof"> <br>

                        <b>Username:</b>
                        <input type="text" name="txtusername" placeholder="Enter Username:"><br>


                       <b>Password:</b>
                        <input type="text" name="txtpassword" placeholder="Enter password:"><br>

                        <b>Registration Date:</b>
                        <input type="text" name="txtdate" placeholder="Enter Registration Date:"
                           value="<?php echo date('y-m-d'); ?>">
                       <br>
                       <br>
                       <br>
                       <br>
                       <br>
                       <br>
                       <br>
                       
                       

                        <button type="reset" name="btnCancel" class="btn text-white btn-block btn-primary">Cancel
                        </button>


                        <div class="hidden-me" id="contact_form_responce">


                        </div>
                  </form>
               </div>
            </div>

</section>
<?php
include_once ("footer.php");
?>