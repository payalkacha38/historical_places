<?php 
include("conn.php");

// Initialize variables
$username = $currpassword = $newpassword = $cpassword = "";
$usernameErr = $currpasswordErr = $newpasswordErr = $cpasswordErr = "";
$msg = "";
$shakeFields = [];
$valid ="";

// On form submit server side validation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btnchange'])) {

    $username = trim($_POST['username']);
    $currpassword = $_POST['currpassword'];
    $newpassword = $_POST['newpassword'];
    $cpassword = $_POST['cpassword'];
    
    $valid = true;

    // Validate Username
    
        if (empty($username)) {
            $usernameErr = "UserName is required";
        
        $valid = false;
        $shakeFields[] = "username";
    }

    // Validate current password
    if (empty($currpassword)) {
        $currpasswordErr = "Current password is required";
        $valid = false;
        $shakeFields[] = "currpassword";
    }

    // Validate new password
   if (empty($newpassword)) {
        $newpasswordErr = " New Password is required";
        $valid = false;
        $shakeFields[] = "password";
    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).+$/', $newpassword)) {
        $passErr = "Password must contain at least one uppercase, one lowercase, one number, and one special character";
        $valid = false;
        $shakeFields[] = "password";
    }

    // Validate confirm password
    if (empty($cpassword)) {
        $cpasswordErr = "Please confirm your new password";
        $valid = false;
        $shakeFields[] = "cpassword";
    } elseif ($newpassword !== $cpassword) {
        $cpasswordErr = "Passwords do not match";
        $valid = false;
        $shakeFields[] = "cpassword";
    }
}

    
if ($valid) {
    // Step 1: Verify user with current password
    $checkUser = "SELECT * FROM hplaces.user WHERE username = '$username' AND password = '$currpassword'";
    $result = mysqli_query($con, $checkUser);

    if ($result && mysqli_num_rows($result) == 1) {
        // Step 2: Update password
        $updateRegister = "UPDATE hplaces.user SET password = '$newpassword' WHERE username = '$username'";
        $registerUpdated = mysqli_query($con, $updateRegister);

        if ($registerUpdated) {
            // Success → redirect to login page
            echo "<script>
                    alert('Password changed successfully.');
                    window.location.href = 'index.php';
                  </script>";
            exit();
        } else {
            $msg = "<div class='alert alert-danger mt-3 fade-message'>Failed to update password.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger mt-3 fade-message'>Incorrect username or current password.</div>";
    }
}

mysqli_close($con);


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Change Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
      body {
           background: url('images/img8.jpg') no-repeat center center/cover; 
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
      .form-control {
          background-color: rgba(255, 255, 255, 0.2);
          border: none;
          color: white;
          height: 55px;
          font-size: 1.2rem;
          transition: all 0.3s ease;
      }
      .form-control:focus {
          background-color: rgba(255, 255, 255, 0.3);
          color: white;
          border: 1px solid #fff;
          box-shadow: 0 0 8px #ffeb3b;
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
          color: #fcf7f7ff;
          font-weight: bold;
          font-size: 1.2rem;
          height: 55px;
          transition: all 0.3s ease;
      }
      .btn-primary:hover {
          background: linear-gradient(to right,#6f0742ff, #1d7fa9ff);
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
      .shake { animation: shake 0.4s ease; }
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
        <h3 class="mb-4 text-center fw-bold">🔑 Change Password</h3>

        <form method="POST">
            <!-- Username -->
            <div class="mb-3 tooltip-container <?= in_array('username', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Enter Username" value="<?= htmlspecialchars($username) ?>">
                </div>
                <div class="tooltip-text">Enter your registered username</div>
                <div class="text-warning small mt-1"><?= $usernameErr ?></div>
            </div>

            <!-- Current Password -->
            <div class="mb-3 tooltip-container <?= in_array('currpassword', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" name="currpassword" class="form-control" placeholder="Enter Current Password">
                </div>
                <div class="tooltip-text">Enter your existing password</div>
                <div class="text-warning small mt-1"><?= $currpasswordErr ?></div>
            </div>

            <!-- New Password -->
            <div class="mb-3 tooltip-container <?= in_array('newpassword', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="newpassword" class="form-control" placeholder="New Password">
                </div>
                <div class="tooltip-text">password Must contain uppercase, lowercase, number, and special character</div>
                <div class="text-warning small mt-1"><?= $newpasswordErr ?></div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3 tooltip-container <?= in_array('cpassword', $shakeFields) ? 'shake' : '' ?>">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" name="cpassword" class="form-control" placeholder="Confirm New Password">
                </div>
                <div class="tooltip-text">Must match the new password exactly</div>
                <div class="text-warning small mt-1"><?= $cpasswordErr ?></div>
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
