<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "backend/index.php");
    exit();
}
include "../db.php";

/* =========================
   ADD PRODUCT
========================= */
if(isset($_POST['add_product'])){

    $heading_id     = (int)$_POST['heading_id'];
    $category_id    = (int)$_POST['category_id'];
    $subcategory_id = (int)$_POST['subcategory_id'];
    $description    = mysqli_real_escape_string($conn,$_POST['description']);

    $imgName = '';
    if(!empty($_FILES['image']['name'])){
        $imgName = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$imgName);
    }

    mysqli_query($conn,"INSERT INTO products 
    (heading_id, category_id, subcategory_id, description, image) 
    VALUES ('$heading_id','$category_id','$subcategory_id','$description','$imgName')");

    $_SESSION['alert'] = ['success','Product Added Successfully'];
    header("Location: add-product.php");
    header("Location: " . BASE_URL . "backend/product/add-product.php");

    exit();
}
/* =========================
   UPDATE PRODUCT
========================= */
if(isset($_POST['update_product'])){
    $id             = (int)$_POST['product_id'];
    $heading_id     = (int)$_POST['heading_id'];
    $category_id    = (int)$_POST['category_id'];
    $subcategory_id = (int)$_POST['subcategory_id'];
    $description    = mysqli_real_escape_string($conn,$_POST['description']);

    $img_sql = "";
    if(!empty($_FILES['image']['name'])){
        $old = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM products WHERE id=$id"));
        if($old && file_exists("uploads/".$old['image'])){
            unlink("uploads/".$old['image']);
        }
        $imgName = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$imgName);
        $img_sql = ", image='$imgName'";
    }

    mysqli_query($conn,"UPDATE products SET 
        heading_id='$heading_id',
        category_id='$category_id',
        subcategory_id='$subcategory_id',
        description='$description'
        $img_sql
        WHERE id=$id
    ");

    $_SESSION['alert'] = ['success','Product Updated Successfully'];
    header("Location: add-product.php");
    exit();
}

