<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "backend/index.php");
    exit();
}
include "../db.php";

/* =========================
   ADD BANNER
========================= */
if (isset($_POST['add_banner'])) {

    if (!empty($_FILES['image']['name'])) {

        $imgName = time().'_'.$_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmpName, "uploads/".$imgName);

        mysqli_query($conn, "INSERT INTO banner (image) VALUES ('$imgName')");
        $_SESSION['alert'] = ['success','Banner Uploaded Successfully'];
    }

    header("Location: add-banner.php");
    exit();
}

/* =========================
   UPDATE BANNER
========================= */
if (isset($_POST['update_banner'])) {

    $id = $_POST['edit_id'];

    if (!empty($_FILES['edit_image']['name'])) {

        $old = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM banner WHERE id=$id"));
        if(file_exists("uploads/".$old['image'])){
            unlink("uploads/".$old['image']);
        }

        $imgName = time().'_'.$_FILES['edit_image']['name'];
        $tmpName = $_FILES['edit_image']['tmp_name'];
        move_uploaded_file($tmpName,"uploads/".$imgName);

        mysqli_query($conn,"UPDATE banner SET image='$imgName' WHERE id=$id");
    }

    $_SESSION['alert'] = ['success','Banner Updated Successfully'];
    header("Location: add-banner.php");
    exit();
}

/* =========================
   DELETE BANNER
========================= */
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];
    $old = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM banner WHERE id=$id"));

    if(file_exists("uploads/".$old['image'])){
        unlink("uploads/".$old['image']);
    }

    mysqli_query($conn,"DELETE FROM banner WHERE id=$id");
    $_SESSION['alert'] = ['success','Banner Deleted Successfully'];
    header("Location: add-banner.php");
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
<h3>Manage Home Page Banner</h3>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addModal">
<i class="bi bi-plus-circle"></i> Add Banner
</button>
</div>

<div class="card">
<div class="card-body">
<table class="table table-bordered custom-table text-center">
<thead>
<tr>
<th>#</th>
<th>Banner Image</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$data = mysqli_query($conn,"SELECT * FROM banner ORDER BY id DESC");
while($row=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $i++ ?></td>

<td>
<img src="uploads/<?= $row['image'] ?>" width="150" class="rounded">
</td>

<td><?= date("d M Y",strtotime($row['created_at'])) ?></td>

<td>
<button class="btn btn-warning btn-sm"
onclick="editBanner(<?= $row['id'] ?>)">
<i class="bi bi-pencil"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteBanner(<?= $row['id'] ?>)">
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
<h5>Add Banner</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<form method="post" enctype="multipart/form-data">
<div class="modal-body">
<input type="file" name="image" class="form-control dark-input" required>
</div>
<div class="modal-footer">
<button name="add_banner" class="btn btn-info">Upload</button>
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
<h5>Edit Banner</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<form method="post" enctype="multipart/form-data">
<div class="modal-body">
<input type="hidden" name="edit_id" id="edit_id">
<input type="file" name="edit_image" class="form-control dark-input" required>
</div>
<div class="modal-footer">
<button name="update_banner" class="btn btn-info">Update</button>
</div>
</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editBanner(id){
    document.getElementById('edit_id').value = id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteBanner(id){
    Swal.fire({
        title:'Are you sure?',
        text:'This banner will be deleted',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#d33'
    }).then((result)=>{
        if(result.isConfirmed){
            window.location='add-banner.php?delete='+id;
        }
    });
}
</script>

<?php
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
