
<!-- Navbar -->
<nav class="nav-clean">
  <div class="nav-inner">
    <div class="logo">
      <span class="logo-icon">🌐</span>
      MUN Club
    </div>

    <div class="nav-divider"></div>

    <div class="nav-links">
      <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
      <a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a>
      <a href="index.php#committees">Committees</a>
      <a href="register.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : ''; ?>">Register</a>
      <a href="contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a>
    </div>
  </div>
</nav>