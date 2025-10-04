<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "hplaces");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$username = $password = $usertype = "";
$usernameErr = $passwordErr = $usertypeErr = $msg = "";
$shakeFields = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){ 
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $usertype = trim($_POST['usertype']);
    $valid = true;

    if ($username == "") {
        $usernameErr = "Username is required";
        $valid = false;
        $shakeFields[] = "username";
    }
    if ($password == "") {
        $passwordErr = "Password is required";
        $valid = false;
        $shakeFields[] = "password";
    }
    if ($usertype == "") {
        $usertypeErr = "Please select a user type";
        $valid = false;
        $shakeFields[] = "usertype";
    }
}

    $msg = "";
$valid = true; 



// Check if cookie exists (for Remember Me)
$remembered_username = isset($_COOKIE['username']) ? $_COOKIE['username'] : '';

if (isset($_POST['btnlogin'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $usertype = trim($_POST['usertype']);
    $remember = isset($_POST['remember']); // Remember Me checkbox

    // Step 1: Check if username exists
    $checkUser = mysqli_query($con, "SELECT * FROM user WHERE username='$username'");

    if (mysqli_num_rows($checkUser) == 0) {
        // User not registered
        echo "<script>alert('You are not registered. Please register first.'); window.location='register.php';</script>";
        exit();
    } else {
        // Step 2: Check credentials
        $checkLogin = mysqli_query($con, "SELECT * FROM user WHERE username='$username' AND password='$password' AND usertype='$usertype'");

        if (mysqli_num_rows($checkLogin) == 1) {
            // Step 3: Store all session variables for profile
            $row = mysqli_fetch_assoc($checkLogin);

            $_SESSION['userid']   = $row['userid'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email']    = $row['email'];
            $_SESSION['mobile']   = $row['mobile'];
            $_SESSION['usertype'] = $row['usertype'];

            // Step 4: Set cookie if Remember Me checked
            if ($remember) {
                setcookie("username", $username, time() + (86400 * 30), "/"); // 30 days
            } else {
                setcookie("username", "", time() - 3600, "/"); // delete cookie
            }

            // Redirect to homepage
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid username, password, or user type.'); window.location='login.php';</script>";
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('images/img28.jpg') no-repeat center center/cover;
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
            max-width: 450px;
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
        .form-control:hover, .form-select:hover {
            background-color: rgba(255, 255, 255, 0.35);
            box-shadow: 0 0 8px #ffeb3b;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.3);
            color: white;
            border: 1px solid #fff;
            box-shadow: 0 0 8px #ffeb3b;
        }
        .form-select option {
            color: black;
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
        .btn-primary {
             background: linear-gradient(to right, #1d7fa9ff, #6f0742ff);
            border: none;
            color: #f7f1f1ff;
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
        .shake {
            animation: shake 0.4s ease;
        }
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
        <h3 class="mb-4 text-center fw-bold">🔐 Login</h3>

        <form method="POST" novalidate>
            <div class=" mb-3 tooltip-container <?= in_array('username', $shakeFields) ? 'shake' : '' ?>">
                 <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Username" value="<?= htmlspecialchars($username) ?>">
            </div>
            <div class="tooltip-text">Enter Username</div>
            <div class="text-warning small mt-1"><?= $usernameErr ?></div>
    </div>

            <div class=" mb-3 tooltip-container  <?= in_array('password', $shakeFields) ? 'shake' : '' ?>">
                 <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
             <div class="tooltip-text">Enter Password</div>
            <div class="text-warning small mt-1"><?= $passwordErr ?></div>
    </div>

            <div class="mb-3 tooltip-container <?= in_array('usertype', $shakeFields) ? 'shake' : '' ?>">
                 <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                <select name="usertype" class="form-select">
                    <option value="">Select User Type</option>
                    <option value="User" <?= ($usertype == "User") ? 'selected' : '' ?>>User</option>
                </select>
            </div>
            <div class="tooltip-text">Please select your user type</div>
                <div class="text-warning small mt-1"><?= $usertypeErr ?></div>
            </div>

            

            <button type="submit" name="btnlogin" class="btn btn-primary w-100">Login</button>

            <div class="links">
                <a href="register.php">Don't have an account? Register</a> | 
                <a href="forgetpass.php">Forgot Password?</a>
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
