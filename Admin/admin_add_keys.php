<?php
    include("../dbconfig.php");
    if(isset($_POST['keys'])){
        $product_id = $_POST['product_id'];
        $keys_input = trim($_POST['keys']);
        $keys_array = explode("\n", $keys_input);
        $error = "";
        foreach($keys_array as $key){
            $key = trim($key);
            if(!empty($key)){
                $insertSql = "INSERT INTO product_keys (pId, `pkey`, STATUS) VALUES ($product_id, '". $key ."', 'available')";
                // if($conn->query($insertSql) !== TRUE){
                //     $error .= "Error adding key: " . $conn->error . "<br>";
                // }
                $insertResult = $conn->query($insertSql);
                if($insertResult !== TRUE){
                    $error .= "Error adding key: " . $conn->error . "<br>";
                }
            }
        }
        if(empty($error)){
            echo "<p style='color: white; background-color:Green;'>Keys added successfully.</p>";
        }
        else{
            echo "<p style='color: red;'>Error adding keys: " . htmlspecialchars($error) . "</p>";
        }
        $checkkeySql = "SELECT * FROM product_keys WHERE pId=".$product_id;
        $checkkeyResult = $conn->query($checkkeySql);
        if($checkkeyResult->num_rows > 0){
            $updateProductSql = "UPDATE products SET is_active=1 WHERE pId=".$product_id;
            $conn->query($updateProductSql);
        }
    }
    $productnameSql = "SELECT NAME FROM products WHERE pId=".$_POST['product_id'];
    $productnameResult = $conn->query($productnameSql);
    $productName = $productnameResult->fetch_assoc();
?>
<div>
    <form method="POST">
        <table class="add_product_table">
            <tr>
                <th>
                    <label for="product">Product:</label>
                </th>
                <td>
                    <input type="text" id="product" name="product" value="<?php echo $productName['NAME']; ?>" readonly>
                    <input type="hidden" name="product_id" value="<?php echo $_POST['product_id']; ?>">
                </td>
            </tr>
            <tr>
                <th>
                    <label for="keys">Enter Keys (one per line):</label>
                </th>
                <td>
                    <textarea id="keys" name="keys" rows="10" cols="30" placeholder="Enter one key per line" required></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <button type="submit" name="admin_page" value="add_keys">Add Keys</button>
                </td>
            </tr>
        </table>
    </form>
</div>