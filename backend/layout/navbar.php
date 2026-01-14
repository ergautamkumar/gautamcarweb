      <!-- Top Navbar -->
      <div class="d-flex justify-content-end align-items-center top-navbar mb-4 position-relative">
        <div class="me-3">🔔</div>

       <div class="d-flex align-items-center position-relative">
  <!-- User Name -->
  <span class="me-2"><?php echo $_SESSION['user_firstname'] ?? 'User'; ?></span>

  <!-- User Avatar -->
  <div class="user-avatar rounded-circle bg-primary text-white d-flex justify-content-center align-items-center"
       id="userDropdown" style="cursor:pointer; width:40px; height:40px; transition: 0.3s;">
    <?php
      if(isset($_SESSION['user_firstname'])) {
          echo strtoupper($_SESSION['user_firstname'][0]);
      } else {
          echo '<i class="bi bi-person"></i>';
      }
    ?>
  </div>

  <!-- Dropdown Menu -->
  <div class="dropdown-menu shadow p-2" id="dropdownMenu" 
       style="display:none; position:absolute; right:0; top:50px; background:#1e3a8a; color:#fff; border-radius:5px; min-width:100px;">
    <a href="logout.php" style="color:white; text-decoration:none; display:block; padding:5px 10px;">Logout</a>
  </div>
</div>
      </div>

      <hr style="border-color:white;">
      <script>
function toggleDropdown(e) {
  e.preventDefault();
  const current = e.target.closest('.sidebar-dropdown');

  // Close all other dropdowns
  document.querySelectorAll('.sidebar-dropdown').forEach(item => {
    if (item !== current) item.classList.remove('open');
  });

  // Toggle current dropdown
  current.classList.toggle('open');
}

// User avatar dropdown
const avatar = document.getElementById('userDropdown');
const dropdown = document.getElementById('dropdownMenu');
avatar.addEventListener('click', () => {
  dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
});
document.addEventListener('click', function(event) {
  if (!avatar.contains(event.target) && !dropdown.contains(event.target)) {
    dropdown.style.display = 'none';
  }
});
</script>