<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "backend/index.php");
    exit();
}

include "../db.php";

/* =========================
   SLUG FUNCTION
========================= */
function createSlug($string){
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9]+/','-',$string);
    return trim($string,'-');
}

/* =========================
   ADD CATEGORY
========================= */
if (isset($_POST['add_category'])) {

    $heading_id = $_POST['heading_id'];
    $category   = mysqli_real_escape_string($conn, $_POST['category_name']);
    $slug       = createSlug($category);

    mysqli_query($conn,"INSERT INTO categories (heading_id, category_name, category_slug)
                        VALUES ('$heading_id','$category','$slug')");

    $_SESSION['alert'] = ['success','Category Added Successfully'];
    header("Location: add-category.php");
    exit();
}

/* =========================
   UPDATE CATEGORY
========================= */
if (isset($_POST['update_category'])) {

    $id         = $_POST['edit_id'];
    $heading_id = $_POST['edit_heading_id'];
    $category   = mysqli_real_escape_string($conn,$_POST['edit_category_name']);
    $slug       = createSlug($category);

    mysqli_query($conn,"UPDATE categories
                        SET heading_id='$heading_id',
                            category_name='$category',
                            category_slug='$slug'
                        WHERE id='$id'");

    $_SESSION['alert'] = ['success','Category Updated Successfully'];
    header("Location: add-category.php");
    exit();
}

/* =========================
   DELETE CATEGORY
========================= */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM categories WHERE id='$id'");
    $_SESSION['alert'] = ['success','Category Deleted Successfully'];
    header("Location: add-category.php");
    exit();
}

/* FETCH HEADINGS */
$headings = mysqli_query($conn,"SELECT * FROM headings ORDER BY title ASC");
?>

<?php include "../layout/header.php"; ?>

<div class="container-fluid">
<div class="row">

<?php include "../layout/sidebar.php"; ?>

<div class="col-md-10 p-4">
<?php include "../layout/navbar.php"; ?>

<div class="d-flex justify-content-between mb-3">
<h3>Manage Categories</h3>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addModal">
<i class="bi bi-plus-circle"></i> Add Category
</button>
</div>

<div class="card">
<div class="card-body">
<table class="table table-bordered custom-table">
<thead>
<tr>
<th>#</th>
<th>Heading</th>
<th>Category</th>
<th>Created</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$data = mysqli_query($conn,"
SELECT c.*, h.title AS heading
FROM categories c
JOIN headings h ON h.id=c.heading_id
ORDER BY c.id DESC
");

while($row=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['heading'] ?></td>
<td><?= $row['category_name'] ?></td>
<td><?= date("d M Y",strtotime($row['created_at'])) ?></td>
<td>

<button class="btn btn-warning btn-sm"
onclick="editCategory(
'<?= $row['id'] ?>',
'<?= $row['heading_id'] ?>',
'<?= htmlspecialchars($row['category_name']) ?>'
)">
<i class="bi bi-pencil"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteCategory(<?= $row['id'] ?>)">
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
<form method="post">
<div class="modal-header">
<h5>Add Category</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<select name="heading_id" class="form-select dark-input mb-3" required>
<option value="">Select Heading</option>
<?php
$h=mysqli_query($conn,"SELECT * FROM headings");
while($row=mysqli_fetch_assoc($h)){
echo "<option value='{$row['id']}'>{$row['title']}</option>";
}
?>
</select>

<input type="text" name="category_name"
class="form-control dark-input"
placeholder="Category Name" required>

<small class="text-muted">Slug auto-generate hoga</small>

</div>

<div class="modal-footer">
<button name="add_category" class="btn btn-info">Save</button>
</div>
</form>
</div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<form method="post">

<div class="modal-header">
<h5>Edit Category</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="edit_id" id="edit_id">

<select name="edit_heading_id" id="edit_heading_id"
class="form-select dark-input mb-3" required>
<?php
$h=mysqli_query($conn,"SELECT * FROM headings");
while($row=mysqli_fetch_assoc($h)){
echo "<option value='{$row['id']}'>{$row['title']}</option>";
}
?>
</select>

<input type="text" name="edit_category_name"
id="edit_category_name"
class="form-control dark-input" required>

<small class="text-muted">Slug auto update hoga</small>

</div>

<div class="modal-footer">
<button name="update_category" class="btn btn-info">Update</button>
</div>

</form>
</div>
</div>
</div>

<script>
function editCategory(id,heading,category){
    edit_id.value=id;
    edit_heading_id.value=heading;
    edit_category_name.value=category;
    new bootstrap.Modal(editModal).show();
}

function deleteCategory(id){
    Swal.fire({
        title:'Delete?',
        text:'Category will be removed',
        icon:'warning',
        showCancelButton:true
    }).then((res)=>{
        if(res.isConfirmed){
            window.location='add-category.php?delete='+id;
        }
    });
}
</script>

<?php
if(isset($_SESSION['alert'])){
echo "<script>
Swal.fire({
icon:'{$_SESSION['alert'][0]}',
title:'{$_SESSION['alert'][1]}'
});
</script>";
unset($_SESSION['alert']);
}
?>

</body>
</html>
