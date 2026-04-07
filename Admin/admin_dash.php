<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin DashBoard</title>
    <link rel="stylesheet" href="../css/admin_dash.css">
    <link rel="stylesheet" href="../css/nav.css">
    <link rel="stylesheet" href="../css/footer.css">
         <link rel="icon" href="assests/images/logo.png" type="image/png">
</head>

<body>
    <?php
       include("../partail/functions.php");
         requireLogin();
         if(!isAdmin()){
            header("Location: ../user_auth/user_dashboard.php");
            exit;
         };

    ?>
    <?php include("../partail/nav.php"); ?>   <!-- NAV BAR GOIES HERE -->
    <div class="admin_dashboard"> <!-- محتويات الصفحة -->
        <?php include("../partail/admin_sidebar.html"); ?> <!-- هنا السايد بار اللي باليسار  -->
        <div class="admin_content"> <!-- هنا محتوى الصفحة اللي بيتغير -->
            <?php
            if (isset($_POST['admin_page'])) { // تشييك على الصفحة اللي ناداها
                $page = $_POST['admin_page'];
                switch ($page) {
                    case 'users':
                        include("admin_users.php");
                        break;
                    case 'products':
                        include("admin_products.php");
                        break;
                    case 'edit_product':
                        include("admin_edit_product.php");
                        break;
                    case 'add_product':
                        include("admin_add_product.php");
                        break;
                    case 'add_keys':
                        include("admin_add_keys.php");
                        break;
                    case 'user_orders':
                        include("admin_user_orders.php");
                        break;
                    default:
                        include("404.php");
                        break;
                }
            } else {
                include("admin_products.php");
            }
            ?>
        </div>
    </div>
    <?php include("../partail/footer.html"); ?> <!-- FOOTER  -->
</body>

</html>