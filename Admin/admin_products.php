<?php 
    include("../dbconfig.php");
    if(isset($_GET['addProd'])){
        if($_GET['addProd'] == 'TRUE'){
            echo "<p style='color: white; background-color:Green;'>Product added successfully.</p>";
        }
        else{
            $error = isset($_GET['prodError']) ? $_GET['prodError'] : 'Unknown error';
            echo "<p style='color: red;'>Error adding product: " . htmlspecialchars($error) . "</p>";
        }
    }
    if(isset($_POST['delete_id'])){
        $delete_id = $_POST['delete_id'];
        $deleteSql = "DELETE FROM products WHERE pId=$delete_id";
        if($conn->query($deleteSql) === TRUE){
            echo "<p style='olor: white; background-color:Green;'>Product deleted successfully.</p>";
        }
        else{
            echo "<p style='color: red;'>Error deleting product: " . $conn->error . "</p>";
        }
    }
?>
<div class="table_div">
    
    <table class="products_table">
        <tr>
            <th>Pic</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Keys</th>
            <th colspan="2">Options</th>
        </tr>
        <!-- Simple Test Data -->
        <?php
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row=$result->fetch_assoc()){
                    ?>
                        <tr>
                            <td><img src="../imgs/<?php echo $row['image_url']; ?>" width="64" height="64" alt="Product Image" class="product_img"></td>
                            <td><?php echo $row['NAME']; ?></td>
                            <td><?php 
                                    // اخذ اسم التصنيف بدل من الايدي
                                    $catSql = "SELECT NAME FROM Categories WHERE cId=".$row['cId'];
                                    $catResult = $conn->query($catSql);
                                    if($catResult->num_rows > 0){
                                        $catRow = $catResult->fetch_assoc();
                                        echo $catRow['NAME'];
                                    }
                                    else{
                                        echo "Uncategorized";
                                    }
                                ?></td>
                            <td><?php echo $row['price']." JOD"; ?></td>
                            <td><?php 
                            // اخذ عدد المفاتيح المتوفرة لكل منتج
                                $keysSql = "SELECT * FROM product_keys WHERE pId=".$row['pId']." AND STATUS='available'";                                
                                $keys=$conn->query($keysSql);
                                $keysNum=$keys->num_rows;
                                if($keysNum>0){
                                    echo $keysNum;
                                }
                                else{
                                    ?> 0 <span style="color: red;">(out of stock)</span> <?php
                                }                                
                            ?>
                            <form method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $row['pId']; ?>">
                                <button type="submit" class="addKBtn" name="admin_page" value="add_keys">+</button>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="edit_id" value="<?php echo $row['pId']; ?>">
                                    <button type="submit" class="editP_btn" name="admin_page" value="edit_product">Edit</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="delete_id" value="<?php echo $row['pId']; ?>">
                                    <button type="submit" class="delete_btn" style="margin:0px" onclick="return confirm('Are you sure you want to delete \t<?php echo $row['NAME'] ?>\t?\n Take Responsbilty')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php
                }
            }
            else{
                echo "<tr><td colspan='6' style='text-align: center;'>No Products Found</td></tr>";
            }
        ?>
        <!-- end of test data -->

    </table>
</div>
<form method="POST">
    <button type="submit" name="admin_page" value="add_product" class="add_product_btn">Add Product</button>
</form>