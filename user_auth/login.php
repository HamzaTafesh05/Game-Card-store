<?php
include "../dbconfig.php";
include "../partail/functions.php";

$errors = [];
$username_value = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username_value = sanitize($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username_value === "" || $password === "") {
        $errors[] = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT uId, uName, uPass, role FROM Users WHERE uName = ?");
        $stmt->bind_param("s", $username_value);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $user = $res->fetch_assoc();

            if (password_verify($password, $user["uPass"])) {
                $_SESSION["user_id"] = (int)$user["uId"];
                $_SESSION["username"] = $user["uName"];
                $_SESSION["role"] = $user["role"];
                // if user is admin, redirect to admin dashboard
                if ($user["role"] === "admin") {
                    header("Location: ../Admin/admin_dash.php");
                    exit;
                }
                else{ // else redirect to user dashboard
                  header("Location: user_dashboard.php");
                  exit;
                }
            } else {
                $errors[] = "Wrong username or password.";
            }
        } else {
            $errors[] = "Wrong username or password.";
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
  <title>Login</title>

  <link rel="stylesheet" href="../css/nav.css">
  <link rel="stylesheet" href="../css/login.css">
</head>

<body>
<header><?php include "../partail/nav.php"; ?></header>

<section class="auth-container">
  <h2 class="auth-title">Login</h2>

  <?php if (!empty($errors)): ?>
    <div class="auth-error">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo $e; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="auth-form" method="POST" action="">
    <label>Username</label>
    <input type="text" name="username" required value="<?php echo $username_value; ?>">

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" class="auth-btn">Login</button>
  </form>

  <p class="auth-footer">
    Don’t have an account? <a href="register.php">Register</a>
  </p>
</section>

</body>
</html>
