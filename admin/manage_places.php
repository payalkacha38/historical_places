<?php
session_start();
include('conn.php'); 

$uploadsDir = __DIR__ . '/uploads/places/';
if (!file_exists($uploadsDir)) {
    @mkdir($uploadsDir, 0755, true);
}

// AJAX request handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // ADD
    if ($action === 'add') {
        $pname = mysqli_real_escape_string($con, $_POST['pname'] ?? '');
        $description = mysqli_real_escape_string($con, $_POST['description'] ?? '');
        $location = mysqli_real_escape_string($con, $_POST['location'] ?? '');
        $state = mysqli_real_escape_string($con, $_POST['state'] ?? '');
        $category_id = mysqli_real_escape_string($con, $_POST['category_id'] ?? '');
        $imgPath = '';

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $f = $_FILES['image'];
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', basename($f['name']));
            $target = $uploadsDir . $safeName;
            if (move_uploaded_file($f['tmp_name'], $target)) {
                $imgPath = 'uploads/places/' . $safeName; // ✅ consistent path
            }
        }

        $sql = "INSERT INTO places (pname, description, imgurl, location, state, category_id)
                VALUES ('$pname', '$description', '$imgPath', '$location', '$state', '$category_id')";
        echo mysqli_query($con, $sql) ? "success" : "error:" . mysqli_error($con);
        exit;
    }

    // FETCH
    if ($action === 'fetch') {
        $query = mysqli_real_escape_string($con, $_POST['query'] ?? '');
        $sql = "SELECT p.placeid, p.pname, p.description, p.imgurl, p.location, p.state, p.category_id,
                       c.category_name AS category_name
                FROM places p
                LEFT JOIN category c ON p.category_id = c.category_id
                WHERE p.pname LIKE '%$query%' OR p.description LIKE '%$query%' 
                   OR p.location LIKE '%$query%' OR p.state LIKE '%$query%'
                ORDER BY p.placeid";
        $result = mysqli_query($con, $sql);
        ?>
        <div class="table-responsive shadow-sm rounded-3">
            <table class="table table-hover align-middle table-bordered">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Place</th>
                        <th>Location / State</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="align-middle text-center">
                <?php if ($result && mysqli_num_rows($result) > 0): 
                    while ($row = mysqli_fetch_assoc($result)):
                        $img = $row['imgurl'];
                        if (!$img) {
                            $img = "https://via.placeholder.com/120x80?text=No+Image";
                        } elseif (!preg_match('/^https?:\/\//i', $img)) {
                            $img = htmlspecialchars($img);
                        }
                        ?>
                        <tr>
                            <td><?= $row['placeid'] ?></td>
                            <td style="width:140px;">
                                <img src="<?= $img ?>" alt="<?= htmlspecialchars($row['pname']) ?>" style="height:80px;object-fit:cover;border-radius:6px;">
                            </td>
                            <td><?= htmlspecialchars($row['pname']) ?></td>
                            <td>
                                <div><strong><?= htmlspecialchars($row['location']) ?></strong></div>
                                <div class="text-muted"><?= htmlspecialchars($row['state']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['category_name'] ?? $row['category_id']) ?></td>
                            <td style="max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= htmlspecialchars($row['description']) ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary editBtn"
                                    data-placeid="<?= $row['placeid'] ?>">✏ Edit</button>
                                <button class="btn btn-sm btn-outline-danger deleteBtn" data-placeid="<?= $row['placeid'] ?>">🗑 Delete</button>
                            </td>
                        </tr>
                    <?php endwhile;
                else: ?>
                    <tr><td colspan="7" class="text-muted">🚫 No places found</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
        exit;
    }

    // GET
    if ($action === 'get') {
        $id = intval($_POST['placeid'] ?? 0);
        $res = mysqli_query($con, "SELECT * FROM places WHERE placeid = $id LIMIT 1");
        echo json_encode(mysqli_fetch_assoc($res));
        exit;
    }

    // UPDATE
    if ($action === 'update') {
        $placeid = intval($_POST['placeid'] ?? 0);
        $pname = mysqli_real_escape_string($con, $_POST['pname'] ?? '');
        $description = mysqli_real_escape_string($con, $_POST['description'] ?? '');
        $location = mysqli_real_escape_string($con, $_POST['location'] ?? '');
        $state = mysqli_real_escape_string($con, $_POST['state'] ?? '');
        $category_id = mysqli_real_escape_string($con, $_POST['category_id'] ?? '');
        $imgPath = mysqli_real_escape_string($con, $_POST['existing_img'] ?? '');

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $f = $_FILES['image'];
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', basename($f['name']));
            $target = $uploadsDir . $safeName;
            if (move_uploaded_file($f['tmp_name'], $target)) {
                $imgPath = 'uploads/places/' . $safeName; // ✅ consistent path
            }
        } 
        $sql = "UPDATE places SET pname='$pname', description='$description', imgurl='$imgPath', 
                location='$location', state='$state', category_id='$category_id' 
                WHERE placeid=$placeid";
        echo mysqli_query($con, $sql) ? "success" : "error:" . mysqli_error($con);
        exit;
    }

    // DELETE
    if ($action === 'delete') {
        $placeid = intval($_POST['placeid'] ?? 0);
        echo mysqli_query($con, "DELETE FROM places WHERE placeid=$placeid") ? "deleted" : "error:" . mysqli_error($con);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Manage Places</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { 
    background: linear-gradient(135deg,#f8f9fa,#e9f2fb); font-family:'Poppins',sans-serif; 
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
        <h2 class="text-primary">📍 Manage Places</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPlaceModal">➕ Add Place</button>
    </div>
    <input type="text" id="search" class="form-control mb-4 shadow-sm" placeholder="🔍 Search users...">
        <div id="placesTable"></div>
</div>
</div>

<!-- Add Modal -->
<?php // include 'modal_add_place.php'; ?>
<div class="modal fade" id="addPlaceModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-3">
            <form id="addPlaceForm" enctype="multipart/form-data">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-success">Add New Place</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input name="pname" class="form-control" placeholder="Place name" required>
                        </div>
                        <div class="col-md-6">
                            <input name="location" class="form-control" placeholder="Location (city)" required>
                        </div>
                        <div class="col-md-6">
                            <input name="state" class="form-control" placeholder="State" required>
                        </div>
                        <div class="col-md-6">
                            <?php
                            $catHtml = '<input name="category_id" class="form-control" placeholder="Category ID / Name">';
                            $catCheck = mysqli_query($con, "SHOW TABLES LIKE 'category'");
                            if ($catCheck && mysqli_num_rows($catCheck) > 0) {
                                $cats = mysqli_query($con, "SELECT category_id, category_name FROM category ORDER BY category_name ASC");
                                if ($cats && mysqli_num_rows($cats) > 0) {
                                    $catHtml = '<select name="category_id" id="add_category_id" class="form-select">';
                                    $catHtml .= '<option value="">Select Category</option>';
                                    while ($c = mysqli_fetch_assoc($cats)) {
                                        $catHtml .= '<option value="'.htmlspecialchars($c['category_id']).'">'.htmlspecialchars($c['category_name']).'</option>';
                                    }
                                    $catHtml .= '</select>';
                                }
                            }
                            echo $catHtml;
                            ?>
                        </div>

                        <div class="col-12">
                            <textarea name="description" rows="4" class="form-control" placeholder="Description"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Upload Image </label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success w-100">Add Place</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editPlaceModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-3">
            <form id="editPlaceForm" enctype="multipart/form-data">
                <input type="hidden" name="placeid" id="edit_placeid">
                <input type="hidden" name="existing_img" id="edit_existing_img">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-primary">Edit Place</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input name="pname" id="edit_pname" class="form-control" placeholder="Place name" required>
                        </div>
                        <div class="col-md-6">
                            <input name="location" id="edit_location" class="form-control" placeholder="Location (city)" required>
                        </div>
                        <div class="col-md-6">
                            <input name="state" id="edit_state" class="form-control" placeholder="State" required>
                        </div>
                        <div class="col-md-6">
                            <?php
                            $catHtml = '<input name="category_id" id="edit_category_id" class="form-control" placeholder="Category ID / Name">';
                            $catCheck = mysqli_query($con, "SHOW TABLES LIKE 'category'");
                            if ($catCheck && mysqli_num_rows($catCheck) > 0) {
                                $cats = mysqli_query($con, "SELECT category_id, category_name FROM category ORDER BY category_name ASC");
                                if ($cats && mysqli_num_rows($cats) > 0) {
                                    $catHtml = '<select name="category_id" id="edit_category_id" class="form-select">';
                                    $catHtml .= '<option value="">Select Category</option>';
                                    while ($c = mysqli_fetch_assoc($cats)) {
                                        $catHtml .= '<option value="'.htmlspecialchars($c['category_id']).'">'.htmlspecialchars($c['category_name']).'</option>';
                                    }
                                    $catHtml .= '</select>';
                                }
                            }
                            echo $catHtml;
                            ?>
                        </div>

                        <div class="col-12">
                            <textarea name="description" id="edit_description" rows="4" class="form-control" placeholder="Description"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Replace Image</label>
                            <input type="file" name="image" accept="image/*" class="form-control">
                             <div id="currentImagePreview" class="mt-2"></div>
                            <div class="form-text">If you don't upload, existing image/url will remain.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary w-100">Update Place</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function(){
    function loadPlaces(q=''){ $.post('',{action:'fetch',query:q},res=>$('#placesTable').html(res)); }
    loadPlaces();

    $('#search').on('keyup',()=>loadPlaces($('#search').val()));

    $('#addPlaceForm').on('submit',function(e){
        e.preventDefault();
        let fd=new FormData(this); fd.append('action','add');
        $.ajax({url:'',type:'POST',data:fd,contentType:false,processData:false,success:function(resp){
            if(resp==='success'){ Swal.fire('✅ Success','Place added','success'); $('#addPlaceModal').modal('hide'); $('#addPlaceForm')[0].reset(); loadPlaces();}
            else Swal.fire('❌ Error',resp,'error');
        }});
    });

    $(document).on('click','.editBtn',function(){
        $.post('',{action:'get',placeid:$(this).data('placeid')},function(data){
            let p=JSON.parse(data);
            $('#edit_placeid').val(p.placeid); $('#edit_pname').val(p.pname); $('#edit_description').val(p.description);
            $('#edit_location').val(p.location); $('#edit_state').val(p.state);
            $('#edit_existing_img').val(p.imgurl||''); $('#edit_imgurl').val(p.imgurl||'');
            $('#currentImagePreview').html(p.imgurl?'<img src="'+p.imgurl+'" style="max-height:120px;border-radius:6px;">':'<div class="text-muted">No image</div>');
            $('#edit_category_id').val(p.category_id).change(); // ✅ fix dropdown select
            $('#editPlaceModal').modal('show');
        });
    });

    $('#editPlaceForm').on('submit',function(e){
        e.preventDefault();
        let fd=new FormData(this); fd.append('action','update');
        $.ajax({url:'',type:'POST',data:fd,contentType:false,processData:false,success:function(resp){
            if(resp==='success'){ Swal.fire('✅ Success','Place updated','success'); $('#editPlaceModal').modal('hide'); loadPlaces();}
            else Swal.fire('❌ Error',resp,'error');
        }});
    });

    $(document).on('click','.deleteBtn',function(){
        let placeId=$(this).data('placeid');
        Swal.fire({title:'Are you sure?',icon:'warning',showCancelButton:true}).then(result=>{
            if(result.isConfirmed){
                $.post('',{action:'delete',placeid:placeId},function(resp){
                    if(resp==='deleted'){
                        Swal.fire('🗑 Deleted','Place removed','success').then(()=>loadPlaces()); // ✅ reload after alert closes
                    } else {
                        Swal.fire('❌ Error',resp,'error');
                    }
                });
            }
        });
    });
});
</script>
</body>
</html>
