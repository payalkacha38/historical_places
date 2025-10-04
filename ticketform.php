<?php
session_start();
include("conn.php");


// // Check if user is logged in
// if (!isset($_SESSION['userid'])) {
//     echo "<script>alert('Please login to book your tickets'); window.location.href='login.php';</script>";
//     exit();
// }

// Validate placeid from URL
if (!isset($_GET['placeid']) || !is_numeric($_GET['placeid'])) {
    die("<div style='color:red; text-align:center; padding:20px;'>Invalid place selected.</div>");
}
$placeid = intval($_GET['placeid']);

// Fetch place details
$sql = "SELECT * FROM hplaces.places WHERE placeid = $placeid";
$result = mysqli_query($con, $sql);
if (!$result || mysqli_num_rows($result) === 0) {
    die("<div style='color:red; text-align:center; padding:20px;'>Place not found.</div>");
}
$place = mysqli_fetch_assoc($result);

// Initialize variables
$name = $email = $phone = $date = $tour_type = $people = "";
$nameErr = $emailErr = $phoneErr = $dateErr = $tourTypeErr = $peopleErr = "";
$success = false;
$valid = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid = true;

    // Name validation
    if (empty($_POST["name"])) {
        $nameErr = "Full name is required";
        $valid = false;
    } else {
        $name = htmlspecialchars(trim($_POST["name"]));
        if (strlen($name) < 3) {
            $nameErr = "Name must be at least 3 characters long";
            $valid = false;
        }
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $valid = false;
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        $valid = false;
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Phone validation
    if (empty($_POST["phone"])) {
        $phoneErr = "Phone number is required";
        $valid = false;
    } elseif (!preg_match('/^[0-9]{10}$/', $_POST["phone"])) {
        $phoneErr = "Phone must be exactly 10 digits";
        $valid = false;
    } else {
        $phone = htmlspecialchars($_POST["phone"]);
    }

    // Travel date validation
    if (empty($_POST["date"])) {
        $dateErr = "Travel date is required";
        $valid = false;
    } elseif (strtotime($_POST["date"]) < strtotime(date("Y-m-d"))) {
        $dateErr = "Date cannot be in the past";
        $valid = false;
    } else {
        $date = $_POST["date"];
    }

    // Tour type validation
    if (empty($_POST["tour_type"])) {
        $tourTypeErr = "Please select a tour type";
        $valid = false;
    } else {
        $tour_type = $_POST["tour_type"];
    }

    // People validation (for group only)
    if ($tour_type === "group") {
        if (empty($_POST["people"])) {
            $peopleErr = "Number of people is required for group tours";
            $valid = false;
        } elseif ((int)$_POST["people"] < 2) {
            $peopleErr = "Group must have at least 2 people";
            $valid = false;
        } else {
            $people = (int)$_POST["people"];
        }
    } else {
        $people = null;
    }

    // Insert booking if valid
    if ($valid) {
        $peopleValue = ($people !== null) ? $people : 'NULL';
        $sql = "INSERT INTO ticketbook (placeid, name, email, phone, travel_date, tour_type, people, booking_date) 
                VALUES ($placeid, '$name', '$email', '$phone', '$date', '$tour_type', $peopleValue, NOW())";
        if (mysqli_query($con, $sql)) {
            $success = true;
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Ticket - <?= htmlspecialchars($place['pname']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('images/img3.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Glassmorphism Form */
        .booking-form {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.35);
            color: #fff;
            width: 100%;
            max-width: 700px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.8s ease;
        }
        .booking-form:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.45);
        }

        h4 {
            font-weight: 600;
            color: #fff;
            letter-spacing: 1px;
            text-shadow: 0 0 8px rgba(0,0,0,0.5);
        }
        h4:hover {
            color: #ffd700;
            text-shadow: 0 0 12px rgba(255,215,0,0.8);
        }

        /* Floating Labels */
        .form-floating-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .form-floating-group input,
        .form-floating-group select,
        .form-floating-group textarea {
            border-radius: 10px;
            height: 45px;
            font-size: 14px;
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 15px 12px 5px 12px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .form-floating-group textarea {
            min-height: 80px;
            padding-top: 15px;
            resize: none;
        }
        .form-floating-group label {
            position: absolute;
            left: 12px;
            top: 15px;
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        .form-floating-group input:focus + label,
        .form-floating-group textarea:focus + label,
        .form-floating-group select:focus + label,
        .form-floating-group input:not(:placeholder-shown) + label,
        .form-floating-group textarea:not(:placeholder-shown) + label,
        .form-floating-group select:not([value=""]) + label {
            top: -8px;
            left: 10px;
            font-size: 12px;
            color: #ffd700;
            background: rgba(255,255,255,0.1);
            padding: 0 5px;
            border-radius: 3px;
        }
        .form-floating-group input:focus,
        .form-floating-group select:focus,
        .form-floating-group textarea:focus {
            background: rgba(255,255,255,0.25);
            box-shadow: 0 0 10px rgba(0,123,255,0.6);
            transform: scale(1.03);
        }

        /* Select Arrow */
        .form-floating-group select {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            padding-right: 35px;
            background: rgba(255,255,255,0.15) url('data:image/svg+xml;utf8,<svg fill="white" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>') no-repeat right 10px center;
            background-size: 20px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .form-floating-group select:hover {
            background-color: rgba(255,255,255,0.25);
        }
        .form-floating-group select:focus {
            background-color: rgba(255,255,255,0.25);
            box-shadow: 0 0 10px rgba(0,123,255,0.6);
        }

        /* Radio Buttons */
        .radio-option {
            position: relative;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.08);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
        }
        .radio-option:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .radio-option input {
            display: none;
        }
        .radio-option span {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #fff;
            display: inline-block;
            position: relative;
            transition: 0.3s;
        }
        .radio-option input:checked + span {
            border-color: #ffd700;
            background: radial-gradient(circle, #ffd700 40%, transparent 41%);
            box-shadow: 0 0 8px #ffd700;
        }
        .radio-option input:checked ~ label {
            font-weight: 600;
            color: #ffd700;
        }
        /* Floating label for radio group */
.form-floating-group label {
    position: absolute;
    left: 12px;
    top: 15px;
    color: rgba(255,255,255,0.6);
    font-size: 14px;
    pointer-events: none;
    transition: all 0.3s ease;
}

input[name="tour_type"]:checked ~ label,
input[name="tour_type"]:focus ~ label {
    top: -8px;
    left: 10px;
    font-size: 12px;
    color: #ffd700;
    background: rgba(255,255,255,0.1);
    padding: 0 5px;
    border-radius: 3px;
}


        /* Button */
        .btn-primary {
            height: 45px;
            font-size: 15px;
            border-radius: 12px;
            background: linear-gradient(45deg, #007bff, #00c6ff);
            border: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #008cff);
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        /* Error Message */
        .error {
            color: #ffb3b3;
            font-size: 0.9em;
            font-weight: 500;
        }

        /* Animation */
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="container">
    <div class="col-md-8 mx-auto booking-form">
        <h4 class="mb-4 text-center">🎟 Book Ticket for <?= htmlspecialchars($place['pname']) ?></h4>

        <?php if ($success): ?>
            <div class="alert alert-success p-2">✅ Booking Successful!</div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-floating-group">
                <input type="text" name="name" value="<?= $name ?>" placeholder="Full Name">
                <label>Full Name</label>
                <span class="error"><?= $nameErr ?></span>
            </div>

            <div class="form-floating-group">
                <input type="email" name="email" value="<?= $email ?>" placeholder="Email">
                <label>Email</label>
                <span class="error"><?= $emailErr ?></span>
            </div>

            <div class="form-floating-group">
                <input type="text" name="phone" value="<?= $phone ?>" placeholder="Phone">
                <label>Phone</label>
                <span class="error"><?= $phoneErr ?></span>
            </div>

            <div class="form-floating-group">
                <input type="date" name="date" value="<?= $date ?>" placeholder="Date of Travel" min="<?= date('Y-m-d') ?>">
                <label>Date of Travel</label>
                <span class="error"><?= $dateErr ?></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Tour Type</label>
                <div class="d-flex gap-3">
                    <label class="radio-option">
                        <input type="radio" name="tour_type" value="solo" <?= ($tour_type == "solo") ? "checked" : "" ?>>
                        <span></span>
                        Solo
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="tour_type" value="group" <?= ($tour_type == "group") ? "checked" : "" ?>>
                        <span></span>
                        Group
                    </label>
                </div>
                <span class="error"><?= $tourTypeErr ?></span>
            </div>

            <div class="form-floating-group" id="peopleField" style="display: <?= ($tour_type == "group") ? 'block' : 'none' ?>;">
                <input type="number" name="people" value="<?= $people ?>" placeholder="Number of People" min="2">
                <label>Number of People</label>
                <span class="error"><?= $peopleErr ?></span>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2">Book Now</button>
        </form>
    </div>
</div>

<script>
    const radios = document.querySelectorAll('input[name="tour_type"]');
    const peopleField = document.getElementById('peopleField');
    radios.forEach(r => r.addEventListener('change', () => {
        peopleField.style.display = (r.value === 'group' && r.checked) ? 'block' : 'none';
    }));
</script>

</body>
</html>
