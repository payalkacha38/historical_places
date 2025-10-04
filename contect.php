<?php
session_start();
include("conn.php"); // DB connection
$categories = [];
$cat_sql = "SELECT category_id, category_name FROM hplaces.category ORDER BY category_name ASC";
$cat_result = mysqli_query($con, $cat_sql);
if ($cat_result && mysqli_num_rows($cat_result) > 0) {
    while ($cat_row = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $cat_row;
    }
}

// Handle contact form submission dynamically
$success_msg = "";
if(isset($_POST['submit'])){
    $name = mysqli_real_escape_string($con,$_POST['name']);
    $email = mysqli_real_escape_string($con,$_POST['email']);
    $message = mysqli_real_escape_string($con,$_POST['message']);
    $insert_sql = "INSERT INTO contact_us (name,email,message,created_at) VALUES ('$name','$email','$message',NOW())";
    if(mysqli_query($con,$insert_sql)){
        $success_msg = "Thank you! Your message has been sent.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us - Historical Places Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body, html { margin:0; padding:0; background:#757272ff; font-family:'Poppins',sans-serif; }
.navbar { background: linear-gradient(to right, #1d7fa9ff, #6f0742ff); }
.navbar-brand, .nav-link { color:white !important; }
header { height:300px; background:url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat; position:relative;}
header::before { content:""; position:absolute; inset:0; background: rgba(0,0,0,0.5);}
header h1 { position:absolute; bottom:20px; left:20px; color:#fff; z-index:2; }

main { padding:60px 0; }
.card-glass { background: rgba(255,255,255,0.15); border-radius:15px; backdrop-filter:blur(10px); border:none; color:#fff; transition:transform 0.3s ease, box-shadow 0.3s ease; }
.card-glass:hover { transform: translateY(-5px); box-shadow:0 10px 30px rgba(0,0,0,0.4); }

form input, form textarea { background: rgba(255,255,255,0.1); border:none; color:#fff; }
form input:focus, form textarea:focus { background: rgba(255,255,255,0.15); outline:none; }
button.btn-primary { background: linear-gradient(to right, #1d7fa9ff, #6f0742ff); border:none; }
button.btn-primary:hover { background:linear-gradient(to right, #6f0742ff,#1d7fa9ff); transform:scale(1.03);}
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
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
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
<h1>Contact Us</h1>
</header>

<main class="container">
<div class="row justify-content-center">
<div class="col-lg-6">
<?php if($success_msg): ?>
<div class="alert alert-success card-glass text-center"><?= $success_msg ?></div>
<?php endif; ?>
<div class="card card-glass p-4">
<h2>Send Us a Message</h2>
<form method="POST" action="">
<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Message</label>
<textarea name="message" rows="5" class="form-control" required></textarea>
</div>
<button type="submit" name="submit" class="btn btn-primary w-100">Send Message</button>
</form>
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
