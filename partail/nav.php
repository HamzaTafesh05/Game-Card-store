<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$BASE = ""; // since your URL is http://localhost:3000/...
?>
<nav>
  <div class="logo">
    <a href="<?= $BASE ?>/index.php">
      <img src="<?= $BASE ?>/assests/images/logo.png" alt="icon">
    </a>
  </div>

  <ul>
    <li><a href="<?= $BASE ?>../index.php">Home</a></li>
    <li><a href="<?= $BASE ?>../product.php">product</a></li>
    <li><a href="<?= $BASE ?>../categories.php">categories</a></li>
    <li><a href="<?= $BASE ?>../offers.php">offers</a></li>
    <li><a href="<?= $BASE ?>../contact.php">contact</a></li>
    <li><a href="<?= $BASE ?>../gallery.php">gallery</a></li>
    <li><a href="<?= $BASE ?>../about.php">about</a></li>

    <?php if (!isset($_SESSION["user_id"])): ?>
      <li><a href="<?= $BASE ?>../user_auth/login.php">Login</a></li>
      <li><a href="<?= $BASE ?>../user_auth/register.php">Register</a></li>
    <?php else: ?>
      <li><a href="<?= $BASE ?>../cart/cart.php">CART</a></li>
      <li><a href="<?= $BASE ?>../user_auth/user_dashboard.php">Dashboard</a></li>
      <li><a href="<?= $BASE ?>../user_auth/profile.php"><?= htmlspecialchars($_SESSION["username"]); ?></a></li>
      <li><a href="<?= $BASE ?>../user_auth/logout.php">Logout</a></li>
    <?php endif; ?>
  </ul>
</nav>
