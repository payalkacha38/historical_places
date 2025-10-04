<?php
session_start();
include('conn.php'); // $con = mysqli_connect(...)

// AJAX request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // FETCH TICKETS
    if ($action === 'fetch') {
        $query = mysqli_real_escape_string($con, $_POST['query'] ?? '');
        $statusFilter = mysqli_real_escape_string($con, $_POST['status'] ?? 'all');

        $sql = "SELECT tb.id, tb.name, tb.email, tb.phone, tb.travel_date, 
                       tb.tour_type, tb.people, tb.booking_date, tb.status,
                      p.pname AS place_name
                FROM ticketbook tb
                LEFT JOIN places p ON tb.placeid = p.placeid
                WHERE (tb.name LIKE '%$query%' 
                    OR tb.email LIKE '%$query%' 
                    OR tb.phone LIKE '%$query%' 
                    OR p.pname LIKE '%$query%')";

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $sql .= " AND tb.status = '$statusFilter'";
        }

        $sql .= " ORDER BY tb.booking_date ";

        $result = mysqli_query($con, $sql);
        ?>
        <div class="table-responsive shadow-sm rounded-3">
            <table class="table table-hover align-middle table-bordered">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Place</th>
                        <th>Tourist</th>
                        <th>Travel Date</th>
                        <th>Tour Type</th>
                        <th>People</th>
                        <th>Booking Date</th>
                        <th>Status</th>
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
                            <td><?= date("d M Y", strtotime($row['travel_date'])) ?></td>
                            <td>
                                <span class="badge bg-<?= ($row['tour_type'] == 'group' ? 'info' : 'secondary') ?>">
                                    <?= ucfirst($row['tour_type']) ?>
                                </span>
                            </td>
                            <td><?= $row['people'] ?></td>
                            <td><?= date("d M Y H:i", strtotime($row['booking_date'])) ?></td>
                            <td>
                                <span class="badge <?= $row['status']=='confirmed' ? 'bg-success' : ($row['status']=='cancelled' ? 'bg-danger' : 'bg-warning text-dark') ?>">
                                    <?= ucfirst($row['status'] ?? 'pending') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile;
                else: ?>
                    <tr><td colspan="8" class="text-muted">🚫 No tickets found</td></tr>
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
<title>Manage Ticket Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<style>
body { 
    background: linear-gradient(135deg,#f8f9fa,#e9f2fb); font-family:'Poppins',sans-serif; 
}
h2 { font-weight: 600; }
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
        <h2 class="text-primary">🎟 Manage Ticket Bookings</h2>
        <select id="statusFilter" class="form-select w-auto">
            <option value="all">All</option>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>
    <input type="text" id="search" class="form-control mb-4 shadow-sm" placeholder="🔍 Search by name, email, phone, or place...">
    <div id="ticketsTable"></div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
    function loadTickets(q='', status='all'){ 
        $.post('', {action:'fetch', query:q, status:status}, res => $('#ticketsTable').html(res)); 
    }
    loadTickets();

    $('#search').on('keyup', () => loadTickets($('#search').val(), $('#statusFilter').val()));
    $('#statusFilter').on('change', () => loadTickets($('#search').val(), $('#statusFilter').val()));
});
</script>
</body>
</html>
