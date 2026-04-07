<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();
$user_id = $_SESSION['user_id'];
$product_id = $_GET['pId'];

// جلب السلة الحالية
$res = mysqli_query($conn,
    "SELECT items FROM cart WHERE uId=$user_id"
);

if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $cart = json_decode($row['items'], true);
} else {
    $cart = [];
}

// إضافة أو زيادة كمية
if (isset($cart[$product_id])) {
    $cart[$product_id]++;
} else {
    $cart[$product_id] = 1;
}

// حفظ JSON
$json = json_encode($cart);

if (mysqli_num_rows($res) > 0) {
    mysqli_query($conn,
        "UPDATE cart SET items='$json' WHERE uId=$user_id"
    );
} else {
    mysqli_query($conn,
        "INSERT INTO cart (uId, items)
         VALUES ($user_id, '$json')"
    );
}

header("Location: cart.php");
exit;
?>
