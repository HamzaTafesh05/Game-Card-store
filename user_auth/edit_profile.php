<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newName = sanitize($_POST["username"] ?? "");
    $newPass = $_POST["password"] ?? "";

    if ($newName === "") $errors[] = "Username cannot be empty.";

    if (count($errors) === 0) {
        if ($newPass !== "") {
            if (strlen($newPass) < 6) {
                $errors[] = "New password must be at least 6 characters.";
            } else {
                $hashed = password_hash($newPass, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE Users SET uName = ?, uPass = ? WHERE uId = ?");
                $stmt->bind_param("ssi", $newName, $hashed, $_SESSION["user_id"]);
            }
        } else {
            $stmt = $conn->prepare("UPDATE Users SET uName = ? WHERE uId = ?");
            $stmt->bind_param("si", $newName, $_SESSION["user_id"]);
        }

        if (count($errors) === 0 && $stmt->execute()) {
            $_SESSION["username"] = $newName;
            $success = "Profile updated successfully.";
        } elseif (count($errors) === 0) {
            $errors[] = "Update failed.";
        }

        if (isset($stmt)) $stmt->close();
    }
}

$stmt2 = $conn->prepare("SELECT uName FROM Users WHERE uId = ?");
$stmt2->bind_param("i", $_SESSION["user_id"]);
$stmt2->execute();
$current = $stmt2->get_result()->fetch_assoc();
$stmt2->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>

  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/login.css">
</head>
<body>
<header><?php include "../partail/nav.php"; ?></header>

<section class="auth-container">
  <h2 class="auth-title">Edit Profile</h2>

  <?php if (!empty($errors)): ?>
    <div class="auth-error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo $e; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($success !== ""): ?>
    <div class="auth-success"><?php echo $success; ?></div>
  <?php endif; ?>

  <form class="auth-form" method="POST" action="">
    <label>Username</label>
    <input type="text" name="username" value="<?php echo sanitize($current["uName"]); ?>" required>

    <label>New Password (leave empty to keep old)</label>
    <input type="password" name="password">

    <button type="submit" class="auth-btn">Save Changes</button>
  </form>
</section>


</body>
</html>
