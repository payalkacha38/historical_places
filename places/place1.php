<?php
session_start();
include("conn.php");

// Validate placeid
if (!isset($_GET['placeid']) || !is_numeric($_GET['placeid'])) {
    die("<div style='color:red; text-align:center; padding:20px;'>Invalid place selected.</div>");
}
$placeid = intval($_GET['placeid']);

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($con, trim($_POST['comment']));

    if (!empty($name) && $rating >= 1 && $rating <= 5 && !empty($comment)) {
        $insertSql = "INSERT INTO hplaces.reviews (placeid, name, email, rating, comment) 
                      VALUES ($placeid, '$name', '$email', $rating, '$comment')";
        mysqli_query($con, $insertSql);
    }
}

// Fetch place details
$sql = "SELECT p.*, c.category_name 
        FROM hplaces.places p
        LEFT JOIN hplaces.category c ON p.category_id = c.category_id
        WHERE p.placeid = $placeid
        LIMIT 1";
$result = mysqli_query($con, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("<div style='color:red; text-align:center; padding:20px;'>Place not found.</div>");
}
$place = mysqli_fetch_assoc($result);

// Handle image
$imgPath = "assets/no-image.jpg";
if (!empty($place['imgurl'])) {
    $imgurl = trim($place['imgurl']);
    if (preg_match('/^https?:\/\//', $imgurl)) {
        $imgPath = htmlspecialchars($imgurl);
    } else {
        $fileName = basename($imgurl);
        $possiblePaths = [
            __DIR__ . "/../admin/uploads/places/" . $fileName,
            __DIR__ . "/uploads/places/" . $fileName
        ];
        foreach ($possiblePaths as $localFile) {
            if (file_exists($localFile) && !is_dir($localFile)) {
                $imgPath = str_replace(__DIR__, ".", $localFile);
                $imgPath = str_replace("\\", "/", $imgPath);
                break;
            }
        }
    }
}

// Fetch reviews
$reviews = [];
$reviewsSql = "SELECT * FROM hplaces.reviews WHERE placeid = $placeid ORDER BY id ";
$reviewsResult = mysqli_query($con, $reviewsSql);
if ($reviewsResult) {
    while ($row = mysqli_fetch_assoc($reviewsResult)) {
        $reviews[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($place['pname']) ?> - Place Details</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    color: #c0f4f8ff;
    margin: 0;
    min-height: 100vh;
    background: url('../images/img2.jpg') no-repeat center center fixed;
    background-size: cover;
    font-weight:bold;
}
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('../images/img2.jpg') no-repeat center center fixed;
    background-size: cover;
    filter: blur(10px);       /* Adjust blur intensity */
    z-index: -1;             /* Keep it behind all content */
}

.container { padding-top: 60px; padding-bottom: 60px; }

/* PLACE CARD */
.place-card {
    background: rgba(255,255,255,0.05);
    border-radius: 25px;
    backdrop-filter: blur(15px) saturate(180%);
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    overflow: hidden;
    transition: transform 0.5s ease, box-shadow 0.5s ease;
    margin-bottom: 50px;
}

.place-card.fade-in { opacity:1; transform:translateY(0);}
.place-card:hover { transform: translateY(-10px) scale(1.03); box-shadow:0 20px 50px rgba(0,0,0,0.35); }


/* IMAGE */
.place-img-container { width: 100%; overflow: hidden; border-radius: 25px; position: relative; }
.place-img { width:100%; height:auto; object-fit:cover; transition: transform 0.5s ease, filter 0.7s ease; }
.place-img-container:hover .place-img {
    transform: scale(1.05) rotate(0deg); /* Slight zoom-in */
    filter: brightness(1.2) blur(0.5px);   /* Optional blur */
    transition: transform 0.5s ease, filter 0.5s ease;
}

.place-img-overlay {
    position: absolute; top:0; left:0; width:100%; height:100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0.05), rgba(0,0,0,0.25));
    border-radius: 25px;
    pointer-events: none;
}

/* PLACE CONTENT */
.place-title { font-size:2.5rem; font-weight:700; margin-bottom:10px; text-shadow:0 2px 8px rgba(0,0,0,0.6);}
.place-details p { margin:5px 0; font-size:1rem; color:rgba(2, 236, 232, 0.9); font-weight:bold;}


