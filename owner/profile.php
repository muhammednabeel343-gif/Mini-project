<?php
include_once("header.php");
include_once("../dboperation.php");

$obj = new dboperation();
$p = $_SESSION["owner_id"];
$sql = "SELECT * FROM tbl_owner o 
        INNER JOIN tbldistrict d ON o.district_id = d.district_id 
        INNER JOIN tbllocation l ON l.location_id = o.location_id 
        WHERE owner_id = '$p'";
$res = $obj->executequery($sql);
$display = mysqli_fetch_array($res);
?>
<!-- Add JavaScript to scroll to the "OWNER PROFILE" title -->
<script>
    window.onload = function() {
        var targetSection = document.getElementById("owner-profile-title");  // Target the "OWNER PROFILE" title
        if (targetSection) {
            window.scrollTo({
                top: targetSection.offsetTop - 100,  // Adjust the offset value (100px for example)
                behavior: "smooth"  // Smooth scroll
            });
        }
    };
</script>

<section class="banner-area" id="home" style="height:325px;">
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-center">
            <div class="banner-content col-lg-10">
                <h5 class="text-white text-uppercase" style="color:black;">On these turfs, we find our </h5>
                <h1>STRENGTH AND UNITY</h1>
            </div>
        </div>
    </div>
</section>
<br><br>

<!-- Add id="owner-profile-title" to the "OWNER PROFILE" title -->
<div class="inner-information-text">
    <div class="container">
        <h3 id="owner-profile-title" style="text-align:center;">OWNER PROFILE</h3> <!-- Added id="owner-profile-title" -->
    </div>
</div>

<style>
body {
    color: #1a202c;
    text-align: left;
    background-color: #ffffff;
}
.main-body {
    padding: 15px;
}
.card {
    box-shadow: 0 1px 3px 0 rgba(0,0,0,.1), 0 1px 2px 0 rgba(0,0,0,.06);
    background-color: #fff;
    border-radius: .25rem;
}
.card-body {
    padding: 1rem;
}
.table th, .table td {
    vertical-align: middle;
}
.rounded-circle {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
}
</style>

<div class="container" style="width:100%;margin-left:18%;margin-bottom: 5%;margin-top: -2%; ">
    <div class="row">
        <div class="col-md-10" style="box-shadow: 2px 2px 10px #1b93e1; border-radius:15px; top: 50px; margin-bottom: 59px;">
            <div class="main-body">
                <div class="row gutters-sm">
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <img src="img/profil.jpg" alt="Admin" class="rounded-circle">
                                <h4 class="mt-3"><?php echo $display['ownername']; ?></h4>
                                <p class="text-secondary mb-1"><?php echo $display['email']; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card mb-3">
                            <div class="card-body">
                                <table class="table">
                                    <form action="editprofile.php" method="post" enctype="multipart/form-data">
                                        <tbody>
                                            <tr>
                                                <th scope="row">Name:</th>
                                                <td><?php echo $display['ownername']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Email:</th>
                                                <td><?php echo $display['email']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">District Name:</th>
                                                <td><?php echo $display['districtname']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Location Name:</th>
                                                <td><?php echo $display['locationname']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Pincode:</th>
                                                <td><?php echo $display['pincode']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Phone No:</th>
                                                <td><?php echo $display['contactno']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">House Name:</th>
                                                <td><?php echo $display['housename']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Proof:</th>
                                                <td><img src="../upload/<?php echo $display['proof']; ?>" width="50" height="50"></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Register date:</th>
                                                <td><?php echo $display['regdate']; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <a href="editprofile.php?ownerid=<?php echo $p ?>" class="btn text-white btn-block btn-primary">Edit</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once("footer.php");
?>
