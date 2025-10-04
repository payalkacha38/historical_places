<?php
// Database connection
$con = mysqli_connect("localhost", "root", "", "hplaces");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}


// // Check if user is logged in
// if (!isset($_SESSION['userid'])) {
//     echo "<script>alert('Please login to book your vehicals '); window.location.href='login.php';</script>";
//     exit();
// }


// Initialize variables
$name = $email = $phone = $pickup_date = $dropoff_date = $vehicle_type = $pickup_location = $dropoff_location = $passengers = $instructions = "";
$nameErr = $emailErr = $phoneErr = $pickupDateErr = $dropoffDateErr = $vehicleTypeErr = $pickupLocationErr = $dropoffLocationErr = $passengersErr = "";
$success = false;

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
        $phoneErr = "Phone number must be exactly 10 digits";
        $valid = false;
    } else {
        $phone = htmlspecialchars($_POST["phone"]);
    }

    // Pickup Date
    if (empty($_POST["pickup_date"])) {
        $pickupDateErr = "Pickup date is required";
        $valid = false;
    } elseif (strtotime($_POST["pickup_date"]) < strtotime(date("Y-m-d"))) {
        $pickupDateErr = "Pickup date cannot be in the past";
        $valid = false;
    } else {
        $pickup_date = $_POST["pickup_date"];
    }

    // Drop-off Date
    if (empty($_POST["dropoff_date"])) {
        $dropoffDateErr = "Drop-off date is required";
        $valid = false;
    } elseif (strtotime($_POST["dropoff_date"]) < strtotime($_POST["pickup_date"])) {
        $dropoffDateErr = "Drop-off date must be after pickup date";
        $valid = false;
    } else {
        $dropoff_date = $_POST["dropoff_date"];
    }

    // Vehicle Type
    if (empty($_POST["vehicle_type"])) {
        $vehicleTypeErr = "Please select a vehicle type";
        $valid = false;
    } else {
        $vehicle_type = $_POST["vehicle_type"];
    }

    // Pickup Location
    if (empty($_POST["pickup_location"])) {
        $pickupLocationErr = "Pickup location is required";
        $valid = false;
    } else {
        $pickup_location = htmlspecialchars($_POST["pickup_location"]);
    }

    // Dropoff Location
    if (empty($_POST["dropoff_location"])) {
        $dropoffLocationErr = "Drop-off location is required";
        $valid = false;
    } else {
        $dropoff_location = htmlspecialchars($_POST["dropoff_location"]);
    }

    // Passengers
    if (empty($_POST["passengers"]) || $_POST["passengers"] <= 0) {
        $passengersErr = "Number of passengers is required";
        $valid = false;
    } else {
        $passengers = intval($_POST["passengers"]);
    }

    // Instructions (Optional)
    $instructions = htmlspecialchars($_POST["instructions"]);

    // If valid → Insert into database
    // Get placeid from URL
$placeid = isset($_GET['placeid']) ? intval($_GET['placeid']) : 0;

// Validate placeid exists in 'places' table
$placeQuery = mysqli_query($con, "SELECT * FROM places WHERE placeid = '$placeid'");
if(mysqli_num_rows($placeQuery) == 0) {
    die("<div class='alert alert-danger text-center'>Error: Invalid Place ID!</div>");
}

// Fetch place info (optional)
$place = mysqli_fetch_assoc($placeQuery);

// Initialize variables
$name = $email = $phone = $pickup_date = $dropoff_date = $vehicle_type = $pickup_location = $dropoff_location = $passengers = $instructions = "";
$nameErr = $emailErr = $phoneErr = $pickupDateErr = $dropoffDateErr = $vehicleTypeErr = $pickupLocationErr = $dropoffLocationErr = $passengersErr = "";
$success = false;

