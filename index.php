<?php 
session_start();
include('includes/config.php');
error_reporting(0);

?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>LuxeDrive Hub</title>
<!--Bootstrap -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
<link href="assets/css/slick.css" rel="stylesheet">
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">
		<link rel="stylesheet" id="switcher-css" type="text/css" href="assets/switcher/css/switcher.css" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/red.css" title="red" media="all" data-default-color="true" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/orange.css" title="orange" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/blue.css" title="blue" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/pink.css" title="pink" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/green.css" title="green" media="all" />
		<link rel="alternate stylesheet" type="text/css" href="assets/switcher/css/purple.css" title="purple" media="all" />
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/images/favicon-icon/apple-touch-icon-144-precomposed.png">
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="assets/images/favicon-icon/apple-touch-icon-114-precomposed.html">
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="assets/images/favicon-icon/apple-touch-icon-72-precomposed.png">
<link rel="apple-touch-icon-precomposed" href="assets/images/favicon-icon/apple-touch-icon-57-precomposed.png">
<link rel="shortcut icon" href="assets/images/favicon-icon/favicon.png">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet"> 
<style>
    .image-container {
      position: relative;
      overflow: hidden;
    }

    .image-container img {
      max-width:400px ;
      height: 250px; 
      transition: opacity 0.3s ease-in-out;
    }

    .image-container:hover img {
      opacity: 0.75; /* Adjust this value for the desired level of dimming */
    }
    .testimonial-img > img {
    max-width: 101%;
    max-height: 126%;
}

.testimonial-img {
    border: 5px solid #ffffff;
    border-radius: 55%;
    float: left;
    height: 173px;
    left: 41px;
    overflow: hidden;
    position: absolute;
    top: -2px;
    width: 175px;
    z-index: 1;
}
.viewCars{
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 5%;
  margin-top: 0px;
}
.col-md-push-7{
  left: 70%;
}
</style>
</head>
<body class="gray-bg">

<!-- Start Switcher -->
<?php include('includes/colorswitcher.php');?>
<!-- /Switcher -->  
        
<!--Header-->
<?php include('includes/header.php');?>
<!-- /Header --> 

<!-- Banners -->
<section id="banner" class="banner-section">
  <div class="container">
    <div class="div_zindex">
      <div class="row">
        <div class="col-md-5 col-md-push-7">
          <div class="banner_content" >
            <h1 style="color: red;">Find the right car for you.</h1>
            <p >We have more than a thousand cars for you to choose. </p>
            <a href="http://127.0.0.1/carrent/page.php?type=aboutus" class="btn">Read More <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></a> </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /Banners --> 


<!-- Resent Cat-->
<section class="section-padding gray-bg">
  <div class="container">
    <div class="section-header text-center">
      <h2>Explore the Road Ahead: <span>Your Ultimate Car Rental Destination</span></h2>
      <p>Welcome to our premier car rental service, where every journey begins with convenience, comfort, and reliability. At LuxeDrive Hub, we are dedicated to providing you with a seamless and enjoyable travel experience. Choose from our diverse fleet of vehicles, ranging from sleek sedans to spacious SUVs, and embark on your adventures with confidence. Our user-friendly online platform ensures easy booking, transparent pricing, and personalized options to suit your needs. Whether you're planning a weekend getaway, a business trip, or a family vacation, trust LuxeDrive Hub to be your trusted companion on the road. Join us as we redefine the way you travel – hassle-free, efficient, and with the freedom to go wherever your desires take you.</p>
    </div>
    <div class="row"> 
      
      <!-- Nav tabs -->
      <div class="recent-tab">
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active"><a href="#resentnewcar" role="tab" data-toggle="tab">New Car</a></li>
        </ul>
      </div>
      <div class="tab-content">
    <div role="tabpanel" class="tab-pane active" id="resentnewcar">
        <?php
        $sql = "SELECT tblvehicles.VehiclesTitle, tblbrands.BrandName, tblvehicles.PricePerDay, tblvehicles.FuelType, tblvehicles.ModelYear, tblvehicles.id, tblvehicles.SeatingCapacity, tblvehicles.Quantity, tblvehicles.VehiclesOverview, tblvehicles.Vimage1 FROM tblvehicles JOIN tblbrands ON tblbrands.id=tblvehicles.VehiclesBrand";
        $query = $dbh->prepare($sql);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        $cnt = 0;

        foreach ($results as $result) {
            // Add a condition to check if Quantity is less than or equal to 10
            if ($result->Quantity <= 10) {
                ?>
                <div class="col-list-3">
                    <div class="recent-car-list">
                        <div class="car-info-box"> 
                            <a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>">
                                <div class="image-container">
                                    <img src="admin/img/vehicleimages/<?php echo htmlentities($result->Vimage1);?>" class="img-responsive" alt="image">
                                    <div class="overlay"></div>
                                </div>
                            </a>
                            <ul>
                                <li><i class="fa fa-car" aria-hidden="true"></i><?php echo htmlentities($result->FuelType);?></li>
                                <li><i class="fa fa-calendar" aria-hidden="true"></i><?php echo htmlentities($result->ModelYear);?> Model</li>
                                <li><i class="fa fa-user" aria-hidden="true"></i><?php echo htmlentities($result->SeatingCapacity);?> seats</li>
                                <li><i class="fa fa-cube" aria-hidden="true"></i><?php echo htmlentities($result->Quantity);?> Available</li>
                            </ul>
                        </div>
                        <div class="car-title-m">
                            <h6><a href="vehical-details.php?vhid=<?php echo htmlentities($result->id);?>"><?php echo htmlentities($result->BrandName);?> , <?php echo htmlentities($result->VehiclesTitle);?></a></h6>
                            <span class="price">$<?php echo htmlentities($result->PricePerDay);?> /Day</span> 
                        </div>
                        <div class="inventory_info_m">
                            <p><?php echo substr($result->VehiclesOverview, 0, 70);?></p>
                        </div>
                    </div>
                </div>
                <?php

                // Increment the counter
                $cnt++;

                // Break the loop if 10 cars have been shown
                if ($cnt >= 6) {
                    break;
                }
            }
        }

        // Check if no cars were displayed
        if ($cnt == 0) {
            echo "<p>No cars available with quantity less than or equal to 10.</p>";
        }
        ?>
    </div>
