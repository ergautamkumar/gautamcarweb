<div class="col-md-2 sidebar">
  <h4 class="text-center mb-4">Cardekho Admin</h4>

  <a href="<?= BASE_URL ?>backend/dashboard.php" class="active">Dashboard</a>

  <!-- Heading -->
  <div class="sidebar-dropdown">
    <a onclick="toggleDropdown(event)">
      Heading <span class="arrow">▾</span>
    </a>
    <div class="dropdown-menu-custom">
      <a href="<?= BASE_URL ?>backend/heading/add-heading.php">Add Heading</a>
    </div>
  </div>

  <!-- Category -->
  <div class="sidebar-dropdown">
    <a onclick="toggleDropdown(event)">
      Category <span class="arrow">▾</span>
    </a>
    <div class="dropdown-menu-custom">
      <a href="<?= BASE_URL ?>backend/category/add-category.php">Add Category</a>
    </div>
  </div>

  <!-- Sub Category -->
  <div class="sidebar-dropdown">
    <a onclick="toggleDropdown(event)">
      Sub Category <span class="arrow">▾</span>
    </a>
    <div class="dropdown-menu-custom">
      <a href="<?= BASE_URL ?>backend/subcategory/add-subcate.php">Add Sub Category</a>
    </div>
  </div>

  <!-- Banner -->
  <div class="sidebar-dropdown">
    <a onclick="toggleDropdown(event)">
      Banner <span class="arrow">▾</span>
    </a>
    <div class="dropdown-menu-custom">
      <a href="<?= BASE_URL ?>backend/banner/add-banner.php">Add Banner</a>
    </div>
  </div>
    <!-- Team Leads -->
  <div class="sidebar-dropdown">
    <a onclick="toggleDropdown(event)">
      Car Leads <span class="arrow">▾</span>
    </a>
    <div class="dropdown-menu-custom">
      <a href="<?= BASE_URL ?>backend/formdata/all-leads.php">All Leads</a>
    </div>
  </div>

  <!-- Product -->
  <div class="sidebar-dropdown">
    <a onclick="toggleDropdown(event)">
      Product <span class="arrow">▾</span>
    </a>
    <div class="dropdown-menu-custom">
      <a href="<?= BASE_URL ?>backend/product/add-product.php">Add Product</a>
      <a href="<?= BASE_URL ?>backend/product/all-product.php">All Products</a>
    </div>
  </div>
</div>

