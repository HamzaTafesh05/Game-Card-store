<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();

$stmt = $conn->prepare("SELECT uId, uName, role, created_at FROM Users WHERE uId = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile</title>

  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/app.css">
</head>
<body>

<header><?php include "../partail/nav.php"; ?></header>

<section class="page-card" style="max-width:700px;">
  <h2 class="page-title">My Profile</h2>

  <div class="table-wrap">
    <table class="app-table" style="min-width:unset;">
      <tr><th>User ID</th><td><?php echo $user["uId"]; ?></td></tr>
      <tr><th>Username</th><td><?php echo sanitize($user["uName"]); ?></td></tr>
      <tr><th>Role</th><td><?php echo sanitize($user["role"]); ?></td></tr>
      <tr><th>Created At</th><td><?php echo $user["created_at"]; ?></td></tr>
    </table>
  </div>

  <div class="actions">
    <a href="edit_profile.php" class="action-btn">Edit Profile</a>
    <a href="logout.php" class="action-btn secondary">Logout</a>
  </div>
</section>


</body>
</html>
