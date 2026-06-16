<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
$error = '';
$msg = '';
//error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{
if (isset($_GET['aeid'])) {
    $bookingId = $_GET['aeid'];

    // Update tblvehicles Quantity column
    $updateSql = "UPDATE tblvehicles 
                  SET Quantity = Quantity - 1 
                  WHERE id IN (SELECT VehicleId FROM tblbooking WHERE id = :bookingId)";
    $updateQuery = $dbh->prepare($updateSql);
    $updateQuery->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);

    if ($updateQuery->execute()) {
        // Update tblbooking Status column to Confirmed
        $confirmSql = "UPDATE tblbooking SET Status = 1 WHERE id = :bookingId";
        $confirmQuery = $dbh->prepare($confirmSql);
        $confirmQuery->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);

        if ($confirmQuery->execute()) {
            // Redirect to the same page after updating
            header("Location: manage-bookings.php");
            exit;
        } else {
            echo "Error updating booking status";
        }
    } else {
        echo "Error updating vehicle quantity";
    }
}
if (isset($_GET['eid'])) {
    $bookingId = $_GET['eid'];

    // Get the VehicleId associated with the canceled booking
    $getVehicleIdSql = "SELECT VehicleId FROM tblbooking WHERE id = :bookingId";
    $getVehicleIdQuery = $dbh->prepare($getVehicleIdSql);
    $getVehicleIdQuery->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);
    $getVehicleIdQuery->execute();
    $vehicleIdResult = $getVehicleIdQuery->fetch(PDO::FETCH_ASSOC);

    // Check if VehicleId was retrieved
    if ($vehicleIdResult && isset($vehicleIdResult['VehicleId'])) {
        $vehicleId = $vehicleIdResult['VehicleId'];

        // Update tblvehicles Quantity column
        $updateQuantitySql = "UPDATE tblvehicles SET Quantity = Quantity + 1 WHERE id = :vehicleId";
        $updateQuantityQuery = $dbh->prepare($updateQuantitySql);
        $updateQuantityQuery->bindParam(':vehicleId', $vehicleId, PDO::PARAM_INT);
        
        if ($updateQuantityQuery->execute()) {
            // Update tblbooking Status column to Canceled
            $cancelSql = "UPDATE tblbooking SET Status = -1 WHERE id = :bookingId";
            $cancelQuery = $dbh->prepare($cancelSql);
            $cancelQuery->bindParam(':bookingId', $bookingId, PDO::PARAM_INT);

            if ($cancelQuery->execute()) {
                // Redirect to the same page after updating
                header("Location: manage-bookings.php");
                exit;
            } else {
                echo "Error updating booking status to canceled";
            }
        } else {
            echo "Error updating vehicle quantity";
        }
    } else {
        echo "Error retrieving VehicleId for the canceled booking";
    }
}
if(isset($_REQUEST['eid']))
	{
$eid=intval($_GET['eid']);
$status="2";
$sql = "UPDATE tblbooking SET Status=:status WHERE  id=:eid";
$query = $dbh->prepare($sql);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query-> bindParam(':eid',$eid, PDO::PARAM_STR);
$query -> execute();

$msg="Booking Successfully Cancelled";
}


if(isset($_REQUEST['aeid']))
	{
$aeid=intval($_GET['aeid']);
$status=1;

$sql = "UPDATE tblbooking SET Status=:status WHERE  id=:aeid";
$query = $dbh->prepare($sql);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query-> bindParam(':aeid',$aeid, PDO::PARAM_STR);
$query -> execute();

$msg="Booking Successfully Confirmed";
}


 ?>

<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	
	<title>Car Rental Portal |Admin Manage testimonials   </title>

	<!-- Font awesome -->
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<!-- Sandstone Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- Bootstrap Datatables -->
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<!-- Bootstrap social button library -->
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<!-- Bootstrap select -->
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<!-- Bootstrap file input -->
	<link rel="stylesheet" href="css/fileinput.min.css">
	<!-- Awesome Bootstrap checkbox -->
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<!-- Admin Stye -->
	<link rel="stylesheet" href="css/style.css">
  <style>
		.errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #dd3d36;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #5cb85c;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
		</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">

				<div class="row">
					<div class="col-md-12">

						<h2 class="page-title">Manage Bookings</h2>

						<!-- Zero Configuration Table -->
						<div class="panel panel-default">
							<div class="panel-heading">Bookings Info</div>
							<div class="panel-body">
							<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
				else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
								<table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Vehicle</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Message</th>
            <th>Status</th>
            <!-- <th>Posting date</th> -->
            <th>Action</th>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Vehicle</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Message</th>
            <th>Status</th>
            <!-- <th>Posting date</th> -->
            <th>Action</th>
        </tr>
    </tfoot>
    <tbody>
        <?php
       $sql = "SELECT
            tblusers.FullName,
            tblbrands.BrandName,
            tblvehicles.VehiclesTitle,
            tblbooking.FromDate,
            tblbooking.ToDate,
            tblbooking.message,
            tblbooking.Status,
            tblbooking.PostingDate,  -- Add PostingDate to the SELECT statement
            tblbooking.id
        FROM
            tblbooking
        JOIN
            tblvehicles ON tblvehicles.id = tblbooking.VehicleId
        JOIN
            tblusers ON tblusers.EmailId = tblbooking.userEmail
        JOIN
            tblbrands ON tblvehicles.VehiclesBrand = tblbrands.id";
        $query = $dbh->prepare($sql);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        $cnt = 1;
        if ($query->rowCount() > 0) {
            foreach ($results as $result) {
        ?>
                <tr>
                    <td><?php echo htmlentities($cnt); ?></td>
                    <td><?php echo htmlentities($result->FullName); ?></td>
                    <td><a href="edit-vehicle.php?id=<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->BrandName); ?> , <?php echo htmlentities($result->VehiclesTitle); ?></a></td>
                    <td><?php echo htmlentities($result->FromDate); ?></td>
                    <td><?php echo htmlentities($result->ToDate); ?></td>
                    <td><?php echo htmlentities($result->message); ?></td>
                    <td><?php
                        if ($result->Status == 0) {
                            echo htmlentities('Not Confirmed yet');
                        } else if ($result->Status == 1) {
                            echo htmlentities('Confirmed');
                        } else {
                            echo htmlentities('Cancelled');
                        }
                        ?></td>
                    <!-- <td><?php echo htmlentities($result->PostingDate); ?></td> -->
                    <td><a href="manage-bookings.php?aeid=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Do you really want to Confirm this booking')">Confirm</a> /
                        <a href="manage-bookings.php?eid=<?php echo htmlentities($result->id); ?>" onclick="return confirm('Do you really want to Cancel this Booking')">Cancel</a>
                    </td>
                </tr>
        <?php
                $cnt = $cnt + 1;
            }
        }
        ?>
    </tbody>
</table>

						

							</div>
						</div>

					

					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/Chart.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/chartData.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
<?php } ?>
