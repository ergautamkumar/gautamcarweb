<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "backend/index.php");
    exit();
}
define('BASE_URL', 'http://localhost/unbundl-cardekho/');
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Categories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    
     <?php include "layout/sidebar.php";?>

    <!-- Main Content -->
    <div class="col-md-10 p-4">
    <?php include "layout/navbar.php";?>

      <!-- Analytics Cards -->
      <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
          <div class="card p-3 text-center">
            <h6>Save Products</h6>
            <h3>50.8K</h3>
            <span class="text-success">+28.4%</span>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="card p-3 text-center">
            <h6>Stock Products</h6>
            <h3>23.6K</h3>
            <span class="text-danger">-12.6%</span>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="card p-3 text-center">
            <h6>Sale Products</h6>
            <h3>756</h3>
            <span class="text-success">+3.1%</span>
          </div>
        </div>
        <div class="col-md-3 col-sm-6">
          <div class="card p-3 text-center">
            <h6>Average Revenue</h6>
            <h3>2.3K</h3>
            <span class="text-success">+11.3%</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
