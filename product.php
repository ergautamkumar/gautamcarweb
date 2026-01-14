<?php
include "backend/db.php";
$headings = mysqli_query($conn,"SELECT * FROM headings");
$bannerQ = mysqli_query($conn,"SELECT * FROM banner LIMIT 1");
$banner  = mysqli_fetch_assoc($bannerQ);
$slug = $_GET['slug'] ?? '';

if(empty($slug)){
  header("Location: index.php");
  exit;
}

/* ================= FETCH PRODUCT ================= */
$sql = "
SELECT 
  p.*,
  s.subcategory_name,
  s.subcategory_slug,
  c.category_name
FROM products p
JOIN subcategories s ON s.id = p.subcategory_id
JOIN categories c ON c.id = p.category_id
WHERE s.subcategory_slug = '$slug'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
  echo "<h3 class='text-center mt-5'>Product not found</h3>";
  exit;
}

$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['subcategory_name']) ?> | CarDekho</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">

    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>">CarDekho</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="menu">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="<?= BASE_URL ?>">HOME</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">ABOUT US</a>
        </li>
        <?php while($h = mysqli_fetch_assoc($headings)) { ?>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <?= htmlspecialchars($h['title']) ?>
          </a>

          <ul class="dropdown-menu">

            <?php
            $cats = mysqli_query($conn,"
              SELECT * FROM categories 
              WHERE heading_id='{$h['id']}'
            ");
            ?>

            <?php while($c = mysqli_fetch_assoc($cats)) { ?>

            <li class="dropdown-submenu">
              <a class="dropdown-item dropdown-toggle" href="#">
                <?= htmlspecialchars($c['category_name']) ?>
              </a>

              <ul class="dropdown-menu">

                <?php
                $subs = mysqli_query($conn,"
                  SELECT * FROM subcategories 
                  WHERE category_id='{$c['id']}'
                ");
                ?>

                <?php if(mysqli_num_rows($subs) > 0){ ?>
                  <?php while($s = mysqli_fetch_assoc($subs)) { ?>
                  <li>
                    <!-- ✅ ONLY SUBCATEGORY SLUG -->
                    <a class="dropdown-item" 
   href="<?= BASE_URL ?>product.php?slug=<?= $s['subcategory_slug'] ?>">
  <?= htmlspecialchars($s['subcategory_name']) ?>
</a>
                  </li>
                  <?php } ?>
                <?php } else { ?>
                  <li><span class="dropdown-item text-muted">No Subcategory</span></li>
                <?php } ?>

              </ul>
            </li>

            <?php } ?>

          </ul>
        </li>

        <?php } ?>

      </ul>
    </div>
  </div>
</nav>
<div class="container my-5">
  <div class="row align-items-start">

    <!-- LEFT IMAGE SECTION -->
    <div class="col-md-6">
      <div class="car-image-box position-relative">
        <img src="backend/product/uploads/<?= htmlspecialchars($product['image']) ?>"
             class="img-fluid rounded">
      </div>
    </div>

    <!-- RIGHT DETAILS SECTION -->
    <div class="col-md-6">
      <h2 class="fw-bold"><?= htmlspecialchars($product['subcategory_name']) ?></h2>

      <div class="d-flex align-items-center gap-2 mb-2">
        <span class="rating">4.6 ★</span>
        <span class="text-muted">14 Reviews</span>
        <button class="btn btn-sm btn-outline-primary">Rate & Win ₹1000</button>
      </div>

      <p class="text-muted">
        The Mahindra XUV 7XO is launched in India at an introductory price of Rs 13.66 lakh (ex-showroom)...
        <a href="#">more</a>
      </p>

      <h4 class="price">₹ 13.66 - 24.92 Lakh*</h4>
      <p class="text-muted">
        Ex-Showroom Price in <a href="#">New Delhi ✎</a>
      </p>

      <button class="btn btn-orange btn-lg mt-2">View January Offers</button>

      <div class="mt-3 text-success">
        ⏳ Hurry up to lock festive offers!
      </div>
    </div>

  </div>
</div>

<!-- ================= MOST SEARCHED ================= -->
<section class="car-section">
<div class="container">
<h3 class="fw-bold mb-3">The most searched cars</h3>
<?php
$categories = mysqli_query($conn,"SELECT * FROM categories ORDER BY category_name DESC");
?>

<ul class="nav car-tabs mb-4">
<?php 
$first = true;
while($cat = mysqli_fetch_assoc($categories)){ ?>
  <li class="nav-item">
    <a class="nav-link <?= $first?'active':'' ?>"
       onclick="loadCars(<?= $cat['id'] ?>,this)">
       <?= htmlspecialchars($cat['category_name']) ?>
    </a>
  </li>
<?php $first=false; } ?>
</ul>

<div class="car-grid" id="carGrid"></div>
</div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
<div class="container">
<div class="row">
  <div class="col-md-4">
    <h5 class="text-white">CarDekho</h5>
    <p>India's trusted car portal</p>
  </div>
  <div class="col-md-4">
    <h6 class="text-white">Quick Links</h6>
    <a href="#">New Cars</a><br>
    <a href="#">Used Cars</a><br>
    <a href="#">Reviews</a>
  </div>
  <div class="col-md-4">
    <h6 class="text-white">Contact</h6>
    <p>Email: support@cardekho.com</p>
  </div>
</div>
</div>
</footer>

<!-- ================= JS ================= -->
<script>
function loadCars(categoryId, el){
  document.querySelectorAll('.car-tabs .nav-link')
    .forEach(t => t.classList.remove('active'));
  el.classList.add('active');

  fetch('get-products.php?category_id=' + categoryId)
  .then(res => res.json())
  .then(data => {
    let html = '';

    if(data.length === 0){
      html = `<p class="text-muted">No cars found</p>`;
    }else{
      data.forEach(p => {
  html += `
    <div class="car-card">
      <span class="launch-badge">${p.category_name}</span>

      <a href="product.php?slug=${encodeURIComponent(p.subcategory_slug)}">
        <img src="backend/product/uploads/${p.image}" 
             alt="${p.subcategory_name}">
      </a>

      <h5>${p.subcategory_name}</h5>
      <p>${p.description.substring(0,80)}...</p>

      <a href="product.php?slug=${encodeURIComponent(p.subcategory_slug)}"
         class="btn btn-outline-orange">
        View Offers
      </a>
    </div>
  `;
});

    }

    document.getElementById('carGrid').innerHTML = html;
  });
}

// auto load first tab
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelector('.car-tabs .nav-link.active').click();
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
