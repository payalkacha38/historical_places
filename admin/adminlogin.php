<?php
session_start();
include('conn.php'); // Make sure your DB connection works

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $type     = trim($_POST['type']);

    // Check if fields are empty
    if ($username == "" || $password == "" || $type == "") {
        $error = "Please fill in all fields.";
    } else {
        // Query to check username, password, and type
        $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password' AND type='$type'";
        $result = mysqli_query($con, $sql);

        // If user exists
        if ($result && mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            // Set session variables
            $_SESSION['adminid']  = $row['adminid'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['type']     = $row['type'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid username, password, or type.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: url('../images/img28.jpg') no-repeat center center/cover;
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
.form-select option { color: black; }
.form-control::placeholder { color: #ddd; }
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
        <h3 class="mb-4 text-center fw-bold">🔐 Admin Login</h3>

        <?php if($error != "") echo "<div class='alert alert-danger fade-message'>$error</div>"; ?>

        <form method="POST">
            <div class="mb-3 tooltip-container">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>">
                </div>
                <div class="tooltip-text">Enter Username</div>
            </div>

            <div class="mb-3 tooltip-container">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>
                <div class="tooltip-text">Enter Password</div>
            </div>

            <div class="mb-3 tooltip-container">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-badge-fill"></i></span>
                    <select name="type" class="form-select">
                        <option value="">-- Select Type --</option>
                        <option value="admin" <?= ($type ?? '')=="admin" ? 'selected' : '' ?>>Admin</option>
                       
                    </select>
                </div>
                <div class="tooltip-text">Select your type</div>
            </div>

            <button class="btn btn-primary w-100" type="submit">Login</button>

            <div class="links">
                <a href="forpassword.php">Forgot Password?</a>
            </div>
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
