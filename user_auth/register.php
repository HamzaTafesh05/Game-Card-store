<?php
include "../dbconfig.php";
include "../partail/functions.php";

$errors = [];
$success = "";
$username_value = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username_value = sanitize($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    if ($username_value === "") $errors[] = "Username is required.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    if (count($errors) === 0) {
        $stmt = $conn->prepare("SELECT uId FROM Users WHERE uName = ?");
        $stmt->bind_param("s", $username_value);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $errors[] = "Username already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = "customer";

            $stmt2 = $conn->prepare("INSERT INTO Users (uName, uPass, role) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $username_value, $hashed, $role);

            if ($stmt2->execute()) {
                $success = "Account created successfully. You can login now.";
                $username_value = "";
            } else {
                $errors[] = "Registration failed.";
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>

  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/login.css">
</head>
<body>
<header><?php include "../partail/nav.php"; ?></header>

<section class="auth-container">
  <h2 class="auth-title">Register</h2>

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
    <input type="text" name="username" required value="<?php echo $username_value; ?>">

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Confirm Password</label>
    <input type="password" name="confirm" required>

    <button type="submit" class="auth-btn">Create Account</button>
  </form>

  <p class="auth-footer">
    Already have an account? <a href="login.php">Login</a>
  </p>
</section>

</body>
</html>
