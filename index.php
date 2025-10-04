<?php
session_start();
include("conn.php");  // DB connection

// Fetch categories
$categories = [];
$cat_sql = "SELECT category_id, category_name FROM hplaces.category ORDER BY category_name ASC";
$cat_result = mysqli_query($con, $cat_sql);
if ($cat_result && mysqli_num_rows($cat_result) > 0) {
    while ($cat_row = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $cat_row;
    }
}

// Category filter
$category_filter = "";
//$category_title = "Popular Places";

if (isset($_GET['category']) && is_numeric($_GET['category'])) {
    $category_id = intval($_GET['category']);

    // Get category name
    $cat_name_result = mysqli_query($con, "SELECT category_name FROM hplaces.category WHERE category_id = {$category_id}");
    if ($cat_name_result && mysqli_num_rows($cat_name_result) > 0) {
        $cat_name_row = mysqli_fetch_assoc($cat_name_result);
        $category_title = "Showing Places in " . htmlspecialchars($cat_name_row['category_name']);
    }

    $category_filter = " WHERE category_id = {$category_id} ";
}

// Fetch places
$places = [];
$sql = "SELECT placeid, pname, description, imgurl 
        FROM hplaces.places 
        {$category_filter}
        ORDER BY placeid ASC";

$result = mysqli_query($con, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        if (empty($row['imgurl'])) {
            $imgPath = "assets/no-image.jpg";
        } elseif (preg_match('/^https?:\/\//', $row['imgurl'])) {
            $imgPath = htmlspecialchars(trim($row['imgurl']));
        } else {
            $imgPath = "admin/uploads/places/" . htmlspecialchars(basename(trim($row['imgurl'])));
        }

        $places[] = [
            'placeid' => $row['placeid'],
            'pname' => $row['pname'],
            'description' => $row['description'],
            'img' => $imgPath
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Personal Guide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        html, body {
        margin: 0; 
        padding: 0; 
        background-color: #757272ff; 
         }
        .navbar { background: linear-gradient(to right, #1d7fa9ff, #6f0742ff); 
        }
        .navbar-brand, .nav-link { 
            color: white !important; 
        }
        
        main {
            position: absolute;
            
            background:url('images/img54.jpg') no-repeat center center/cover;
            padding: 60px 0;
        }
        main::before {
            content: ""; position: absolute; inset: 0;
            
            position: absolute;
            top:0; left:0;
            width: 100%; height: 100%;
            background: rgba(47, 47, 48, 0.6);
            }

         
        .place-card { 
        position: relative; 
        z-index: 1; 
        opacity: 0; 
        transform: translateY(20px); 
        transition: opacity 0.8s ease, transform 0.8s ease; 
        }
        .place-card.visible { 
        opacity: 1; 
        transform: translateY(0); 
        }
        .card { 
        background: rgba(255, 255, 255, 0.15) !important; 
        border-radius: 15px; 
        color: white; 
        border: none; 
        backdrop-filter: blur(10px); 
        height: 100%; 
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        width: 100%; 
        }
        .card:hover { 
        transform: translateY(-8px) scale(1.02); 
        box-shadow: 0 10px 30px rgba(0,0,0,0.4); 
        }
        .card-title, .card-text { 
        color: #080808ff !important; 
        }
        .btn-primary { 
        background: linear-gradient(to right, #1d7fa9ff, #6f0742ff);
        border: none; 
        }
        
        .btn-primary:hover { 
         background:linear-gradient(to right,#6f0742ff, #1d7fa9ff); 
            transform: scale(1.03);
        }
        footer {
        color: #f1f1f1; /* Light text */
        font-family: 'Poppins', sans-serif;
        padding-top: 40px;
        }

        footer a:hover {
        color: #FFD700; /* Gold */
        text-decoration: underline;
        }
        footer h5 {
        font-weight: 700;
        font-size: 1.2rem;
        color: #FFD700;
        text-transform: uppercase;
        }
        footer a {
        color: #ddd;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        }
        footer p,footer li a {
        font-size: 0.95rem;
        font-weight: 500;
        color: #ddd; /* Light gray text */
        transition: color 0.3s ease;
        }

        footer li a:hover, footer p:hover {
        color: #FFD700; /* Gold on hover */
        }

        footer i {
        color: #FFD700; /* Golden icons */
        margin-right: 8px;
        }

        footer hr {
        border-color: rgba(255, 255, 255, 0.2);
        }

        footer .text-center p {
        font-size: 0.9rem;
        font-weight: 600;
        color: #bbb;
        }



    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php"><i class="fas fa-landmark"></i> My Personal Guide</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Left Menu -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contect.php">Contact</a></li>


                <!-- Category Dropdown -->
                <?php if (!empty($categories)): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoryDropdown" data-bs-toggle="dropdown">Categories</a>
                        <ul class="dropdown-menu">
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a class="dropdown-item <?= (isset($_GET['category']) && $_GET['category'] == $cat['category_id']) ? 'active' : '' ?>" 
                                       href="index.php?category=<?= urlencode($cat['category_id']) ?>">
                                       <?= htmlspecialchars($cat['category_name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Search -->
            <form class="d-flex mx-auto" id="searchForm">
                <input class="form-control me-2" type="search" id="searchInput" placeholder="Search places..." aria-label="Search">
            </form>

            <!-- Right Menu -->
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($_SESSION['username']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="changepass.php">Change Password</a></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- Main -->
<main class="container-fluid position-relative">
    <div class="container position-relative">
        <h1>Welcome to Historical Places</h1>
        <p>Discover the beauty and history of the world's most iconic locations</p>
    </div>

    <section id="places">
        <div class="row g-4 justify-content-center" id="placesList">
            <?php if (!empty($places)): ?>
                <?php foreach ($places as $place): ?>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4 place-card">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo $place['img']; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($place['pname']); ?>" 
                                 style="height:100%; object-fit:cover ;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($place['pname']); ?></h5>
                                <!-- <p class="card-text"><?php //echo htmlspecialchars($place['description']); ?></p> -->
                                <div class="mt-auto">
                                      <!-- View More Button -->
                                <a href="places/place1.php?placeid=<?php echo urlencode($place['placeid']); ?>" 
                                   class="btn btn-primary -auto w-50 align-center">
                                    View More
                                </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center text-muted">No places found.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <footer class="pt-5 text-light" style="background: rgba(255,255,255,0.05); 
    backdrop-filter: blur(15px);
     border-radius: 15px; padding: 40px; 
     margin-top: 50px;">
    <div class="container">
        <div class="row">

            <!-- About -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="mb-3">About My Personal Guide</h5>
                <p>My Personal Guide helps you explore the world's most beautiful and historic places...</p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="d-block py-1">Home</a></li>
                    <li><a href="register.php" class="d-block py-1">Register</a></li>
                    <li><a href="login.php" class="d-block py-1">Login</a></li>
                    <li><a href="places.php" class="d-block py-1">Places</a></li>
                    <li><a href="about.php" class="d-block py-1">About</a></li>
                    <li><a href="contact.php" class="d-block py-1">Contact</a></li>
                </ul>
            </div>

            <!-- Useful Links -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3">Useful Links</h5>
                <ul class="list-unstyled">
                    <?php if (!isset($_SESSION['username'])): ?>
                        <li><a href="login.php" class="d-block py-1">Login</a></li>
                        <li><a href="register.php" class="d-block py-1">Register</a></li>
                    <?php else: ?>
                        <li><a href="profile.php" class="d-block py-1">My Profile</a></li>
                        <li><a href="changepass.php" class="d-block py-1">Change Password</a></li>
                        <li><a href="logout.php" class="d-block py-1">Logout</a></li>
                    <?php endif; ?>
                    <li><a href="privacy.php" class="d-block py-1">Privacy Policy</a></li>
                    <li><a href="terms.php" class="d-block py-1">Terms of Service</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="mb-3">Contact Us</h5>
                <p><a href="https://maps.google.com/?q=Ahmedabad,Gujarat,India" target="_blank"><i class="fas fa-map-marker-alt me-2"></i> Ahmedabad, Gujarat, India</a></p>
                <p><a href="mailto:support@mypersonalguide.com"><i class="fas fa-envelope me-2"></i> support@mypersonalguide.com</a></p>
                <p><a href="tel:+919876543210"><i class="fas fa-phone me-2"></i> +91 98765 43210</a></p>
            </div>

        </div>

        <hr class="border-light">

        

        <div class="text-center pt-3">
            <p class="mb-0">&copy; <?= date('Y') ?> My Personal Guide. All Rights Reserved.</p>
        </div>
    </div>
</footer>

</main>





<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("searchInput").addEventListener("input", function() {
    let filter = this.value.toLowerCase();
    let places = document.getElementsByClassName("place-card");
    for (let i = 0; i < places.length; i++) {
        let title = places[i].querySelector(".card-title").innerText.toLowerCase();
        let desc = places[i].querySelector(".card-text").innerText.toLowerCase();
        places[i].style.display = (title.includes(filter) || desc.includes(filter)) ? "" : "none";
    }
});
function revealCards() {
    let cards = document.querySelectorAll(".place-card");
    let windowHeight = window.innerHeight;
    cards.forEach(card => {
        let cardTop = card.getBoundingClientRect().top;
        if (cardTop < windowHeight - 50) {
            card.classList.add("visible");
        }
    });
}
window.addEventListener("scroll", revealCards);
window.addEventListener("load", revealCards);
</script>
</body>
</html>
