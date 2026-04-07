<?php
include("../dbconfig.php");
include("../partail/functions.php");
if (!isLoggedIn()) {
    header("Location: ../index.php");
    exit;
}
$usrsql = "SELECT * FROM users where uId=" . $_SESSION['user_id'];
$usrresult = $conn->query($usrsql);
$username = $usrresult->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My order</title>
    <link rel="stylesheet" href="../css/admin_dash.css">
    <link rel="stylesheet" href="../css/nav.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="icon" href="assests/images/logo.png" type="image/png">
</head>

<body>
    <?php
    include("../partail/nav.php");
    ?>
    <div style="justify-content: center; align-items: center; display: flex; flex-direction: column; margin: 20px;">
        <table style="width: auto; border: 1px solid #dddddd6f; border-collapse: collapse;">
            <tr>
                <th>Order ID</th>
                <th>Total Price</th>
                <th>Order Date</th>
                <th>Items</th>
            </tr>
            <?php
                $sql = "SELECT * FROM orders WHERE uId =" .$_SESSION['user_id'];
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
            ?>
                        <tr>
                            <td><?php echo $row['oId']; ?></td>
                            <td><?php echo "$" . $row['total']; ?></td>
                            <td><?php echo $row['oDate']; ?></td>
                            <td>
                                <details>
                                    <summary>
                                        <?php
                                        $countSql = "SELECT COUNT(*) as itemCount FROM order_items WHERE oId =" . $row['oId'];
                                        $countResult = $conn->query($countSql);
                                        $countRow = $countResult->fetch_assoc();
                                        ?>
                                        Items : <?php echo $countRow['itemCount']; ?> </summary>
                                    </summary>
                                    <p>
                                        <?php
                                        $orderId = $row['oId'];
                                        $itemSql = "SELECT products.NAME, order_items.kId, order_items.price FROM order_items JOIN products ON order_items.pId = products.pId WHERE order_items.oId =" . $orderId;
                                        $itemResult = $conn->query($itemSql);
                                        if ($itemResult->num_rows > 0) {
                                            while ($itemRow = $itemResult->fetch_assoc()) {
                                        ?>
                                    <details class="itemDetail">
                                        <summary>
                                            <?php echo $itemRow['NAME']; ?>
                                        </summary>
                                        <?php
                                                $ksql = "SELECT pkey FROM product_keys WHERE kId=" . $itemRow['kId'];
                                                $kresult = $conn->query($ksql);
                                                $krow = $kresult->fetch_assoc();
                                        ?>
                                        <p><span class="keyOrder">Key: <?php echo $krow['pkey']; ?></span> - <span class="priceOrder">Price: <?php echo "$" . $itemRow['price']; ?></span> </p>
                                    </details>
                            <?php
                                            }
                                        } else {
                                            echo "No items found.";
                                        }
                            ?>
                            </p>
                                </details>
                            </td>
                        </tr>
            <?php
                    }
                } else {
                    echo "<tr><td colspan='4'>No orders found for this user.</td></tr>";
                }
            
            ?>
        </table>
    </div>
    <?php
    include("../partail/footer.html");
    ?>
</body>

</html>