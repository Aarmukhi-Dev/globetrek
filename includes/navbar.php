<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container site-container">
        <!-- Logo -->
        <a href="index.php" class="navbar-brand">
            <img src="images/logo.png" alt="Logo">
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="packages.php">
                        Packages
                    </a>
                </li>

             <div class="nav-dropdown" id="dropdown">
  <div class="nav-dropdown-toggle" id="toggle" onclick="toggleDropdown()">
    Travel Plan ▾
  </div>
  <div class="dropdown-menu" id="menu" style="display:none;">
    <div class="dropdown-item">Accommodation</div>
    <div class="dropdown-item">Transportation</div>
    <div class="dropdown-item">Travel Guides</div>
    <div class="dropdown-item">Contact Agency</div>
  </div>
</div>

                <li class="nav-item">
                    <a class="nav-link" href="about.php">
                        About Us
                    </a>
                </li>

<li class="nav-item dropdown">

<!-- Staff Dropdown -->
<div class="nav-dropdown" id="staff-dropdown">
  <div class="nav-dropdown-toggle" id="staff-toggle" onclick="toggleStaff()">
    Staff ▾
  </div>
  <div class="dropdown-menu" id="staff-menu" style="display:none;">
    <div class="dropdown-item">Login</div>
  </div>
</div>

            <!-- Login Button -->
            <li class="nav-item">
            <a href="register.php" class="btn custom-btn">
                Register
            </a>
            </li>
        </div>
    </div>

    <script>
        function toggleDropdown() {
  const menu = document.getElementById('menu');
  const toggle = document.getElementById('toggle');
  const isOpen = menu.style.display === 'block';
  menu.style.display = isOpen ? 'none' : 'block';
  toggle.classList.toggle('open', !isOpen);
}

// Close when clicking outside
document.addEventListener('click', function(e) {
  if (!document.getElementById('dropdown').contains(e.target)) {
    document.getElementById('menu').style.display = 'none';
    document.getElementById('toggle').classList.remove('open');
  }
});

function toggleStaff() {
  const menu = document.getElementById('staff-menu');
  const toggle = document.getElementById('staff-toggle');
  const isOpen = menu.style.display === 'block';
  menu.style.display = isOpen ? 'none' : 'block';
  toggle.classList.toggle('open', !isOpen);
}

// Close when clicking outside (update existing listener)
document.addEventListener('click', function(e) {
  if (!document.getElementById('dropdown').contains(e.target)) {
    document.getElementById('menu').style.display = 'none';
    document.getElementById('toggle').classList.remove('open');
  }
  if (!document.getElementById('staff-dropdown').contains(e.target)) {
    document.getElementById('staff-menu').style.display = 'none';
    document.getElementById('staff-toggle').classList.remove('open');
  }
});
    </script>
</nav>
