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
        if(!isset($_GET['category'])){
            header("Location: ../index.php");
            exit;
        }
    ?>
    <header>
        <?php include '../partail/nav.php'; ?>
    </header>
    <section class="steam-cards">
        <h2>PlayStation Cards</h2>
        <div class="product-wrapper">
            <div class="products">
                <?php
                    include '../dbconfig.php';
                    $queryId="SELECT cId FROM categories WHERE NAME='".$_GET['category']."'";
                    $resultId=$conn->query($queryId);
                    $categoryId="";
                    if($resultId->num_rows>0){
                        $rowId=$resultId->fetch_assoc();
                        $categoryId=$rowId['cId'];
                    }
                    $query="SELECT * FROM products WHERE cId='$categoryId'";
                    if($result->num_rows>0){
                        while($row=$result->fetch_assoc()){
                            echo '<div class="product-card large">';
                            echo '<img src="imgs/'.$row['image_url'].'" alt="'.$row['NAME'].'">';
                            echo '<h3>'.$row['NAME'].'</h3>';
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