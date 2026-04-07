<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../includes/nav.css">
    <link rel="stylesheet" href="../includes/footer.css">
    <link rel="stylesheet" href="steam.css">

</head>
<body>
    <header>
        <?php include '../includes/nav.html'; ?>
    </header>
    <section class="steam-cards">
        <h2>Steam Cards</h2>
        <div class="product-wrapper">
            <div class="products">
                <?php
                    include '../db.php';
                    $query="SELECT * FROM Steam";
                    $result=$conn->query($query);
                    if($result->num_rows>0){
                        while($row=$result->fetch_assoc()){
                            echo '<div class="product-card large">';
                            echo '<img src="images/'.$row['image'].'" alt="'.$row['name'].'">';
                            echo '<h3>'.$row['name'].'</h3>';
                            echo '<p>Price: $'.$row['price'].'</p>';
                            echo '<button class="order-btn">Order Now</button>';
                            echo '</div>';
                        }
                        }else{
                            echo "<p style='color:white'>There is no steam card</p>";
                        }
                    
                ?>
            </div>
        </div>
    </section>
    <footer>
        <?php include '../includes/footer.html'; ?>
    </footer>
</body>
</html>