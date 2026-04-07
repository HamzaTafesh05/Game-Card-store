<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();

$recent = [];
$ordersTableExists = false;

// check if Orders table exists
$check = $conn->query("SHOW TABLES LIKE 'Orders'");
if ($check && $check->num_rows > 0) {
    $ordersTableExists = true;

    $stmt = $conn->prepare("SELECT oId, total, STATUS, oDate FROM Orders WHERE uId = ? ORDER BY oDate DESC LIMIT 5");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $recent[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>

  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/app.css">
</head>
<body>

<header><?php include "../partail/nav.php"; ?></header>

<section class="page-card">
  <h2 class="page-title">Welcome, <?php echo sanitize($_SESSION["username"]); ?> 👋</h2>
  <p class="page-subtitle">Role: <b><?php echo sanitize($_SESSION["role"]); ?></b></p>

  <div class="actions">
    <a class="action-btn" href="profile.php">My Profile</a>
    <a class="action-btn" href="../cart/my_order.php">My Order</a>
    <a class="action-btn" href="edit_profile.php">Edit Profile</a>
    <a class="action-btn secondary" href="logout.php">Logout</a>

    <?php if (function_exists('isAdmin') && isAdmin()): ?>
      <a class="action-btn admin" href="../Admin/admin_dash.php">Admin Panel</a>
    <?php endif; ?>
  </div>

  <h3 style="text-align:center;margin:10px 0 8px;">Recent Orders</h3>

  <?php if (!$ordersTableExists): ?>
    <p class="notice">
      Orders table is not created yet. (This is OK for now — your account system is working.)
    </p>

  <?php elseif (count($recent) === 0): ?>
    <p class="notice">No orders yet.</p>

  <?php else: ?>
    <div class="table-wrap">
      <table class="app-table">
        <tr>
          <th>Order ID</th>
          <th>Total</th>
          <th>Status</th>
          <th>Date</th>
        </tr>

        <?php for ($i=0; $i<count($recent); $i++): ?>
          <tr>
            <td><?php echo $recent[$i]["oId"]; ?></td>
            <td><?php echo $recent[$i]["total"]; ?></td>
            <td><?php echo $recent[$i]["STATUS"]; ?></td>
            <td><?php echo $recent[$i]["oDate"]; ?></td>
          </tr>
        <?php endfor; ?>
      </table>
    </div>
  <?php endif; ?>
</section>


</body>
</html>
