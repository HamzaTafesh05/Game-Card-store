<?php
include("../dbconfig.php");
include "../partail/functions.php";
requireLogin();
$user_id = $_SESSION['user_id'];
?>
<div>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Total Price</th>
            <th>Order Date</th>
            <th>Items</th>
        </tr>
        <?php

        $userId = 1;
        $sql = "SELECT * FROM orders WHERE uId =" . $userId;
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
                                <p><span class="keyOrder">Key: <?php 
                                    $keysql="SELECT pkey FROM products_keys WHERE kId=".$itemRow['kId'];
                                    $keyresult=$conn->query($keysql);
                                    $keyrow=$keyresult->fetch_assoc();
                                    echo $keyrow['pkey'];
                                ?></span> - <span class="priceOrder">Price: <?php echo "$" . $itemRow['price']; ?></span> </p>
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