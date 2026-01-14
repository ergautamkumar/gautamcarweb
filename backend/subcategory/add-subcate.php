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
    $string = preg_replace('/[^a-z0-9]+/', '-', $string);
    return trim($string, '-');
}

/* =========================
   ADD SUBCATEGORY
========================= */
if (isset($_POST['add_subcategory'])) {

    $heading_id  = (int)$_POST['heading_id'];
    $category_id = (int)$_POST['category_id'];
    $name        = mysqli_real_escape_string($conn, $_POST['subcategory_name']);
    $slug        = createSlug($name);

    mysqli_query($conn,"INSERT INTO subcategories
        (heading_id, category_id, subcategory_name, subcategory_slug)
        VALUES ('$heading_id','$category_id','$name','$slug')");

    $_SESSION['alert'] = ['success','Subcategory Added Successfully'];
    header("Location: add-subcate.php");
    exit();
}

/* =========================
   UPDATE SUBCATEGORY
========================= */
if (isset($_POST['update_subcategory'])) {

    $id       = (int)$_POST['edit_id'];
    $heading  = (int)$_POST['edit_heading_id'];
    $category = (int)$_POST['edit_category_id'];
    $name     = mysqli_real_escape_string($conn,$_POST['edit_subcategory_name']);
    $slug     = createSlug($name);

    mysqli_query($conn,"UPDATE subcategories SET
        heading_id='$heading',
        category_id='$category',
        subcategory_name='$name',
        subcategory_slug='$slug'
        WHERE id='$id'");

    $_SESSION['alert'] = ['success','Subcategory Updated Successfully'];
    header("Location: add-subcate.php");
    exit();
}

/* =========================
   DELETE SUBCATEGORY
========================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM subcategories WHERE id='$id'");
    $_SESSION['alert'] = ['success','Subcategory Deleted'];
    header("Location: add-subcate.php");
    exit();
}

/* =========================
   FETCH HEADINGS
========================= */
$headings = mysqli_query($conn,"SELECT * FROM headings ORDER BY title ASC");
?>
<?php include "../layout/header.php"; ?>

<div class="container-fluid">
<div class="row">

<?php include "../layout/sidebar.php"; ?>

<div class="col-md-10 p-4">
<?php include "../layout/navbar.php"; ?>

<div class="d-flex justify-content-between mb-3">
<h3>Manage Subcategories</h3>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addModal">
<i class="bi bi-plus-circle"></i> Add Subcategory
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
<th>Subcategory</th>
<th>Created</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$q=mysqli_query($conn,"
SELECT s.*, h.title AS heading, c.category_name
FROM subcategories s
JOIN headings h ON h.id=s.heading_id
JOIN categories c ON c.id=s.category_id
ORDER BY s.id DESC
");

while($row=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['heading']) ?></td>
<td><?= htmlspecialchars($row['category_name']) ?></td>
<td><?= htmlspecialchars($row['subcategory_name']) ?></td>
<td><?= date('d M Y',strtotime($row['created_at'])) ?></td>
<td>

<button class="btn btn-warning btn-sm"
onclick="editSub(
<?= $row['id'] ?>,
<?= $row['heading_id'] ?>,
<?= $row['category_id'] ?>,
'<?= htmlspecialchars($row['subcategory_name'],ENT_QUOTES) ?>'
)">
<i class="bi bi-pencil"></i>
</button>

<button class="btn btn-danger btn-sm"
onclick="deleteSub(<?= $row['id'] ?>)">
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
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<form method="post">

<div class="modal-header">
<h5>Add Subcategory</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<select name="heading_id" id="heading" class="form-select dark-input mb-2" required>
<option value="">Select Heading</option>
<?php while($h=mysqli_fetch_assoc($headings)){ ?>
<option value="<?= $h['id'] ?>"><?= $h['title'] ?></option>
<?php } ?>
</select>

<select name="category_id" id="category" class="form-select dark-input mb-2" required>
<option value="">Select Category</option>
</select>

<input type="text" name="subcategory_name"
class="form-control dark-input"
placeholder="Subcategory Name" required>

<small class="text-muted">Slug auto generate hoga</small>

</div>

<div class="modal-footer">
<button name="add_subcategory" class="btn btn-info">Save</button>
</div>

</form>
</div>
</div>
</div>
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content bg-dark text-white">
<form method="post">

<div class="modal-header">
<h5>Edit Subcategory</h5>
<button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="edit_id" id="edit_id">

<select name="edit_heading_id" id="edit_heading"
class="form-select dark-input mb-2" required></select>

<select name="edit_category_id" id="edit_category"
class="form-select dark-input mb-2" required></select>

<input type="text" name="edit_subcategory_name"
id="edit_subcategory_name"
class="form-control dark-input" required>

<small class="text-muted">Slug auto update hoga</small>

</div>

<div class="modal-footer">
<button name="update_subcategory" class="btn btn-info">Update</button>
</div>

</form>
</div>
</div>
</div>
<script>
// ================= FETCH CATEGORIES =================
function fetchCategories(headingId, target, selected=null){
    if(!headingId) return;

    fetch('get-categories.php?heading_id='+headingId)
    .then(res=>res.json())
    .then(data=>{
        let opt='<option value="">Select Category</option>';
        data.forEach(c=>{
            opt+=`<option value="${c.id}">${c.category_name}</option>`;
        });
        target.innerHTML=opt;
        if(selected) target.value=selected;
    });
}

// ADD MODAL
document.getElementById('heading').addEventListener('change',function(){
    fetchCategories(this.value, document.getElementById('category'));
});

// EDIT MODAL
const editModal=new bootstrap.Modal(document.getElementById('editModal'));

function editSub(id, headingId, categoryId, name){
    edit_id.value=id;
    edit_subcategory_name.value=name;

    // clone heading options
    edit_heading.innerHTML = document.getElementById('heading').innerHTML;
    edit_heading.value = headingId;

    fetchCategories(headingId, edit_category, categoryId);

    editModal.show();
}

// DELETE
function deleteSub(id){
    Swal.fire({
        title:'Delete?',
        text:'Subcategory will be removed',
        icon:'warning',
        showCancelButton:true
    }).then(res=>{
        if(res.isConfirmed){
            window.location='add-subcate.php?delete='+id;
        }
    });
}
</script>
