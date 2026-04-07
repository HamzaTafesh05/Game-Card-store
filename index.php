
       <?php include "partail/functions.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Cards Store</title>
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/style.css">
        <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>
<body>
    <header>
        <?php include 'partail/nav.php';
        ?>
    </header>
    <!-- offers -->
    <section class="offers">
        <div class="offers-overlay">
            <div class="offers-content">
                <h1>Digital Game Cards</h1>
                <p>Instant delivery • Best prices • Trusted store</p>
                <a href="shop.php" class="btn-offer">Shop Now</a>
            </div>
        </div>
    </section>
    <!-- CATEGORIES -->
    <section class="categories">
        <div class="category"><a href="./cards/card.php?category=Steam">Steam</a></div>
        <div class="category"><a href="./cards/card.php?category=PlayStation">PlayStation</a></div>
        <div class="category"><a href="./cards/card.php?category=Xbox">Xbox</a></div>
    </section>
    <!-- product -->
   <section class="products-wrapper">
    <button class="arrow left" onclick="scrollLeft()">&#10094;</button>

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

    <button class="arrow right" onclick="scrollRight()">&#10095;</button>
</section>


    
    
    <footer>
        <?php include 'partail/footer.html'; ?>
    </footer>
</body>
<!-- jscode -->
<script>
function scrollLeft() {
    document.querySelector('.products').scrollBy({
        left: -300,
        behavior: 'smooth'
    });
}

function scrollRight() {
    document.querySelector('.products').scrollBy({
        left: 300,
        behavior: 'smooth'
    });
}
</script>
</html>

