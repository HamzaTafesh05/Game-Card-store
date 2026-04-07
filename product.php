<?php
    include("partail/functions.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="css/shop.css">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/footer.css">
        <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>
<body>
    <header>
        <?php include 'partail/nav.php'; ?>
    </header>
    <section class="products-wrapper">
    <div class="products">
        <?php
             ini_set('display_errors', '1');
            include "dbconfig.php";
            $query = "SELECT * FROM products WHERE is_active=1";
            $result = $conn->query($query);

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                   ?>
                    <div class="product-card">
                    <img src="imgs/<?php echo $row['image_url']?>" alt="<?php echo $row['NAME']?>">
                    <h3><?php echo $row['NAME']?></h3>
                    <p><?php echo $row['description']?></p>
                    <p class="price">Price: 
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
                    <?php
                        }
                    ?>
                    </div>
                <?php
                }
            } else {
                echo "<p>There is no item</p>";
            }
        ?>
    </div>
    </section>
    <footer>
        <?php include 'partail/footer.html'; ?>
    </footer>
</body>
</html>