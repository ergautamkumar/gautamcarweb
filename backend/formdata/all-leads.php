<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "backend/index.php");
    exit();
}
include "../db.php";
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
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Cars Types</th>
<th>Date</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$data = mysqli_query($conn,"SELECT * FROM car_leads ORDER BY id DESC");
while($row=mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['car_types'] ?></td>
<td><?= date("d M Y",strtotime($row['created_at'])) ?></td>
</tr>
<?php } ?>

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>
</body>
</html>
