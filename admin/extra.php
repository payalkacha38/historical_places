<?php
session_start();
include('conn.php'); // Database connection

// ==========================
// Dynamic Stats from Database
// ==========================

// Total users
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM user");
$total_users = mysqli_fetch_assoc($result)['total'];

// Total places
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM places");
$total_places = mysqli_fetch_assoc($result)['total'];

// Total admins
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM user WHERE usertype='admin'");
$total_admins = mysqli_fetch_assoc($result)['total'];

// Total editors
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM user WHERE usertype='editor'");
$total_editors = mysqli_fetch_assoc($result)['total'];

// Monthly growth for users
$monthly_users = array_fill(0, 12, 0);
$result = mysqli_query($con, "SELECT MONTH(created_at) as month, COUNT(*) as total FROM user WHERE YEAR(created_at) = YEAR(CURDATE()) GROUP BY MONTH(created_at)");
while($row = mysqli_fetch_assoc($result)){
    $monthly_users[$row['month'] - 1] = (int)$row['total'];
}

// Monthly growth for places
$monthly_places = array_fill(0, 12, 0);
$result = mysqli_query($con, "SELECT MONTH(created_at) as month, COUNT(*) as total FROM places WHERE YEAR(created_at) = YEAR(CURDATE()) GROUP BY MONTH(created_at)");
while($row = mysqli_fetch_assoc($result)){
    $monthly_places[$row['month'] - 1] = (int)$row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.8/countUp.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #1c1c1c, #2c3e50);
    min-height: 100vh;
    color: #fff;
}
.sidebar {
    backdrop-filter: blur(12px);
    background: rgba(0,0,0,0.6);
    padding-top: 30px;
    height: 100vh;
}
.sidebar a {
    color: #fff;
    display: block;
    padding: 12px 20px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}