.btn-gradient {
   background: linear-gradient(to right,  #6f0742ff, #1d7fa9ff);  /* Gradient colors */
    color: #fff; /* Text color */
    padding: 12px 30px;
    border: none;
    border-radius: 30px; /* Rounded edges */
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.4s ease;
     box-shadow: 0 8px 20px rgba(236, 11, 11, 0.25);
}

.btn-gradient:hover {
    background: linear-gradient(to right, #1d7fa9ff, #6f0742ff);  /* Reverse gradient on hover */
    transform: translateY(-3px) scale(1.05); /* Slight lift effect */
    box-shadow: 0 8px 20px rgba(7, 22, 240, 0.35);
}



/* REVIEWS */
.review-box {
    background: rgba(243, 235, 247, 0.08);
    border-radius: 20px;
    padding: 25px;
    backdrop-filter: blur(12px) saturate(180%);
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    transition: all 0.5s ease, transform 0.5s ease, box-shadow 0.5s ease;
    opacity:0; transform: translateY(20px);
}
.review-box.fade-in { opacity:1; transform:translateY(0);}
.review-box:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(255,255,255,0.3); }
.review-header h5 { margin:0; font-weight:600;  color:yellow;}
.review-email { font-size:0.85rem; color:rgba(150, 173, 3, 0.7);}
.rating-stars i { font-size:1.2rem; color:#f1c40f; cursor:pointer; transition: transform 0.2s ease;}
.rating-stars i:hover { transform: scale(1.2); }

/* REVIEW FORM */
.review-form {
    background: rgba(233, 217, 217, 0.08);
    border-radius: 25px; padding: 30px;
    backdrop-filter: blur(12px) saturate(180%);
    box-shadow:0 8px 30px rgba(0,0,0,0.25);
    color:white; margin-top:40px;
}
.review-form label { font-weight:500; color:rgba(7, 234, 238, 0.7);}
.review-form input, .review-form textarea {
    background: rgba(113, 209, 244, 0.15);
    color:rgba(226, 160, 8, 0.7); border:none;
    transition: background 0.3s ease, box-shadow 0.3s ease;
}
.review-form input::placeholder, .review-form textarea::placeholder { color:rgba(241, 240, 240, 0.7); }
.review-form input:focus, .review-form textarea:focus { outline:border; box-shadow:0 0 0 2px #f1c40f; background: rgba(174, 245, 254, 0.2); }

.review-form.fade-in { opacity:1; transform:translateY(0);}
.review-form:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(255,255,255,0.3); }

/* RESPONSIVE */
@media(max-width:992px){ .place-img{ max-height:400px; } .place-title{ font-size:2rem; } }
@media(max-width:576px){ .place-img{ max-height:250px; } .place-title{ font-size:1.6rem; } }











</style>
</head>
<body>

<div class="container">
    <!-- PLACE CARD -->
    <div class="place-card mx-auto">
        <div class="place-img-container">
            <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($place['pname']) ?>" class="place-img">
            <div class="place-img-overlay"></div>
        </div>
        <div class="p-4 text-center">
            <h1 class="place-title"><?= htmlspecialchars($place['pname']) ?></h1>
            <div class="place-details mb-3">
                <?php if (!empty($place['category_name'])): ?><p><strong>Category:</strong> <?= htmlspecialchars($place['category_name']) ?></p><?php endif; ?>
                <?php if (!empty($place['location'])): ?><p><i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($place['location']) ?></p><?php endif; ?>
                <?php if (!empty($place['state'])): ?><p><i class="fas fa-flag text-success"></i> <?= htmlspecialchars($place['state']) ?></p><?php endif; ?>
            </div>
            <p><?= nl2br(htmlspecialchars($place['description'])) ?></p>
            <div class="mt-4 d-flex justify-content-center gap-3 flex-wrap">
                <a href="../ticketform.php?placeid=<?= $placeid ?>" class="btn-gradient"><i class="fas fa-ticket-alt"></i> Book Tickets</a>
                <a href="../vehicalform.php?placeid=<?= $placeid ?>" class="btn-gradient"><i class="fas fa-car"></i> Vehicle Booking</a>
            </div>
        </div>
    </div>

    <!-- REVIEWS -->
    <h3 class="fw-bold mb-4 text-center mt-5">Visitor Reviews</h3>
    <div class="row g-4 mb-5">
        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $rev): ?>
                <div class="col-md-6">
                    <div class="review-box">
                        <div class="review-header d-flex justify-content-between align-items-center mb-2">
                            <h5><?= htmlspecialchars($rev['name']) ?></h5>
                            <div class="rating-stars">
                                <?php for($i=1;$i<=5;$i++): ?><i class="fa<?= $i <= $rev['rating']?'s':'r' ?> fa-star"></i><?php endfor; ?>
                            </div>
                        </div>
                        <p class="review-email mb-2"><?= htmlspecialchars($rev['email']) ?></p>
                        <p><?= nl2br(htmlspecialchars($rev['comment'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">No reviews yet. Be the first to review!</p>
        <?php endif; ?>
    </div>

    <!-- REVIEW FORM -->
    <div class="review-form mx-auto">
        <h5 class="mb-4 fw-bold text-center">💬 Leave a Review</h5>
        <form method="POST">
            <div class="mb-3"><label class="form-label" class="form-floating-group">Your Name</label><input type="text" name="name" class="form-control" placeholder="Enter your name" required></div>
            <div class="mb-3"><label class="form-label" class="form-floating-group">Your Email</label><input type="email" name="email" class="form-control" placeholder="Enter your email" required></div>
            <div class="mb-3">
                <label class="form-label" class="form-floating-group">Rating</label>
                <div class="rating-stars text-warning mb-2 text-center"><?php for($i=1;$i<=5;$i++): ?><i class="far fa-star" data-value="<?= $i ?>"></i><?php endfor; ?></div>
                <input type="hidden" name="rating" id="rating" required>
            </div>
            <div class="mb-3"><label class="form-label" class="form-floating-group">Comment</label><textarea name="comment" class="form-control" rows="4" placeholder="Write your review..." required></textarea></div>
            <div class="text-center"><button type="submit" name="submit_review" class=" btn-gradient ">Submit Review</button></div>
             
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function(){
    const stars = document.querySelectorAll(".rating-stars i");
    const ratingInput = document.getElementById("rating");
    stars.forEach(star => {
        star.addEventListener("mouseover", function(){
            const value = parseInt(this.getAttribute("data-value"));
            stars.forEach((s,i)=> { i<value?s.classList.add("fas") && s.classList.remove("far") : s.classList.add("far") && s.classList.remove("fas");});
        });
        star.addEventListener("click", function(){ ratingInput.value = parseInt(this.getAttribute("data-value")); });
        star.addEventListener("mouseout", function(){
            const value = parseInt(ratingInput.value);
            stars.forEach((s,i)=> { i<value?s.classList.add("fas") && s.classList.remove("far") : s.classList.add("far") && s.classList.remove("fas");});
        });
    });

    const reviewBoxes = document.querySelectorAll('.review-box');
    reviewBoxes.forEach((box, idx) => { setTimeout(()=>{ box.classList.add('fade-in'); }, idx*200); });
});
</script>
</body>
</html>