</div>


</section>
 <div class="viewCars gray-bg">
    <a href="viewCars.php" class="btn">See More <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></a>
 </div> 

<!-- /Resent Cat --> 

<!-- Fun Facts-->
<section class="fun-facts-section">
  <div class="container div_zindex">
    <div class="row">
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-calendar" aria-hidden="true"></i>40+</h2>
            <p>Years In Business</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-car" aria-hidden="true"></i>1200+</h2>
            <p>New Cars For Sale</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-car" aria-hidden="true"></i>1000+</h2>
            <p>Used Cars For Sale</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-user-circle-o" aria-hidden="true"></i>600+</h2>
            <p>Satisfied Customers</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Fun Facts--> 


<!--Testimonial -->
<section class="section-padding testimonial-section parallax-bg">
  <div class="container div_zindex">
    <div class="section-header white-text text-center">
      <h2>Our Satisfied <span>Customers</span></h2>
    </div>
    <div class="row">
      <div id="testimonial-slider" class="owl-carousel">
        <?php 
        $tid = 1;
        $sql = "SELECT tbltestimonial.Testimonial, tblusers.FullName FROM tbltestimonial JOIN tblusers ON tbltestimonial.UserEmail = tblusers.EmailId WHERE tbltestimonial.status = :tid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':tid', $tid, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        $cnt = 1;
        if ($query->rowCount() > 0) {
          foreach ($results as $result) { ?>
            <div class="testimonial-item">
              <div class="testimonial-img">
                <img src="assets/images/cat-profile.png" alt="User Image" />
              </div>
              <div class="testimonial-content">
                <div class="testimonial-heading">
                  <h5><?php echo htmlentities($result->FullName); ?></h5>
                </div>
                <p><?php echo htmlentities($result->Testimonial); ?></p>
              </div>
            </div>
          <?php }
        } ?>
      </div>
    </div>
  </div>
  <!-- Dark Overlay-->
  <!--<div class="dark-overlay"></div>-->
</section>


<!--Footer -->
<?php include('includes/footer.php');?>
<!-- /Footer--> 

<!--Back to top-->
<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<!--/Back to top--> 

<!--Login-Form -->
<?php include('includes/login.php');?>
<!--/Login-Form --> 

<!--Register-Form -->
<?php include('includes/registration.php');?>

<!--/Register-Form --> 

<!--Forgot-password-Form -->
<?php include('includes/forgotpassword.php');?>
<!--/Forgot-password-Form --> 

<!-- Scripts --> 
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<!--Switcher-->
<script src="assets/switcher/js/switcher.js"></script>
<!--bootstrap-slider-JS--> 
<script src="assets/js/bootstrap-slider.min.js"></script> 
<!--Slider-JS--> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

</body>

<!-- Mirrored from themes.webmasterdriver.net/carforyou/demo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 16 Jun 2017 07:22:11 GMT -->
</html>