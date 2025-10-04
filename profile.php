<?php
session_start();
include("conn.php");

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    echo "<script>alert('Please login to view your profile'); window.location.href='login.php';</script>";
    exit();
}

$userid = $_SESSION['userid'];

// Fetch user details
$sql = "SELECT username, email, mobileno, password, usertype FROM hplaces.user WHERE userid = '$userid' LIMIT 1";
$result = mysqli_query($con, $sql);

if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}

if (mysqli_num_rows($result) === 0) {
    session_destroy();
    echo "<script>alert('User not found. Please login again.'); window.location.href='login.php';</script>";
    exit();
}

$user = mysqli_fetch_assoc($result);

// Mask password for display
$maskedPassword = str_repeat('*', strlen($user['password']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('images/img21.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            color: white;
        }
        /* body::before {
            content: "";
            position: absolute;
            top:0; left:0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
        } */
        .profile-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        }
        .profile-header {
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.2);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .info-item {
            padding: 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.15);
            margin-bottom: 10px;
        }
        .btn-custom {
            border-radius: 30px;
            padding: 8px 20px;
            transition: all 0.3s ease-in-out;
        }
        .btn-custom:hover {
            transform: scale(1.05);
        }
        .extra-img {
            border-radius: 15px;
            margin-top: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
         .btn-gradient {
   background: linear-gradient(to right,  #6f0742ff, #1d7fa9ff);  /* Gradient colors */
    color: #fff; /* Text color */
    padding: 12px 30px;
    border: none;
    border-radius: 30px; /* Rounded edges */
    font-weight: 100;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.4s ease;
     box-shadow: 0 8px 20px rgba(236, 11, 11, 0.25);

    }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="profile-card mx-auto" style="max-width: 500px;">
        <div class="profile-header">
            <h2><?= htmlspecialchars($user['username']) ?></h2>
            <p class="text-light"><?= ucfirst(htmlspecialchars($user['usertype'])) ?></p>
        </div>

        <div class="info-item"><i class="fas fa-envelope me-2"></i> <strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>
        <div class="info-item"><i class="fas fa-phone me-2"></i> <strong>Mobile:</strong> <?= htmlspecialchars($user['mobileno']) ?></div>
        <div class="info-item"><i class="fas fa-lock me-2"></i> <strong>Password:</strong> <?= $maskedPassword ?></div>

        <div class="mt-4 d-flex justify-content-center gap-2">
<a href="edit_profile.php" class="btn-gradient"><i class="fas fa-"></i> Edit Profile</a>

       
    </div>
</div>

</body>
</html>
