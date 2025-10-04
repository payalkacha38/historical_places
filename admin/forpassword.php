<?php
$con = mysqli_connect("localhost", "root", "", "hplaces");

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

$username = $pass = $cpass = "";
$usernameErr = $passErr = $cpassErr = "";
$msg = "";
$shakeFields = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnchange'])) {

    $username = trim($_POST['username']);
    $pass = $_POST['password'];
    $cpass = $_POST['confirm_password'];

    $valid = true;

    // Username validation
    if ($username == "") {
        $usernameErr = "Username is required";
        $valid = false;
        $shakeFields[] = "username";
    }

    // Password validation
    if ($pass == "") {
        $passErr = "Password is required";
        $valid = false;
        $shakeFields[] = "password";
    }

    // Confirm Password validation
    if ($cpass == "") {
        $cpassErr = "Confirm password is required";
        $valid = false;
        $shakeFields[] = "confirm_password";
    } elseif ($cpass !== $pass) {
        $cpassErr = "Passwords do not match";
        $valid = false;
        $shakeFields[] = "confirm_password";
    }

    if ($valid) {
        // Check if username exists
        $checkUser = mysqli_query($con, "SELECT * FROM admin WHERE username='$username' ");
        if (mysqli_num_rows($checkUser) == 0) {
            $msg = "<div class='alert alert-danger fade-message mt-3'>Username not found.</div>";
        } else {
            // Update password
            $updateSql = "UPDATE admin SET password='$pass' WHERE username='$username'";
            if (mysqli_query($con, $updateSql)) {
                $msg = "<div class='alert alert-success fade-message mt-3'>Password changed successfully.</div>";
                echo "<script>
                    
                    window.location.href = 'adminlogin.php';
                  </script>";
            exit();
            } else {
                $msg = "<div class='alert alert-danger fade-message mt-3'>Error: " . mysqli_error($con) . "</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forget Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: url('../images/img8.jpg') no-repeat center center/cover;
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
            font-size: 1.3rem;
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
        .form-control {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            height: 55px;
            font-size: 1.1rem;
        }
        .form-control::placeholder {
            color: #ddd;
        }
        .input-group-text {
            background: rgba(244, 235, 235, 0.25);
            border: none;
            color: #4f4704ff;
            font-size: 1.3rem;
        }
        .btn-primary {
           background: linear-gradient(to right, #1d7fa9ff, #6f0742ff);
            border: none;
            color: #f6f0f0ff;
            font-weight: bold;
            font-size: 1.3rem;
            height: 55px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
             background:linear-gradient(to right,#6f0742ff, #1d7fa9ff);
            transform: scale(1.03);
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
        <h3 class="mb-4 text-center fw-bold">🔑 Forget Password</h3>

        <form method="POST">
            <div class=" mb-3 tooltip-container <?= in_array('username', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Username" value="<?= htmlspecialchars($username) ?>">
            </div>
             <div class="tooltip-text">Enter Username</div>
            <div class="text-warning small"><?= $usernameErr ?></div>
    </div>

            <div class=" mb-3 tooltip-container <?= in_array('password', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password" class="form-control" placeholder="New Password">
            </div>
             <div class="tooltip-text">Enter new password</div>
            <div class="text-warning small"><?= $passErr ?></div>
    </div>

            <div class=" mb-3 tooltip-container <?= in_array('confirm_password', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm New Password">
            </div>
            <div class="tooltip-text">Enter confirm password</div>
            <div class="text-warning small"><?= $cpassErr ?></div>
    </div>

            <button type="submit" name="btnchange" class="btn btn-primary w-100">Change Password</button>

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
