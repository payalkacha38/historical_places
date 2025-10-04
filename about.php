<?php
session_start();
include("conn.php"); // DB connection

// Fetch categories for navbar
$categories = [];
$cat_sql = "SELECT category_id, category_name FROM hplaces.category ORDER BY category_name ASC";
$cat_result = mysqli_query($con, $cat_sql);
if ($cat_result && mysqli_num_rows($cat_result) > 0) {
    while ($cat_row = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $cat_row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About Us - Historical Places Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body, html { margin:0; padding:0; background: #757272ff; font-family: 'Poppins', sans-serif; }
.navbar { background: linear-gradient(to right, #1d7fa9ff, #6f0742ff); }
.navbar-brand, .nav-link { color:white !important; }
header { 
    height: 300px; 
    background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
    position: relative;
}
header::before { content:""; position:absolute; inset:0; background: rgba(0,0,0,0.5);}
header h1 { position:absolute; bottom:20px; left:20px; color:#fff; z-index:2; }

main { padding:60px 0; }

.card-glass {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 15px;
    backdrop-filter: blur(10px);
    border: none;
    color:#fff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-glass:hover { transform: translateY(-5px); box-shadow:0 10px 30px rgba(0,0,0,0.4); }

footer { color: #f1f1f1; padding:40px 0; }
footer a { color:#ddd; text-decoration:none; transition:all 0.3s ease; }
footer a:hover { color:#FFD700; text-decoration:underline; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow">
<div class="container-fluid">
<a class="navbar-brand" href="index.php"><i class="fas fa-landmark"></i> Historical Places</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarNav">
<ul class="navbar-nav me-auto">
<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
<?php if(!empty($categories)): ?>
<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
<ul class="dropdown-menu">
<?php foreach($categories as $cat): ?>
<li><a class="dropdown-item" href="index.php?category=<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></a></li>
<?php endforeach; ?>
</ul>
</li>
<?php endif; ?>
</ul>
<ul class="navbar-nav ms-auto">
<?php if(isset($_SESSION['username'])): ?>
<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="fas fa-user-circle me-1"></i> <?= $_SESSION['username'] ?></a>
<ul class="dropdown-menu dropdown-menu-end">
<li><a class="dropdown-item" href="profile.php">My Profile</a></li>
<li><a class="dropdown-item" href="chpassbothtable.php">Change Password</a></li>
<li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
</ul>
</li>
<?php else: ?>
<li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
<li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<?php endif; ?>
</ul>
</div>
</div>
</nav>

<header>
<h1>About Us</h1>
</header>

<main class="container">
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card card-glass p-4 mb-4">
<h2>Welcome to Historical Places Management System</h2>
<p>Our mission is to preserve and showcase the rich history of landmarks and cultural heritage. Explore historical places from around the world with beautiful images, detailed descriptions, and user-friendly guides.</p>
<p>We aim to provide travelers, students, and history enthusiasts with a dynamic platform to learn, explore, and share their experiences with historical locations.</p>
</div>
<div class="card card-glass p-4">
<h3>Our Vision</h3>
<p>To become the most comprehensive and interactive platform for historical places worldwide, combining beauty, education, and technology.</p>
</div>
</div>
</div>
</main>

<!-- Footer -->
<footer class="text-center" style="background: rgba(0,0,0,0.2); backdrop-filter: blur(10px);">
<p>&copy; <?= date('Y') ?> Historical Places Management System. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