/* =========================
   DELETE PRODUCT
========================= */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $old = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM products WHERE id=$id"));
    if($old && file_exists("uploads/".$old['image'])){
        unlink("uploads/".$old['image']);
    }
    mysqli_query($conn,"DELETE FROM products WHERE id=$id");
    $_SESSION['alert'] = ['success','Product Deleted'];
    header("Location: add-product.php");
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
<h3>Manage Products</h3>
<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addModal">
<i class="bi bi-plus-circle"></i> Add Product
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
<th>Image</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$q=mysqli_query($conn,"
SELECT p.*, h.title, c.category_name, s.subcategory_name
FROM products p
JOIN headings h ON h.id=p.heading_id
JOIN categories c ON c.id=p.category_id
JOIN subcategories s ON s.id=p.subcategory_id
ORDER BY p.id DESC
");
while($row=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $i++ ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['category_name']) ?></td>
<td><?= htmlspecialchars($row['subcategory_name']) ?></td>
<td><img src="uploads/<?= $row['image'] ?>" width="80"></td>
<td><?= date("d M Y",strtotime($row['created_at'])) ?></td>
<td>
<button class="btn btn-warning btn-sm edit-btn" 
data-id="<?= $row['id'] ?>"
data-heading="<?= $row['heading_id'] ?>"
data-category="<?= $row['category_id'] ?>"
data-subcategory="<?= $row['subcategory_id'] ?>"
data-description="<?= htmlspecialchars($row['description']) ?>"
data-bs-toggle="modal" data-bs-target="#editModal">
<i class="bi bi-pencil"></i>
</button>
<button class="btn btn-danger btn-sm" onclick="deleteProduct(<?= $row['id'] ?>)">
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

<!-- ADD PRODUCT MODAL -->
<div class="modal fade" id="addModal">
<div class="modal-dialog modal-lg">
<div class="modal-content bg-dark text-white">
<form method="post" enctype="multipart/form-data">
<div class="modal-header">
<h5>Add Product</h5>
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

<select name="subcategory_id" id="subcategory" class="form-select dark-input mb-2" required>
<option value="">Select Subcategory</option>
</select>
 <textarea name="description" class="form-select dark-input mb-2" rows="3" placeholder="Enter your address"></textarea>
<input type="file" name="image" class="form-control dark-input mt-3" required>

</div>

<div class="modal-footer">
<button name="add_product" class="btn btn-info">Save Product</button>
</div>
</form>
</div>
</div>
</div>

<!-- ================= EDIT PRODUCT MODAL ================= -->
<div class="modal fade" id="editModal">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<form method="post" enctype="multipart/form-data">
<div class="modal-header">
<h5>Edit Product</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<input type="hidden" name="product_id" id="edit_product_id">

<select name="heading_id" id="edit_heading" class="form-select mb-2" required>
<option value="">Select Heading</option>
<?php mysqli_data_seek($headings,0); while($h=mysqli_fetch_assoc($headings)){ ?>
<option value="<?= $h['id'] ?>"><?= $h['title'] ?></option>
<?php } ?>
</select>

<select name="category_id" id="edit_category" class="form-select mb-2" required>
<option value="">Select Category</option>
</select>

<select name="subcategory_id" id="edit_subcategory" class="form-select mb-2" required>
<option value="">Select Subcategory</option>
</select>

<textarea name="description" id="edit_description" class="form-control mb-3"></textarea>

<input type="file" name="image" class="form-control mt-2">

</div>
<div class="modal-footer">
<button name="update_product" class="btn btn-warning">Update Product</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ================= FETCH CATEGORY =================
document.getElementById('heading').addEventListener('change',function(){
    let headingId = this.value;

    document.getElementById('category').innerHTML =
        '<option value="">Loading...</option>';
    document.getElementById('subcategory').innerHTML =
        '<option value="">Select Subcategory</option>';

    if(!headingId) return;

    fetch('get-categories.php?heading_id=' + headingId)
    .then(res => res.json())
    .then(data => {
        let opt = '<option value="">Select Category</option>';
        data.forEach(c => {
            opt += `<option value="${c.id}">${c.category_name}</option>`;
        });
        document.getElementById('category').innerHTML = opt;
    });
});

// ================= FETCH SUBCATEGORY =================
document.getElementById('category').addEventListener('change',function(){
    let categoryId = this.value;

    document.getElementById('subcategory').innerHTML =
        '<option value="">Loading...</option>';

    if(!categoryId) return;

    fetch('get-subcategories.php?category_id=' + categoryId)
    .then(res => res.json())
    .then(data => {
        let opt = '<option value="">Select Subcategory</option>';
        data.forEach(s => {
            opt += `<option value="${s.id}">${s.subcategory_name}</option>`;
        });
        document.getElementById('subcategory').innerHTML = opt;
    });
});
// ========== EDIT BUTTON ==========
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        let id = this.dataset.id;
        let heading = this.dataset.heading;
        let category = this.dataset.category;
        let subcategory = this.dataset.subcategory;
        let description = this.dataset.description;

        // Set values in modal
        document.getElementById('edit_product_id').value = id;
        document.getElementById('edit_heading').value = heading;

        // Fetch categories for this heading
        fetch('get-categories.php?heading_id=' + heading)
        .then(res => res.json())
        .then(data => {
            let opt = '<option value="">Select Category</option>';
            data.forEach(c => {
                opt += `<option value="${c.id}" ${c.id == category ? 'selected' : ''}>${c.category_name}</option>`;
            });
            document.getElementById('edit_category').innerHTML = opt;

            // Fetch subcategories for selected category
            fetch('get-subcategories.php?category_id=' + category)
            .then(res => res.json())
            .then(data => {
                let optSub = '<option value="">Select Subcategory</option>';
                data.forEach(s => {
                    optSub += `<option value="${s.id}" ${s.id == subcategory ? 'selected' : ''}>${s.subcategory_name}</option>`;
                });
                document.getElementById('edit_subcategory').innerHTML = optSub;

                // ✅ Set textarea value (no CKEditor)
                document.getElementById('edit_description').value = description;
            });
        });
    });
});

function deleteProduct(id){
Swal.fire({
title:'Are you sure?',
icon:'warning',
showCancelButton:true,
confirmButtonColor:'#d33'
}).then(r=>{
if(r.isConfirmed){
window.location='add-product.php?delete='+id;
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
