<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/nav.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="steam.css">
    <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>

<body>
    <?php
    include("../partail/functions.php");
    if (!isset($_GET['category'])) {
        header("Location: ../index.php");
        exit;
    }
    ?>
    <header>
        <?php include '../partail/nav.php'; ?>
    </header>
    <section class="steam-cards">
        <h2><?php echo $_GET['category'] ?> Cards</h2>
        <div class="product-wrapper">
            <div class="products">
                <?php
                include '../dbconfig.php';
                $queryId = "SELECT cId FROM categories WHERE NAME='" . $_GET['category'] . "'";
                $resultId = $conn->query($queryId);
                $categoryId = "";
                if ($resultId->num_rows > 0) {
                    $rowId = $resultId->fetch_assoc();
                    $categoryId = $rowId['cId'];
                    $query = "SELECT * FROM products WHERE cId='$categoryId' AND is_active=1";
                    $result = $conn->query($query);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                ?>
                            <div class="product-card large">
                                <img src="../imgs/<?php echo $row['image_url'] ?>" alt="<?php echo $row['NAME'] ?>">
                                <h3><?php echo $row['NAME'] ?></h3>
                                <p><?php echo $row['description'] ?></p>
                                <p class="price">Price:
                                    <?php
                                    if ($row['is_offer'] == 1) {
                                    ?>
                                        <del class="text-muted"><?php echo $row['price'] ?></del>
                                        <span style="color:green;"><b><?php echo $row['offer_price'] ?></b> JD</span>
                                    <?php
                                    } else {
                                        echo $row['price'] . " JD";
                                    }; ?>
                                </p>
                                <?php
                                if (!isLoggedIn()) {
                                ?>
                                    <a href="../user_auth/login.php"><button class="order-btn">Login to Order</button></a>
                                <?php
                                } else {
                                ?>
                                    <a href="../cart/add_to_cart.php?pId=<?php echo $row['pId'] ?>"><button class="order-btn">Order Now</button></a>
                                <?php
                                }
                                ?>
                            </div>
                <?php
                        }
                    } else {
                        echo "<p style='color:white'>There is no" . $_GET['category'] . " card</p>";
                    }
                } else {
                    echo "<p style='color:white'>There is no " . $_GET['category'] . " card</p>";
                }

                ?>
            </div>
        </div>
    </section>
    <footer>
        <?php include '../partail/footer.html'; ?>
    </footer>
</body>

</html>