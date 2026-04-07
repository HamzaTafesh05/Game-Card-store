<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();
$user_id = $_SESSION['user_id'];

$res = mysqli_query($conn,
    "SELECT items FROM cart WHERE uId=$user_id"
);

if (mysqli_num_rows($res) == 0) {
    // echo "<h2 style='text-align:center'>Cart is empty</h2>";
    // exit;
    $cart = [];
}else{

$row = mysqli_fetch_assoc($res);
$cart = json_decode($row['items'], true);}//تشيك علا الكارد ؟؟؟
// if (empty($cart)) {
//     echo "<h2 style='text-align:center'>Cart is empty</h2>";
//     exit;}
//     ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <link rel="stylesheet" href="../css/cart.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/nav.css">
</head>
<body>
<?php include "../partail/nav.php";?>
<div class="cart-container">
        <h2>My Cart</h2>
        <?php
            if(isset($_GET['order_id'])){
                $order_id=$_GET['order_id'];
                echo "<h3 style='color:green; text-align:center'>Order #$order_id placed successfully ✅</h3>";
            }
        ?>
    <?php if (empty($cart)) {
        echo "<h2 style='text-align:center'>Cart is empty</h2>";
        }else { 
            $total=0;
            foreach ($cart as $pid => $qty) {
                $p = mysqli_query($conn,
                    "SELECT NAME, price,is_offer,offer_price FROM products WHERE pId=$pid"
                );
                $product = mysqli_fetch_assoc($p);
                if($product['is_offer']){
                    $subtotal = $product['offer_price'] * $qty;
                }
                else{ 
                    $subtotal = $product['price'] * $qty;
                }
                $total += $subtotal;
    ?>
        <div class="cart-item">
            <h3><?= $product['NAME'] ?></h3>
            <p>Price: <?php if($product['is_offer']){
                ?>
                <del><?= $product['price'] ?></del> <?= $product['offer_price'] ?>
                <?php
            }else{
                 echo $product['price'];
                 } ?> JD</p>
            <p>Quantity: <?= $qty ?></p>
            <p>Subtotal: <?= $subtotal ?> JD</p>

            <a href="remove_from_cart.php?pId=<?= $pid ?>">Remove</a>
        </div>
    <?php } ?>

        <div class="total">
            Total: <?= $total ?> JD <br><br>
            <a class="btn" href="checkout.php">Checkout</a>
            <a class="btn" href="index.php">Continue Shopping</a>
        </div>
    <?php }
        if (isset($_GET['error'])) {
            echo "<p style='color:red; text-align:center'>" . htmlspecialchars($_GET['error']) . "</p>";
        }
    ?>
    
</div>
<?php include "../partail/footer.html"; ?>
</body>
</html>
