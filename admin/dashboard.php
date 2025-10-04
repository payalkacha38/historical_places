<?php
session_start();
include('conn.php'); // Make sure conn.php selects your database

// Check if admin is logged in
if (!isset($_SESSION['adminid'])) {
    header("Location: adminlogin.php");
    exit;
}


// ==========================
// Fetch Total Counts
// ==========================
$total_users = 0;
$total_places = 0;
$total_admins = 0;
$total_ticket = 0;
$total_vehicle = 0;
$total_reviews = 0;

// ==========================
// Stats Cards Data
// ==========================
$total_users = $total_places = $total_admins  = $total_ticket=  $total_vehicle= 0;

if ($res = mysqli_query($con, "SELECT COUNT(*) AS total FROM user")) {
    $row = mysqli_fetch_assoc($res);
    $total_users = (int)$row['total'];
}

if ($res = mysqli_query($con, "SELECT COUNT(*) AS total FROM places")) {
    $row = mysqli_fetch_assoc($res);
    $total_places = (int)$row['total'];
}

if ($res = mysqli_query($con, "SELECT COUNT(*) AS total FROM admin WHERE type='admin'")) {
    $row = mysqli_fetch_assoc($res);
    $total_admins = (int)$row['total'];
}

if ($res = mysqli_query($con, "SELECT COUNT(*) AS total FROM ticketbook ")) {
    $row = mysqli_fetch_assoc($res);
    $total_ticket = (int)$row['total'];
}

if ($res = mysqli_query($con, "SELECT COUNT(*) AS total FROM vehiclebook ")) {
    $row = mysqli_fetch_assoc($res);
    $total_vehicle = (int)$row['total'];
}

if ($res = mysqli_query($con, "SELECT COUNT(*) AS total FROM reviews ")) {
    $row = mysqli_fetch_assoc($res);
    $total_reviews = (int)$row['total'];
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.8/countUp.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background-image: url('../images/img25.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 100vh;
}
/* .h3{
    color:white;
} */
.sidebar {
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(8px);
    color:white;
    height: 100vh;
    padding-top: 20px;
}
.sidebar a {
    color: white;
    display: block;
    padding: 12px 20px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}
.sidebar a:hover {
    background-color: rgba(244, 10, 10, 0.15);
    border-radius: 8px;
}
.card-stats {
    border-radius: 15px;
    padding: 20px;
    backdrop-filter: blur(8px);
    background: rgba(255, 255, 255, 0.15);
    color: white;
    transition: all 0.4s ease;
}
.card-stats:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 25px rgba(0,0,0,0.3);
}
.chart-container {
    backdrop-filter: blur(2px);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0px 4px 20px rgba(0,0,0,0.2);
    background: rgba(255,255,255,0.15);
    color: #fff;
}
.dropdown-menu { min-width: 150px; }
</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4 class="text-center mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>
            <a href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a>
            <a href="manage_admin.php"><i class="bi bi-person-gear"></i> Manage Admins</a>
            <a href="manage_places.php"><i class="bi bi-geo-alt"></i> Manage Places</a>
            <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
            <a href="manage_ticket.php"><i class="bi bi-people"></i>  tickets booking</a>
            <a href="manage_vehicle.php"><i class="bi bi-people"></i>  vehical bookings</a>
            <a href="manage_reviews.php"><i class="bi bi-people"></i>  Manage Reviews</a>
            
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="animate__animated animate__fadeInLeft text-primary">Welcome, <?php echo $_SESSION['username'] ?? 'Admin'; ?></h3>
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> Profile
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="adminprofile.php">View Profile</a></li>
                        <li><a class="dropdown-item" href="chpassword.php">Change Password</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>

            <!-- Stats Cards -->
<div class="row g-4">
    <div class="col-md-3">
        <div class="card-stats">
            <h5><i class="bi bi-people"></i> Total Users</h5>
            <h2><?php echo $total_users; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stats">
            <h5><i class="bi bi-geo-alt"></i> Total Places</h5>
            <h2><?php echo $total_places; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stats">
            <h5><i class="bi bi-person-gear"></i> Admins</h5>
            <h2><?php echo $total_admins; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stats">
            <h5><i class="bi bi-person-check"></i> Tickets</h5>
            <h2><?php echo $total_ticket; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stats">
            <h5><i class="bi bi-person-check"></i> Vehicals</h5>
            <h2><?php echo $total_vehicle; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stats">
            <h5><i class="bi bi-person-check"></i> Reviews</h5>
            <h2><?php echo $total_reviews; ?></h2>
        </div>
    </div>
</div>

           

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
