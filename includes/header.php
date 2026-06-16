<?php
session_start();
include("config.php");
?>
<style type="text/css">
  .header_info {
  float: right;
  text-align: right;
  margin-top: 3%;
}
.default-h<?php
session_start();
include("config.php");
?>eader{
  padding: 0;
}


.user_login .dropdown-menu {
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.user_login:hover .dropdown-menu {
    display: block;
    opacity: 1;
}

.show-on-hover {
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.user_login:hover .show-on-hover {
    display: block;
    opacity: 1;
    transition-delay: 3s;
}

#navigation_bar{

  background-color: white;
}
.navlinks:hover{
    border-bottom: 2px solid black;
    max-height: 50px;
}

</style>
<header>
  <div class="default-header">
    <div class="container">
      <div class="row">
        <div class="col-sm-3 col-md-2">
          <div class="logo"> <a href="index.php"><img src="assets/images/logg.png" alt="logo"/></a> </div>
        </div>
        <div class="col-sm-9 col-md-10">
            <?php
                $sql = "SELECT EmailId, ContactNo FROM tblcontactusinfo";
                $query = $dbh -> prepare($sql);
                $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                if($query->rowCount() > 0){
                    foreach($results as $result){  
                     $email = $result->EmailId;
                    $phone = $result->ContactNo;  
                    }
                }
                ?>

          <div class="header_info">
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-envelope" aria-hidden="true"></i> </div>
              <p class="uppercase_text">For Support Mail us : </p>
              <a href="mailto:info@example.com"> <?php echo $email; ?></a> </div>
            <div class="header_widgets">
              <div class="circle_icon"> <i class="fa fa-phone" aria-hidden="true"></i> </div>
              <p class="uppercase_text">Service Helpline Call Us: </p>
              <a href="tel:61-1234-5678-09"><?php echo $phone;?></a> </div>
            <div class="social-follow">
              <ul>
                <li><a href="https://www.facebook.com/profile.php?id=61556650013335"><i class="fa fa-facebook-square" aria-hidden="true"></i></a></li>
                <li><a href="https://x.com/luxedrivehub"><i class="fa fa-twitter-square" aria-hidden="true"></i></a></li>
                <li><a href="https://www.linkedin.com/in/luxedrive-hub-5552682b6"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
              </ul>
            </div>
   <?php   if(strlen($_SESSION['login'])==0)
	{
?>
 <div class="login_btn"> <a href="#loginform" class="btn btn-xs uppercase" data-toggle="modal" data-dismiss="modal">Login / Register</a> </div>
<?php }
else{

echo " Hi ,Welcome To LuxeDrive Hub Service";
 } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav id="navigation_bar" class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse" class="navbar-toggle collapsed" type="button"> <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
      </div>
      <div class="header_wrap" >
        <?php 
        if(isset($_SESSION['login'])){
    // User is logged in, display the user login div
        ?>
        <script type="text/javascript">
          // Add this JavaScript to your script file

$(document).ready(function () {
    $('.user_login').hover(
        function () {
            // Mouse over
        },
        function () {
            // Mouse out
            $('.dropdown-menu').hide();
            $('.show-on-hover').hide();
        }
    );
});

        </script>
        <div class="user_login" style="border: 3px solid black; ">
    <ul>
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color:black;">
                <i class="fa fa-user-circle" aria-hidden="true"></i>
                <span class="user-name">
                    <?php
                    $email = $_SESSION['login'];
                    $sql = "SELECT FullName FROM tblusers WHERE EmailId=:email ";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':email', $email, PDO::PARAM_STR);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    if ($query->rowCount() > 0) {
                        foreach ($results as $result) {
                            echo htmlentities($result->FullName);
                        }
                    }
                    ?>
                </span>
                <i class="fa fa-angle-down" aria-hidden="true"></i>
            </a>
            <ul class="dropdown-menu">
                <?php if ($_SESSION['login']) { ?>
                    <li><a href="profile.php">Profile Settings</a></li>
                    <li><a href="update-password.php">Update Password</a></li>
                    <li><a href="my-booking.php">My Booking</a></li>
                    <li><a href="post-testimonial.php">Post a Testimonial</a></li>
                    <li><a href="my-testimonials.php">My Testimonial</a></li>
                    <li><a href="logout.php">Sign Out</a></li>
                <?php } else { ?>
                    <!-- Add the class "show-on-hover" to these li tags -->
                    <li class="show-on-hover"><a href="#loginform" data-toggle="modal" data-dismiss="modal">Profile Settings</a></li>
                    <li class="show-on-hover"><a href="#loginform" data-toggle="modal" data-dismiss="modal">Update Password</a></li>
                    <li class="show-on-hover"><a href="#loginform" data-toggle="modal" data-dismiss="modal">My Booking</a></li>
                    <li class="show-on-hover"><a href="#loginform" data-toggle="modal" data-dismiss="modal">Post a Testimonial</a></li>
                    <li class="show-on-hover"><a href="#loginform" data-toggle="modal" data-dismiss="modal">My Testimonial</a></li>
                    <li class="show-on-hover"><a href="#loginform" data-toggle="modal" data-dismiss="modal">Sign Out</a></li>
                <?php } ?>
            </ul>
        </li>
    </ul>
</div>

        <?php
} else {
  }
?>
        <div class="header_search" >
          <div id="search_toggle"><i class="fa fa-search" aria-hidden="true"></i></div>
          <form action="search.php" method="post" id="header-search-form">
    <input type="text" name="searchdata" placeholder="Search..." class="form-control" style="border: 3px solid black; ">
    <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
</form>

        </div>
      </div>
      <div class="collapse navbar-collapse" id="navigation">
        <ul class="nav navbar-nav">
          <li><a href="index.php" style="color:black;" class="navlinks">Home</a>    </li>

          <li><a href="page.php?type=aboutus" style="color:black;" class="navlinks">About Us</a></li>
          <!--<li><a href="admin/">Admin login</a>-->
          <li><a href="page.php?type=faqs" style="color:black;" class="navlinks">FAQs</a></li>
          <li><a href="contact-us.php" style="color:black;" class="navlinks">Contact Us</a></li>
          <li><a href="../carshowroom/index.php" style="color:black;" class="navlinks">Showroom</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Navigation end -->

</header>
