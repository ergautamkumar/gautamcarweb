<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "backend/index.php");
    exit();
}
include "../db.php";

/* =========================
   ADD HEADING
========================= */
if (isset($_POST['add_heading'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    mysqli_query($conn, "INSERT INTO headings (title) VALUES ('$title')");
    $_SESSION['alert'] = ['success','Heading Added Successfully'];
    header("Location: add-heading.php");
    exit();
}

/* =========================
   UPDATE HEADING
========================= */
if (isset($_POST['update_heading'])) {
    $id = $_POST['edit_id'];
    $title = mysqli_real_escape_string($conn, $_POST['edit_title']);
    mysqli_query($conn, "UPDATE headings SET title='$title' WHERE id=$id");
    $_SESSION['alert'] = ['success','Heading Updated Successfully'];
    header("Location: add-heading.php");
    exit();
}

/* =========================
   DELETE HEADING
========================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM headings WHERE id=$id");
    $_SESSION['alert'] = ['success','Heading Deleted Successfully'];
    header("Location: add-heading.php");
    exit();
}
?>
<?php include "../layout/header.php"; ?>
<div class="container-fluid">
<div class="row">

<?php include "../layout/sidebar.php"; ?>

<div class="col-md-10 p-4">
<?php include "../layout/navbar.php"; ?>

<div class="d-flex justify-content-between mb-3">
<h3>Manage Headings</h3>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addModal">
<i class="bi bi-plus-circle"></i> Add Heading
</button>
</div>

<div class="card">
<div class="card-body">
<table class="table table-bordered custom-table">
<thead>
<tr>
<th>#</th>
<th>Heading</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$data = mysqli_query($conn,"SELECT * FROM headings ORDER BY id DESC");
while($row=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['title'] ?></td>
<td><?= date("d M Y",strtotime($row['created_at'])) ?></td>
<td>
<button class="btn btn-warning btn-sm"
onclick="editHeading('<?= $row['id'] ?>','<?= htmlspecialchars($row['title']) ?>')">
<i class="bi bi-pencil"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteHeading(<?= $row['id'] ?>)">
<i class="bi bi-trash"></i>
</button>
</td>
</tr>
<?php } ?>

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<div class="modal-header">
<h5>Add Heading</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="post">
<div class="modal-body">
<input type="text" name="title" class="form-control dark-input" placeholder="Heading title" required>
</div>
<div class="modal-footer">
<button name="add_heading" class="btn btn-info">Save</button>
</div>
</form>
</div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<div class="modal-header">
<h5>Edit Heading</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form method="post">
<div class="modal-body">
<input type="hidden" name="edit_id" id="edit_id">
<input type="text" name="edit_title" id="edit_title" class="form-control dark-input" required>
</div>
<div class="modal-footer">
<button name="update_heading" class="btn btn-info">Update</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editHeading(id,title){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_title').value = title;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteHeading(id){
    Swal.fire({
        title:'Are you sure?',
        text:'This heading will be deleted',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#d33'
    }).then((result)=>{
        if(result.isConfirmed){
            window.location='add-heading.php?delete='+id;
        }
    });
}
</script>

<?php
/* =========================
   SWEET ALERT HANDLER
========================= */
if (isset($_SESSION['alert'])) {
    echo "<script>
        Swal.fire({
            icon: '{$_SESSION['alert'][0]}',
            title: '{$_SESSION['alert'][1]}'
        });
    </script>";
    unset($_SESSION['alert']);
}
?>

</body>
</html>