.sidebar a:hover {
    background: linear-gradient(90deg, #ff512f, #dd2476);
    border-radius: 8px;
    color: #fff;
}
.card-stats {
    border: none;
    border-radius: 15px;
    padding: 25px;
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
    color: #fff;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.4);
    transition: transform 0.4s, box-shadow 0.4s;
}
.card-stats.users { background: linear-gradient(135deg, #6a11cb, #2575fc); }
.card-stats.places { background: linear-gradient(135deg, #f7971e, #ffd200); color:#000; }
.card-stats.admins { background: linear-gradient(135deg, #ff512f, #dd2476); }
.card-stats.editors { background: linear-gradient(135deg, #17a2b8, #138496); }
.card-stats:hover {
    transform: translateY(-7px);
    box-shadow: 0px 12px 30px rgba(0,0,0,0.5);
}
.chart-container {
    backdrop-filter: blur(6px);
    background: rgba(255,255,255,0.1);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0px 6px 25px rgba(0,0,0,0.3);
    color: #fff;
}
</style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <h4 class="text-center mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>
            <a href="admin.php"><i class="bi bi-house"></i> Dashboard</a>
            <a href="manage_places.php"><i class="bi bi-geo-alt"></i> Manage Places</a>
            <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
            <a href="manage_admin.php"><i class="bi bi-person-gear"></i> Manage Admins</a>
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="animate__animated animate__fadeInLeft">Welcome, <?php echo $_SESSION['username'] ?? 'Admin'; ?></h3>
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> Profile
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">View Profile</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card-stats users">
                        <h5><i class="bi bi-people"></i> Total Users</h5>
                        <h2 id="totalUsers">0</h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-stats places">
                        <h5><i class="bi bi-geo-alt"></i> Total Places</h5>
                        <h2 id="totalPlaces">0</h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-stats admins">
                        <h5><i class="bi bi-person-gear"></i> Admins</h5>
                        <h2 id="totalAdmins">0</h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-stats editors">
                        <h5><i class="bi bi-person-check"></i> Editors</h5>
                        <h2 id="totalEditors">0</h2>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="chart-container">
                        <h5>Monthly Growth</h5>
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="chart-container">
                        <h5>Role Distribution</h5>
                        <canvas id="roleChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
new CountUp('totalUsers', <?php echo $total_users; ?>, { duration: 2 }).start();
new CountUp('totalPlaces', <?php echo $total_places; ?>, { duration: 2 }).start();
new CountUp('totalAdmins', <?php echo $total_admins; ?>, { duration: 2 }).start();
new CountUp('totalEditors', <?php echo $total_editors; ?>, { duration: 2 }).start();

new Chart(document.getElementById('growthChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [
            {
                label: 'Users',
                data: <?php echo json_encode($monthly_users); ?>,
                borderColor: '#6a11cb',
                backgroundColor: 'rgba(106,17,203,0.3)',
                fill: true, tension: 0.4
            },
            {
                label: 'Places',
                data: <?php echo json_encode($monthly_places); ?>,
                borderColor: '#f7971e',
                backgroundColor: 'rgba(247,151,30,0.3)',
                fill: true, tension: 0.4
            }
        ]
    },
    options: { responsive:true, plugins:{ legend:{ labels:{ color:'#fff' } } }, scales:{ x:{ ticks:{ color:'#fff' } }, y:{ ticks:{ color:'#fff' } } } }
});

new Chart(document.getElementById('roleChart'), {
    type: 'doughnut',
    data: {
        labels: ['Admins', 'Editors'],
        datasets: [{
            data: [<?php echo $total_admins; ?>, <?php echo $total_editors; ?>],
            backgroundColor: ['#ff512f', '#17a2b8']
        }]
    },
    options:{ plugins:{ legend:{ labels:{ color:'#fff' } } } }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>






































<?php
session_start();
include('conn.php');

$msg = "";

// Add Place
if (isset($_POST['add_place'])) {
    $pname       = isset($_POST['pname']) ? trim($_POST['pname']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $imgurl      = isset($_POST['imgurl']) ? trim($_POST['imgurl']) : '';
    $location    = isset($_POST['location']) ? trim($_POST['location']) : '';
    $state       = isset($_POST['state']) ? trim($_POST['state']) : '';

    if ($pname=="" || $description=="" || $imgurl=="" || $location=="" || $state=="") {
        $msg = "<div class='alert alert-danger'>All fields are required.</div>";
    } else {
        mysqli_query($con,"INSERT INTO places (pname,description,imgurl,location,state) VALUES ('$pname','$description','$imgurl','$location','$state')");
        $msg = "<div class='alert alert-success'>Place added successfully.</div>";
    }
}

// Delete Place
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($con,"DELETE FROM places WHERE place_id=$id");
    header("Location: manage_places.php");
    exit();
}

// Edit Place
if (isset($_POST['edit_place'])) {
    $id         = intval($_POST['place_id']);
    $pname      = isset($_POST['pname']) ? trim($_POST['pname']) : '';
    $desc       = isset($_POST['description']) ? trim($_POST['description']) : '';
    $imgurl     = isset($_POST['imgurl']) ? trim($_POST['imgurl']) : '';
    $location   = isset($_POST['location']) ? trim($_POST['location']) : '';
    $state      = isset($_POST['state']) ? trim($_POST['state']) : '';

    if ($pname!="" && $desc!="" && $imgurl!="" && $location!="" && $state!="") {
        mysqli_query($con,"UPDATE places SET pname='$pname', description='$desc', imgurl='$imgurl', location='$location', state='$state' WHERE place_id=$id");
        $msg = "<div class='alert alert-success'>Place updated successfully.</div>";
    }
}

// Fetch Places
$places = mysqli_query($con,"SELECT * FROM hplaces . places ORDER BY placeid DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Places</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between">
        <h2>Manage Places</h2>
        <a href="admin.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
    <?php echo $msg; ?>

    <!-- Add Place Form -->
    <div class="card mt-3 p-3">
        <h5>Add New Place</h5>
        <form method="POST">
            <div class="row g-2">
                <div class="col-md-2"><input type="text" name="pname" class="form-control" placeholder="Place Name"></div>
                <div class="col-md-3"><input type="text" name="description" class="form-control" placeholder="Description"></div>
                <div class="col-md-2"><input type="text" name="imgurl" class="form-control" placeholder="Image URL"></div>
                <div class="col-md-2"><input type="text" name="location" class="form-control" placeholder="Location"></div>
                <div class="col-md-2"><input type="text" name="state" class="form-control" placeholder="State"></div>
                <div class="col-md-1"><button type="submit" name="add_place" class="btn btn-success w-100">Add</button></div>
            </div>
        </form>
    </div>

    <!-- Live Search -->
    <div class="card mt-4 p-3">
        <h5>Search Places</h5>
        <input type="text" id="liveSearch" class="form-control mb-3" placeholder="Type to search...">
        <div class="row" id="placesContainer">
            <?php while($row=mysqli_fetch_assoc($places)) { ?>
                <div class="col-md-4 mb-4 place-card">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $row['imgurl']; ?>" class="card-img-top" alt="<?php echo $row['pname']; ?>" style="height:200px;object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['pname']; ?></h5>
                            <p class="card-text"><?php echo substr($row['description'],0,100).'...'; ?></p>
                            <p><strong>Location:</strong> <?php echo $row['location']; ?>, <?php echo $row['state']; ?></p>
                            <a href="manage_places.php?delete=<?php echo $row['placeid']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this place?');">Delete</a>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['placeid']; ?>">Edit</button>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?php echo $row['place_id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Place</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="place_id" value="<?php echo $row['place_id']; ?>">
                                    <input type="text" name="pname" value="<?php echo $row['pname']; ?>" class="form-control mb-2">
                                    <input type="text" name="description" value="<?php echo $row['description']; ?>" class="form-control mb-2">
                                    <input type="text" name="imgurl" value="<?php echo $row['imgurl']; ?>" class="form-control mb-2">
                                    <input type="text" name="location" value="<?php echo $row['location']; ?>" class="form-control mb-2">
                                    <input type="text" name="state" value="<?php echo $row['state']; ?>" class="form-control mb-2">
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="edit_place" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
document.getElementById("liveSearch").addEventListener("keyup", function() {
    let searchValue = this.value.toLowerCase();
    let cards = document.querySelectorAll("#placesContainer .place-card");
    cards.forEach(card => {
        let title = card.querySelector(".card-title").textContent.toLowerCase();
        let description = card.querySelector(".card-text").textContent.toLowerCase();
        if (title.includes(searchValue) || description.includes(searchValue)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

