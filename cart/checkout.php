<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();
$user_id = $_SESSION['user_id'];


// جلب السلة
$res = mysqli_query(
    $conn,
    "SELECT items FROM cart WHERE uId=$user_id"
);

if (mysqli_num_rows($res) == 0) {
    echo "<h2>Cart is empty </h2>";
    echo "<a href='index.php'>Back to Store</a>";
    exit;
}

$row = mysqli_fetch_assoc($res);
$cart = json_decode($row['items'], true);

//تحقق من ل json
if (!is_array($cart) || empty($cart)) {
    echo "<h2>Cart is empty </h2>";
    exit;
}

// إنشاء الطلب
mysqli_query(
    $conn,
    "INSERT INTO orders (uId, oDate)
     VALUES ($user_id, NOW())"
);

$order_id = mysqli_insert_id($conn);

// إدخال عناصر الطلب
$keys = array_keys($cart);
$i = 0;
$total=0;
while ($i < count($keys)) { // for evey product at a time

    $pid = $keys[$i];
    $qty = $cart[$pid];
    // جلب سعر المنتج مع التحقق من العرض
    $offersql="SELECT offer_price FROM products WHERE pId=$pid AND is_offer=1";
    $offerresult=$conn->query($offersql);
    if($offerresult->num_rows>0){
        $offerrow=$offerresult->fetch_assoc();
        $p=$offerrow['offer_price'];
    }
    else{ // if no offer
        $psql="SELECT price FROM products WHERE pId=$pid";
        $presult=$conn->query($psql);
        $prow=$presult->fetch_assoc();
        $p=$prow['price'];
    }
    $price = (int)$p; //the price 
    $total += $price * $qty; // calculate total price
    for ($j = 0; $j < $qty; $j++) { // for 1 products qty assigend an item with key
        $pkey = "SELECT kId FROM product_keys WHERE pId=$pid AND status='available' LIMIT 1";
        $presult = $conn->query($pkey);
        if ($presult->num_rows > 0) {
            $prow = $presult->fetch_assoc();
            $key = $prow['kId'];
            mysqli_query(
                $conn,
                "INSERT INTO order_items (oId, pId, kId, price)
                 VALUES ($order_id, $pid, $key, ".$price.")"
            );
            mysqli_query(
                $conn,
                "UPDATE product_keys SET status='sold' WHERE kId=$key"
            );
        }
        else{
            $activesql="UPDATE orders SET STATUS='canceled' WHERE oId=$order_id";
            mysqli_query($conn,$activesql);
            $pactivesql="UPDATE products SET is_active=0 WHERE pId=$pid";
            mysqli_query($conn,$pactivesql);
            header("Location: cart.php?error=Some products are out of stock");
            exit;
        }
    }
    // $p = mysqli_query($conn,
    //     "SELECT price FROM products WHERE pId=$pid"
    // );
    // $product = mysqli_fetch_assoc($p);

    // mysqli_query($conn,
    //     "INSERT INTO order_items (oId, pId, price)
    //      VALUES ($order_id, $pid, ".$product['price'].")"
    // );

    $i++;
}
// update order
$ordersql="UPDATE orders SET total=$total, STATUS='completed' WHERE oId=$order_id";
mysqli_query($conn,$ordersql);
// تفريغ السلة
mysqli_query(
    $conn,
    "DELETE FROM cart WHERE uId=$user_id"
);
header("Location: cart.php?order_id=$order_id");
?>
