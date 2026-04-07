<?php
ini_set('display_errors', '1');

include 'dbconfig.php';
include "partail/functions.php";

$cat_id = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;

// احضر اسم التصنيف
$cat_query = "SELECT NAME FROM categories WHERE cId = $cat_id";
$cat_result = $conn->query($cat_query);
$cat_name = ($cat_result->num_rows > 0) ? $cat_result->fetch_assoc()['NAME'] : "categories";

// احضر المنتجات
$query = "SELECT * FROM products WHERE  cId = $cat_id AND is_active = 1";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $cat_name; ?></title>
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/products.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>

<body>
    <header>
        <?php include 'partail/nav.php'; ?>
    </header>

    <section class="category-products">
        <h2><?php echo $cat_name; ?></h2>
        <div class="products-container">
            <?php
            ini_set('display_errors', '1');

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                <div class="product-card">
                    <img src="imgs/<?php echo $row['image_url'] ?>" alt="<?php echo $row['NAME'] ?>" class="image">
                    <h3><?php echo $row['NAME'] ?></h3>
                    <p>Price: 
                        <?php 
                        if($row['is_offer']==1){
                            ?>
                            <del class="text-muted"><?php echo $row['price']?></del>
                            <span style="color:green;"><b><?php echo $row['offer_price']?></b> JD</span>
                            <?php
                         }
                         else{ 
                            echo $row['price']." JD";
                         }; ?> </p>
                    <?php
                        if (!isLoggedIn()) {
                    ?>
                    <a href="/user_auth/login.php"><button class="order-btn">Login to Order</button></a>
                    <?php
                        } else {
                    ?>
                    <a href="/cart/add_to_cart.php?pId=<?php echo $row['pId'] ?>"><button class="order-btn">Order Now</button></a>
                </div>
            <?php
                    }
                }
            } else {
                echo "<p class='empty'>No products found in this category</p>";
            }
        ?>
        </div>
    </section>

    <footer>
        <?php include 'partail/footer.html'; ?>
    </footer>
</body>

</html>
<style>
    .products-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: auto;
    }

    .product-card {
        background: #222;
        border-radius: 12px;
        overflow: hidden;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
    }

    .product-card img {
        width: 50%;
        height: 50%;
        object-fit: cover;
    }

    .product-card h3 {
        color: #fff;
        margin: 15px 0 5px;
    }

    .product-card .price {
        color: #ccc;
        margin-bottom: 10px;
    }

    .order-btn {
        background: #ff3c00;
        color: #fff;
        border: none;
        padding: 12px;
        width: 100%;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .order-btn:hover {
        background: #e63600;
    }
</style>