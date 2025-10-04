<?php
include('conn.php');

$username = $email = $mobileno = $pass = $cpass = $type = "";
$usernameErr = $emailErr = $mobilenoErr = $passErr = $cpassErr = $typeErr = "";
$msg = "";
$shakeFields = [];

// php server side validations
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnreg'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $mobileno = trim($_POST['mobileno']);
    $pass = $_POST['password'];
    $cpass = $_POST['confirm_password'];
    $type = $_POST['usertype'];

    $valid = true;

        if ($username == "") {
        $usernameErr = "Username is required";
        $valid = false;
        $shakeFields[] = "username";
    }
   
    if ($email == "") {
        $emailErr = "Email is required";
        $valid = false;
        $shakeFields[] = "email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
        $valid = false;
        $shakeFields[] = "email";
    }

    if ($mobileno == "") {
        $mobilenoErr = "Mobile number is required";
        $valid = false;
        $shakeFields[] = "mobileno";
    } elseif (!preg_match('/^[0-9]\d{9}$/', $mobileno)) {
        $mobilenoErr = "Enter a valid 10-digit  mobile number";
        $valid = false;
        $shakeFields[] = "mobileno";
    }

    if (empty($pass)) {
        $passErr = "Password is required";
        $valid = false;
        $shakeFields[] = "password";
    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).+$/', $pass)) {
        $passErr = "Password must contain at least one uppercase, one lowercase, one number, and one special character";
        $valid = false;
        $shakeFields[] = "password";
    }

    if ($cpass == "") {
        $cpassErr = "Confirm password is required";
        $valid = false;
        $shakeFields[] = "confirm_password";
    } elseif ($cpass !== $pass) {
        $cpassErr = "Passwords do not match";
        $valid = false;
        $shakeFields[] = "confirm_password";
    }

    if ($type == "") {
        $typeErr = "Select user type";
        $valid = false;
        $shakeFields[] = "usertype";
    }

    if ($valid) {
        $checkUser = mysqli_query($con, "SELECT * FROM user WHERE username='$username' ");
        if (mysqli_num_rows($checkUser) > 0) {
            $msg = "<div class='alert alert-danger mt-3 fade-message'>Username already exists.</div>";
        } elseif (mysqli_num_rows(mysqli_query($con, "SELECT * FROM user WHERE email='$email' ")) > 0) {
            $msg = "<div class='alert alert-danger mt-3 fade-message'>Email already exists.</div>";
        } else {
            $insertSql = "INSERT INTO user (username, email, mobileno, password, usertype) 
                          VALUES ('$username', '$email', '$mobileno', '$pass', '$type')";
            if (mysqli_query($con, $insertSql)) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $msg = "<div class='alert alert-danger mt-3 fade-message'>Error: " . mysqli_error($con) . "</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('images/img18.jpg') no-repeat center center/cover;
            width: 100%; 
            height: auto;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        body::before {
            content: "";
            position: absolute;
            top:0; left:0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
        }
        .card {
            position: relative;
            z-index: 1;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            padding: 40px;
            max-width: 550px;
            width: 100%;
        }
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            height: 55px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.3);
            color: white;
            border: 1px solid #fff;
            box-shadow: 0 0 8px #ffeb3b;
        }
        .form-control:hover, .form-select:hover {
            background-color: rgba(255, 255, 255, 0.35);
            box-shadow: 0 0 6px #adce08ff;
        }
        .form-control::placeholder {
            color: #ddd;
        }
        .input-group-text {
            background: rgba(244, 235, 235, 0.25);
            border: none;
            color: #4f4704ff;
            font-size: 1.2rem;
        }
        /* ✅ Make select text white in input but black in dropdown */
        .form-select { color: white !important; }
        .form-select option { color: black !important; }

        .btn-primary {
            background: linear-gradient(to right, #1d7fa9ff, #6f0742ff);
            border: none;
            color: #f8f2f2ff;
            font-weight: bold;
            font-size: 1.2rem;
            height: 55px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background:linear-gradient(to right,#6f0742ff, #1d7fa9ff);
            transform: scale(1.03);
        }
        .links {
            margin-top: 15px;
            text-align: center;
        }
        .links a {
            color: #ffeb3b;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .links a:hover {
            text-decoration: underline;
        }
        @keyframes shake {
            0% { transform: translateX(0); }
            20% { transform: translateX(-5px); }
            40% { transform: translateX(5px); }
            60% { transform: translateX(-5px); }
            80% { transform: translateX(5px); }
            100% { transform: translateX(0); }
        }
        .shake { animation: shake 0.4s ease; }

        /* ✅ Tooltip Styles */
        .tooltip-container { position: relative; }
        .tooltip-text {
            position:absolute;
            background: rgba(89, 2, 52, 0.85);
            color: white;
            padding: 6px 15px ;
            border-radius: 5px;
            font-size: 0.85rem;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease;
            max-width: 250px;
            bottom: 120%;
            right: 0;
            z-index: 100;
        }
        .tooltip-container:hover .tooltip-text,
        .tooltip-container:focus-within .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card mx-auto">
        <h3 class="mb-4 text-center fw-bold">✨ Create an Account ✨</h3>

        <form method="POST" novalidate>
            <!-- Username -->
            <div class="mb-3 tooltip-container <?= in_array('username', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Username" value="<?= htmlspecialchars($username) ?>">
                </div>
                <div class="tooltip-text">Username must be at least 6 characters long</div>
                <div class="text-warning small mt-1"><?= $usernameErr ?></div>
            </div>

            <!-- Email -->
            <div class="mb-3 tooltip-container <?= in_array('email', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-at-fill"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
                </div>
                <div class="tooltip-text">Enter a valid email address</div>
                <div class="text-warning small mt-1"><?= $emailErr ?></div>
            </div>

            <!-- Mobile -->
            <div class="mb-3 tooltip-container <?= in_array('mobileno', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone-fill"></i></span>
                    <input type="number" name="mobileno" class="form-control" placeholder="Mobile Number" value="<?= htmlspecialchars($mobileno) ?>">
                </div>
                <div class="tooltip-text">Enter a 10-digit number </div>
                <div class="text-warning small mt-1"><?= $mobilenoErr ?></div>
            </div>

            <!-- Password -->
            <div class="mb-3 tooltip-container <?= in_array('password', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Password" value="<?= htmlspecialchars($pass) ?>">
                </div>
                <div class="tooltip-text">password Must contain uppercase, lowercase, number, and special character</div>
                <div class="text-warning small mt-1"><?= $passErr ?></div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3 tooltip-container <?= in_array('confirm_password', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" value="<?= htmlspecialchars($cpass) ?>">
                </div>
                <div class="tooltip-text"> Confirm Password Must match the password exactly</div>
                <div class="text-warning small mt-1"><?= $cpassErr ?></div>
            </div>

            <!-- User Type -->
            <div class="mb-3 tooltip-container <?= in_array('usertype', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                    <select name="usertype" class="form-select">
                        <option value="">Select User Type</option>
                        <option value="user" <?= $type == "user" ? "selected" : "" ?>>User</option>
                    </select>
                </div>
                <div class="tooltip-text">Please select your user type</div>
                <div class="text-warning small mt-1"><?= $typeErr ?></div>
            </div>

            <button type="submit" name="btnreg" class="btn btn-primary w-100">Register</button>
            <div class="links">
                <a href="login.php"> Already Have An Account  Login Here</a> | 
               
            </div>
            <?= $msg ?>
        </form>
    </div>
</div>

<script>
setTimeout(function(){
    document.querySelectorAll(".fade-message").forEach(function(el){
        el.style.transition = "opacity 0.5s ease";
        el.style.opacity = "0";
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>

</body>
</html>
