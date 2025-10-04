<?php
session_start();
include("conn.php");

$adminid = $_SESSION['adminid'];
$type ="";

// ✅ Fetch current user details from register
$sql = "SELECT username, password, type 
        FROM hplaces.admin 
        WHERE adminid = '$adminid' 
        ";
$result = mysqli_query($con, $sql);

if (!$result) {
    die("MySQL Error: " . mysqli_error($con));
}

if (mysqli_num_rows($result) === 0) {
    die("No user found for adminid: $adminid");
}

$user = mysqli_fetch_assoc($result);

// ✅ Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
   // $type = mysqli_real_escape_string($con, $_POST['type']);

    mysqli_begin_transaction($con);

    try {
        // ✅ Update admin table
        $update_admin = "UPDATE hplaces.admin SET 
                               username='$username', 
                               password='$password', 
                               type='$type' 
                            WHERE adminid='$adminid'";
        mysqli_query($con, $update_admin);
        mysqli_commit($con);

        echo "<script>alert('Profile updated successfully !'); window.location.href='adminprofile.php';</script>";
        exit();
    } catch (Exception $e) {
        mysqli_rollback($con);
        //echo "Update Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        
        body {
            background: url('../images/img21.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
       .edit-card {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    max-width: 550px; /* Slightly bigger */
    margin: auto; /* Center horizontally */
}
body::before {
            content: "";
            position: absolute;
            top:0; left:0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
        }
        .edit-header {
            background: url('images/img14.jpg') center/cover;
            height: 150px;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="edit-card shadow-lg">
       
        <div class="p-4">
            <h4 class="mb-4 text-center text-dark">Edit Profile</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" 
                           value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" 
                           value="<?= htmlspecialchars($user['password']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Admin Type</label>
                    <select name="admintype" class="form-select" required>
                        <option value="admin" <?= ($user['type'] == 'admin') ? 'selected' : '' ?>>admin</option>
                        
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Update Profile</button>
                    <a href="profile.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