// Form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $pickup_date = $_POST['pickup_date'];
    $dropoff_date = $_POST['dropoff_date'];
    $vehicle_type = $_POST['vehicle_type'];
    $pickup_location = trim($_POST['pickup_location']);
    $dropoff_location = trim($_POST['dropoff_location']);
    $passengers = intval($_POST['passengers']);
    $instructions = trim($_POST['instructions']);

    $valid = true;

    
    // Insert into database if valid
    if($valid) {
        $sql = "INSERT INTO vehiclebook (placeid, name, email, phone, pickup_date, dropoff_date, vehicle_type, pickup_location, dropoff_location, passengers, instructions) 
                VALUES ('$placeid','$name', '$email', '$phone', '$pickup_date', '$dropoff_date', '$vehicle_type', '$pickup_location', '$dropoff_location', '$passengers', '$instructions')";

        if(mysqli_query($con, $sql)) {
            $success = true;
            // Clear fields
            $name = $email = $phone = $pickup_date = $dropoff_date = $vehicle_type = $pickup_location = $dropoff_location = $passengers = $instructions = "";
        } else {
            echo "<div class='alert alert-danger'>Database Error: ".mysqli_error($con)."</div>";
        }
    }
}
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Booking Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('images/img67.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body::before {
            content: "";
            position: absolute;
            top:0; left:0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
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
            max-width: 650px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.8s ease;
        }
        .booking-form:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.45);
        }

        h3 {
            font-weight: 600;
            color: #fff;
            letter-spacing: 1px;
            text-shadow: 0 0 8px rgba(0,0,0,0.4);
            transition: all 0.3s ease;
        }
        h3:hover {
            color: #ffd700;
            text-shadow: 0 0 12px rgba(255,215,0,0.8);
        }

        /* Floating Labels Container */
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

        /* Custom Select Styling */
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
        <h3 class="mb-4 text-center">🚗 Vehicle Booking Form</h3>

        <?php if ($success): ?>
            <div class="alert alert-success">✅ Booking submitted successfully!</div>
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
                <input type="date" name="pickup_date" value="<?= $pickup_date ?>" placeholder="Pickup Date" min="<?= date('Y-m-d') ?>">
                <label>Pickup Date</label>
                <span class="error"><?= $pickupDateErr ?></span>
            </div>

            <div class="form-floating-group">
                <input type="date" name="dropoff_date" value="<?= $dropoff_date ?>" placeholder="Drop-off Date">
                <label>Drop-off Date</label>
                <span class="error"><?= $dropoffDateErr ?></span>
            </div>

            <div class="form-floating-group">
    <select name="vehicle_type">
        <option value="">Select vehicle</option>
        <option value="Car" <?= ($vehicle_type == "Car") ? "selected" : "" ?>>Car</option>
        <option value="Bike" <?= ($vehicle_type == "Bike") ? "selected" : "" ?>>Bike</option>
        <option value="Van" <?= ($vehicle_type == "Van") ? "selected" : "" ?>>Van</option>
        <option value="Bus" <?= ($vehicle_type == "Bus") ? "selected" : "" ?>>Bus</option>
    </select>
    <label>Vehicle Type</label>
    <span class="error"><?= $vehicleTypeErr ?></span>
</div>

            <div class="form-floating-group">
                <input type="text" name="pickup_location" value="<?= $pickup_location ?>" placeholder="Pickup Location">
                <label>Pickup Location</label>
                <span class="error"><?= $pickupLocationErr ?></span>
            </div>

            <div class="form-floating-group">
                <input type="text" name="dropoff_location" value="<?= $dropoff_location ?>" placeholder="Drop-off Location">
                <label>Drop-off Location</label>
                <span class="error"><?= $dropoffLocationErr ?></span>
            </div>

            <div class="form-floating-group">
                <input type="number" name="passengers" value="<?= $passengers ?>" min="1" placeholder="Passengers">
                <label>Number of Passengers</label>
                <span class="error"><?= $passengersErr ?></span>
            </div>

            <div class="form-floating-group">
                <textarea name="instructions" placeholder="Special Instructions"><?= $instructions ?></textarea>
                <label>Special Instructions</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Book Vehicle</button>
        </form>
    </div>
</div>

</body>
</html>



<!-- | Field Name         | Type         | Attributes                   | Description                                          |
| ------------------ | ------------ | ---------------------------- | ---------------------------------------------------- |
| `id`               | INT          | PRIMARY KEY, AUTO\_INCREMENT | Unique booking ID                                    |
| `name`             | VARCHAR(100) | NOT NULL                     | Customer full name                                   |
| `email`            | VARCHAR(100) | NOT NULL                     | Customer email                                       |
| `phone`            | VARCHAR(15)  | NOT NULL                     | Customer phone                                       |
| `pickup_date`      | DATE         | NOT NULL                     | Date when the vehicle will be picked up              |
| `dropoff_date`     | DATE         | NOT NULL                     | Date when the vehicle will be returned               |
| `vehicle_type`     | VARCHAR(50)  | NOT NULL                     | Type of vehicle booked (Car, Bike, Van, Bus)         |
| `pickup_location`  | VARCHAR(150) | NOT NULL                     | Where the vehicle will be picked up                  |
| `dropoff_location` | VARCHAR(150) | NOT NULL                     | Where the vehicle will be dropped off                |
| `passengers`       | INT          | NULL                         | Number of passengers (for groups or larger vehicles) |
| `instructions`     | TEXT         | NULL                         | Any special instructions or notes                    |
| `booking_date`     | TIMESTAMP    | DEFAULT CURRENT\_TIMESTAMP   | When the booking was created                         |
| `status`           | ENUM         | DEFAULT 'pending'            | Booking status (`pending`, `confirmed`, `cancelled`) |
 -->
