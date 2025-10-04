<?php
session_start();
include('conn.php'); // $con = mysqli_connect(...)

// AJAX request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // FETCH BOOKINGS
    if ($action === 'fetch') {
        $query = mysqli_real_escape_string($con, $_POST['query'] ?? '');
        $statusFilter = mysqli_real_escape_string($con, $_POST['status'] ?? '');

        $sql = "SELECT vb.id, vb.name, vb.email, vb.phone, vb.pickup_date, vb.dropoff_date, vb.vehicle_type,
                       vb.pickup_location, vb.dropoff_location, vb.passengers, vb.instructions, vb.booking_date, 
                       vb.status,
                       p.pname AS place_name
                FROM vehiclebook vb
                LEFT JOIN places p ON vb.placeid = p.placeid
                WHERE (vb.name LIKE '%$query%' 
                   OR vb.email LIKE '%$query%' 
                   OR vb.phone LIKE '%$query%' 
                   OR p.pname LIKE '%$query%'
                   OR vb.vehicle_type LIKE '%$query%')";
        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $sql .= " AND vb.status = '$statusFilter'";
        }
        $sql .= " ORDER BY vb.booking_date DESC";

        $result = mysqli_query($con, $sql);
        ?>
        <div class="table-responsive shadow-sm rounded-3">
            <table class="table table-hover align-middle table-bordered">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Place</th>
                        <th>Tourist</th>
                        <th>Vehicle</th>
                        <th>Pickup</th>
                        <th>Drop-off</th>
                        <th>Passengers</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Instructions</th>
                       
                    </tr>
                </thead>
                <tbody class="align-middle text-center">
                <?php if ($result && mysqli_num_rows($result) > 0): 
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['place_name'] ?? '-') ?></td>
                            <td>
                                <div><strong><?= htmlspecialchars($row['name']) ?></strong></div>
                                <div class="text-muted"><?= htmlspecialchars($row['email']) ?></div>
                                <div class="text-muted"><?= htmlspecialchars($row['phone']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['vehicle_type']) ?></td>
                            <td>
                                <div><?= htmlspecialchars($row['pickup_location']) ?></div>
                                <div class="text-muted"><?= htmlspecialchars($row['pickup_date']) ?></div>
                            </td>
                            <td>
                                <div><?= htmlspecialchars($row['dropoff_location']) ?></div>
                                <div class="text-muted"><?= htmlspecialchars($row['dropoff_date']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['passengers']) ?></td>
                            <td><?= htmlspecialchars($row['booking_date']) ?></td>
                            <td>
                                <span class="badge 
                                    <?= $row['status']=='confirmed' ? 'bg-success' : ($row['status']=='cancelled' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= htmlspecialchars($row['instructions']) ?>">
                                <?= htmlspecialchars($row['instructions']) ?>
                            </td>
                            
                        </tr>
                    <?php endwhile;
                else: ?>
                    <tr><td colspan="11" class="text-muted">🚫 No bookings found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
        exit;
    }

    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Manage Vehicle Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { 
    background: linear-gradient(135deg,#f8f9fa,#e9f2fb); font-family:'Poppins',sans-serif; 
}
h2 { font-weight: 600; }
.btn {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.btn:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.container-box {
    background:#fff; padding:25px; border-radius:20px; box-shadow:0 6px 20px rgba(0,0,0,0.08); 
}
.table-hover tbody tr:hover { 
    background:#eef6ff; transition:0.25s;
}
#search {
    border-radius: 200px;
    padding: 10px 20px;
    border: 2px solid #007bff;
}
</style>
</head>
<body>
<div class="container py-5">
<div class="container-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">🚗 Manage Vehicle Bookings</h2>
        <select id="statusFilter" class="form-select w-auto">
            <option value="all">All</option>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>
    <input type="text" id="search" class="form-control mb-4 shadow-sm" placeholder="🔍 Search bookings...">
    <div id="bookingsTable"></div>
</div>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function(){
    function loadBookings(q='', status='all'){ 
        $.post('',{action:'fetch',query:q,status:status},res=>$('#bookingsTable').html(res)); 
    }
    loadBookings();

    $('#search').on('keyup',()=>loadBookings($('#search').val(), $('#statusFilter').val()));
    $('#statusFilter').on('change',()=>loadBookings($('#search').val(), $('#statusFilter').val()));

    
                    }
                );
            

</script>
</body>
</html>
