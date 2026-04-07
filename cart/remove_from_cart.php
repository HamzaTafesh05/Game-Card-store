<?php
include "../dbconfig.php";
include "../partail/functions.php";
requireLogin();
$user_id = $_SESSION['user_id'];
$id = $_GET['pId'];
$res = mysqli_query($conn,
    "SELECT items FROM cart WHERE uId=$user_id"
);

$row = mysqli_fetch_assoc($res);
$cart = json_decode($row['items'], true);

unset($cart[$id]);

mysqli_query($conn,
    "UPDATE cart SET items='".json_encode($cart)."'
     WHERE uId=$user_id"
);

header("Location: cart.php");

?>
