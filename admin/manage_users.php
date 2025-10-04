<?php
session_start();
include('conn.php');

// ADD USER
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $mobileno = $_POST['mobileno'];
    $usertype = $_POST['usertype'];
    $password = $_POST['password'];

    if ($username && $email && $mobileno && $usertype && $password) {
        $insert = mysqli_query($con, "INSERT INTO user (username, email, mobileno, usertype, password) 
                    VALUES ('$username', '$email', '$mobileno', '$usertype', '$password')");
        echo $insert ? "✅ User added successfully" : "❌ Failed to add user";
    } else {
        echo "⚠ All fields are required";
    }
    exit;
}

// EDIT USER
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $userid = $_POST['userid'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $mobileno = $_POST['mobileno'];
    $usertype = $_POST['usertype'];
    $password = $_POST['password'];

    $update = mysqli_query($con, "UPDATE user SET 
                username='$username', email='$email', mobileno='$mobileno', 
                usertype='$usertype', password='$password' 
                WHERE userid='$userid'");
    echo $update ? "✅ User updated successfully" : "❌ Failed to update user";
    exit;
}

// DELETE USER
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $userid = $_POST['userid'];
    $delete = mysqli_query($con, "DELETE FROM user WHERE userid='$userid'");
    echo $delete ? "🗑 User deleted successfully" : "❌ Failed to delete user";
    exit;
}

// FETCH USERS
if (isset($_POST['action']) && $_POST['action'] === 'fetch') {
    $query = isset($_POST['query']) ? $_POST['query'] : '';
    $result = mysqli_query($con, "SELECT * FROM user WHERE username LIKE '%$query%' OR email LIKE '%$query%' ORDER BY userid ");
    ?>
    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-hover align-middle table-bordered border-light">
            <thead class="table-primary text-center">
                <tr>
                    <th>ID</th><th>Username</th><th>Email</th><th>Mobile</th><th>User Type</th><th>Password</th><th>Actions</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <?php if (mysqli_num_rows($result) > 0) { 
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['userid'] ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['mobileno'] ?></td>
                            <td><span class="badge bg-gradient bg-info"><?= $row['usertype'] ?></span></td>
                            <td><?= $row['password'] ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary editBtn" 
                                    data-userid="<?= $row['userid'] ?>" 
                                    data-username="<?= $row['username'] ?>" 
                                    data-email="<?= $row['email'] ?>" 
                                    data-mobileno="<?= $row['mobileno'] ?>" 
                                    data-usertype="<?= $row['usertype'] ?>" 
                                    data-password="<?= $row['password'] ?>">
                                    ✏ Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger deleteBtn" data-userid="<?= $row['userid'] ?>">🗑 Delete</button>
                            </td>
                        </tr>
                <?php } } else { ?>
                    <tr><td colspan="7" class="text-muted">🚫 No users found</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9f2fb);
            font-family: 'Poppins', sans-serif;
        }
        h2 {
            font-weight: 600;
        }
        .table-hover tbody tr:hover {
            background-color: #eef6ff;
            transition: background-color 0.3s ease;
        }
        .modal-content {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        #search {
            border-radius: 50px;
            padding: 10px 20px;
            border: 2px solid #007bff;
        }
        .container-box {
            background: #fff;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="container-box">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">👥 Manage Users</h2>
            <button class="btn btn-success shadow" data-bs-toggle="modal" data-bs-target="#addUserModal">➕ Add User</button>
        </div>

        <input type="text" id="search" class="form-control mb-4 shadow-sm" placeholder="🔍 Search users...">
        <div id="usersTable"></div>
    </div>
</div>

<!-- ADD USER MODAL -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <form id="addUserForm">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-success">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                    <input type="text" name="mobileno" class="form-control mb-3" placeholder="Mobile No" required>
                    <input type="text" name="usertype" class="form-control mb-3" placeholder="User Type" required>
                    <input type="text" name="password" class="form-control mb-3" placeholder="Password" required>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success w-100">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT USER MODAL -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <form id="editUserForm">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-primary">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="userid" id="edit_userid">
                    <input type="text" name="username" id="edit_username" class="form-control mb-3" required>
                    <input type="email" name="email" id="edit_email" class="form-control mb-3" required>
                    <input type="text" name="mobileno" id="edit_mobileno" class="form-control mb-3" required>
                    <input type="text" name="usertype" id="edit_usertype" class="form-control mb-3" required>
                    <input type="text" name="password" id="edit_password" class="form-control mb-3" required>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
    function loadUsers(query='') {
        $.post("manage_users.php", {action: 'fetch', query: query}, function(data){
            $("#usersTable").html(data);
        });
    }
    loadUsers();

    $("#search").keyup(function(){
        loadUsers($(this).val());
    });

    $("#addUserForm").submit(function(e){
        e.preventDefault();
        $.post("manage_users.php", $(this).serialize() + "&action=add", function(response){
            alert(response);
            $("#addUserModal").modal("hide");
            $("#addUserForm")[0].reset();
            loadUsers();
        });
    });

    $(document).on("click", ".editBtn", function(){
        $("#edit_userid").val($(this).data("userid"));
        $("#edit_username").val($(this).data("username"));
        $("#edit_email").val($(this).data("email"));
        $("#edit_mobileno").val($(this).data("mobileno"));
        $("#edit_usertype").val($(this).data("usertype"));
        $("#edit_password").val($(this).data("password"));
        $("#editUserModal").modal("show");
    });

    $("#editUserForm").submit(function(e){
        e.preventDefault();
        $.post("manage_users.php", $(this).serialize() + "&action=edit", function(response){
            alert(response);
            $("#editUserModal").modal("hide");
            loadUsers();
        });
    });

    $(document).on("click", ".deleteBtn", function(){
        if(confirm("⚠ Are you sure you want to delete this user?")){
            $.post("manage_users.php", {userid: $(this).data("userid"), action: 'delete'}, function(response){
                alert(response);
                loadUsers();
            });
        }
    });
});
</script>

</body>
</html>
