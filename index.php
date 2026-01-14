<?php
include_once 'backend/db.php';
$headings = mysqli_query($conn,"SELECT * FROM headings");
$bannerQ = mysqli_query($conn,"SELECT * FROM banner LIMIT 1");
$banner  = mysqli_fetch_assoc($bannerQ);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>CarDekho UI</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
.dropdown-submenu{position:relative;}
.dropdown-submenu>.dropdown-menu{
  top:0;left:100%;margin-left:.1rem;
}
.dropdown-submenu:hover>.dropdown-menu{display:block;}
</style>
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

<!-- ================= HERO ================= -->
<section class="hero-section"
  style="background-image:url('backend/banner/uploads/<?= $banner['image'] ?>')">

  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT FORM -->
      <div class="col-lg-4 col-md-5">
        <div class="search-card">
          <h4 class="fw-bold mb-3">Find your right car</h4>
           <form action="save-lead.php" method="post">
  <input type="text" name="name" class="form-control mb-2" placeholder="Enter your name" required>
  <input type="text" name="phone" class="form-control mb-2" placeholder="Enter your Phone" required>
  <input type="email" name="email" class="form-control mb-2" placeholder="Enter your Email" required>
  <div class="mb-3">
    <label class="me-2">
      <input type="checkbox" name="car_type[]" value="Hatchback"> Hatchback
    </label>
    <label class="me-2">
      <input type="checkbox" name="car_type[]" value="Sedan"> Sedan
    </label>
    <label>
      <input type="checkbox" name="car_type[]" value="SUV"> SUV
    </label>
  </div>
  <textarea name="address" class="form-control mb-3" rows="3"
    placeholder="Enter your address"></textarea>
  <button type="submit" name="submit" class="btn btn-orange w-100">
    Search
  </button>
</form>
        </div>
      </div>
      <!-- RIGHT CONTENT -->
      <div class="col-lg-8 col-md-7 text-white banner-content">
        <span class="badge bg-warning text-dark mb-2">LAUNCHED</span>
        <h1 class="fw-bold">Tata Harrier & Safari Petrol</h1>
        <p>Slightly Improved With A New Heart</p>
        <button class="btn btn-light">Know More</button>
      </div>

    </div>
  </div>
</section>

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
