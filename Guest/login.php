<?php
include_once("header.php");
?>
 </script>
<div class="inner-page-banner">
   <div class="container">
   </div>
</div>
<div class="inner-information-text">
   <div class="container">
      <h3>LOGIN</h3>
      <ul class="breadcrumb">

         <li class="active">HERE</li>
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

                  <form class="forms-sample" method="POST" action="loginaction.php">

                     <div class="kode-section-title" style="text-align:left;">

                        <b>Username:</b>
                        <input type="text" name="txtusername" placeholder="Enter Username"><br>
                        <button type="submit" name="btnRegister"
                           class="btn text-white btn-block btn-primary">Login</button>
                        

                        </div>
               </div>
            </div>
            <div class="col-md-6">

               <div class="contact-us">
                  <form method="post" class="comments-form" id="contactform">
                     <div class="kode-section-title" style="text-align:left;">

                        <b>Password:</b>


                        <input type="password" name="txtpassword" placeholder="Enter Password:"><br>
                        <button type="submit" name="btnRegister"
                           class="btn text-white btn-block btn-primary">Cancel</button>
                       


                        <div class="hidden-me" id="contact_form_responce">


                        </div>
                  </form>
               </div>
            </div>

</section>



      <?php
include_once("footer.php");
?>
