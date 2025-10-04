<?php
session_start();
include('conn.php');

// Handle AJAX requests first
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    // ADD ADMIN
    if ($_POST['action'] === 'add') {
        $username = $_POST['username'];
        $type = $_POST['type'];
        $password = $_POST['password'];

        if ($username && $type && $password) {
            $insert = mysqli_query($con, "INSERT INTO admin (username, type, password) VALUES ('$username', '$type', '$password')");
            echo $insert ? "✅ Admin added successfully" : "❌ Failed to add admin";
        } else {
            echo "⚠ All fields are required";
        }
        exit;
    }

    // EDIT ADMIN
    if ($_POST['action'] === 'edit') {
        $adminid = $_POST['adminid'];
        $username = $_POST['username'];
        $type = $_POST['type'];
        $password = $_POST['password'];

        $update = mysqli_query($con, "UPDATE admin SET username='$username', type='$type', password='$password' WHERE adminid='$adminid'");
        echo $update ? "✅ Admin updated successfully" : "❌ Failed to update admin";
        exit;
    }

    // DELETE ADMIN
    if ($_POST['action'] === 'delete') {
        $adminid = $_POST['adminid'];
        $delete = mysqli_query($con, "DELETE FROM admin WHERE adminid='$adminid'");
        echo $delete ? "🗑 Admin deleted successfully" : "❌ Failed to delete admin";
        exit;
    }

    // FETCH ADMINS
    if ($_POST['action'] === 'fetch') {
        $query = isset($_POST['query']) ? $_POST['query'] : '';
        $result = mysqli_query($con, "SELECT * FROM admin WHERE username LIKE '%$query%' OR type LIKE '%$query%' ORDER BY adminid ");
        ?>
        <div class="table-responsive shadow-sm rounded-3">
            <table class="table table-hover align-middle table-bordered border-light">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th><th>Username</th><th>Type</th><th>Password</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php if (mysqli_num_rows($result) > 0) { 
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?= $row['adminid'] ?></td>
                                <td><?= $row['username'] ?></td>
                                <td><span class="badge bg-gradient bg-info"><?= $row['type'] ?></span></td>
                                <td><?= $row['password'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary editBtn" 
                                        data-adminid="<?= $row['adminid'] ?>" 
                                        data-username="<?= $row['username'] ?>" 
                                        data-type="<?= $row['type'] ?>" 
                                        data-password="<?= $row['password'] ?>">
                                        ✏ Edit
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger deleteBtn" data-adminid="<?= $row['adminid'] ?>">🗑 Delete</button>
                                </td>
                            </tr>
                    <?php } } else { ?>
                        <tr><td colspan="5" class="text-muted">🚫 No admins found</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Admins</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
    body { 
    background: linear-gradient(135deg,#f8f9fa,#e9f2fb); font-family:'Poppins',sans-serif; 
} 
        #search {
            border-radius: 200px;
            padding: 10px 20px;
            border: 2px solid #007bff;
        }
        h2 {
            font-weight: 600;
        }
        .btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

.container-box {
     background:#fff; padding:25px;
      padding: 25px; 
     border-radius:20px; 
     box-shadow:0 6px 20px rgba(0,0,0,0.08); 
}
.table-hover tbody tr:hover { 
    background:#eef6ff;
     transition:0.25s;
 }
.modal-content { 
    border-radius:15px; box-shadow:0 4px 20px rgba(0,0,0,0.12);
 }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="bg-white p-4 rounded shadow">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary">🛠 Manage Admins</h2>
            <button class="btn btn-success shadow" data-bs-toggle="modal" data-bs-target="#addAdminModal">➕ Add Admin</button>
        </div>
        <input type="text" id="search" class="form-control mb-4 shadow-sm" placeholder="🔍 Search admins...">
        <div id="adminsTable"></div>

        

    </div>
</div>

<!-- ADD ADMIN MODAL -->
<div class="modal fade" id="addAdminModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <form id="addAdminForm">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-success">Add New Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <input type="text" name="type" class="form-control mb-3" placeholder="Type (admin)" required>
                    <input type="text" name="password" class="form-control mb-3" placeholder="Password" required>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success w-100">Add Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT ADMIN MODAL -->
<div class="modal fade" id="editAdminModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <form id="editAdminForm">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-primary">Edit Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="adminid" id="edit_adminid">
                    <input type="text" name="username" id="edit_username" class="form-control mb-3" required>
                    <input type="text" name="type" id="edit_type" class="form-control mb-3" required>
                    <input type="text" name="password" id="edit_password" class="form-control mb-3" required>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100">Update Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
    function loadAdmins(query='') {
        $.post(window.location.href, {action: 'fetch', query: query}, function(data){
            $("#adminsTable").html(data);
        });
    }
    loadAdmins();

    $("#search").keyup(function(){
        loadAdmins($(this).val());
    });

    $("#addAdminForm").submit(function(e){
        e.preventDefault();
        $.post(window.location.href, $(this).serialize() + "&action=add", function(response){
            alert(response);
            $("#addAdminModal").modal("hide");
            $("#addAdminForm")[0].reset();
            loadAdmins();
        });
    });

    $(document).on("click", ".editBtn", function(){
        $("#edit_adminid").val($(this).data("adminid"));
        $("#edit_username").val($(this).data("username"));
        $("#edit_type").val($(this).data("type"));
        $("#edit_password").val($(this).data("password"));
        $("#editAdminModal").modal("show");
    });

    $("#editAdminForm").submit(function(e){
        e.preventDefault();
        $.post(window.location.href, $(this).serialize() + "&action=edit", function(response){
            alert(response);
            $("#editAdminModal").modal("hide");
            loadAdmins();
        });
    });

    $(document).on("click", ".deleteBtn", function(){
        if(confirm("⚠ Are you sure you want to delete this admin?")){
            $.post(window.location.href, {adminid: $(this).data("adminid"), action: 'delete'}, function(response){
                alert(response);
                loadAdmins();
            });
        }
    });
});
</script>
</body>
</html>
