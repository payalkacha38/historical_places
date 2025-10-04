<?php
session_start();
include('conn.php'); // $con = mysqli_connect(...)

// AJAX request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // FETCH REVIEWS
    if ($action === 'fetch') {
        $query = mysqli_real_escape_string($con, $_POST['query'] ?? '');
        $ratingFilter = mysqli_real_escape_string($con, $_POST['status'] ?? 'all'); // reuse filter dropdown for rating

        $sql = "SELECT r.id, r.name, r.email, r.rating, r.comment, r.created_at,
                       p.pname AS place_name
                FROM reviews r
                LEFT JOIN places p ON r.placeid = p.placeid
                WHERE (r.name LIKE '%$query%' 
                    OR r.email LIKE '%$query%' 
                    OR r.comment LIKE '%$query%' 
                    OR p.pname LIKE '%$query%')";

        if ($ratingFilter !== '' && $ratingFilter !== 'all') {
            $sql .= " AND r.rating = '$ratingFilter'";
        }

        $sql .= " ORDER BY r.created_at DESC";

        $result = mysqli_query($con, $sql);
        ?>
        <div class="table-responsive shadow-sm rounded-3">
            <table class="table table-hover align-middle table-bordered">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Place</th>
                        <th>Reviewer</th>
                        <th>Email</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody class="align-middle text-center">
                <?php if ($result && mysqli_num_rows($result) > 0): 
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['place_name'] ?? '-') ?></td>
                            <td><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    ⭐ <?= $row['rating'] ?>/5
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['comment']) ?></td>
                            <td><?= date("d M Y H:i", strtotime($row['created_at'])) ?></td>
                        </tr>
                    <?php endwhile;
                else: ?>
                    <tr><td colspan="7" class="text-muted">🚫 No reviews found</td></tr>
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
<title>Manage Reviews</title>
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
        <h2 class="text-primary">⭐ Manage Reviews</h2>
        <select id="statusFilter" class="form-select w-auto">
            <option value="all">All Ratings</option>
            <option value="5">5 Stars</option>
            <option value="4">4 Stars</option>
            <option value="3">3 Stars</option>
            <option value="2">2 Stars</option>
            <option value="1">1 Star</option>
        </select>
    </div>
    <input type="text" id="search" class="form-control mb-4 shadow-sm" placeholder="🔍 Search by name, email, comment, or place...">
    <div id="ticketsTable"></div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
    function loadReviews(q='', rating='all'){ 
        $.post('', {action:'fetch', query:q, status:rating}, res => $('#ticketsTable').html(res)); 
    }
    loadReviews();

    $('#search').on('keyup', () => loadReviews($('#search').val(), $('#statusFilter').val()));
    $('#statusFilter').on('change', () => loadReviews($('#search').val(), $('#statusFilter').val()));
});
</script>
</body>
</html>
