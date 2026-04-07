<?php
include("../dbconfig.php");
$sql = "SELECT * FROM products WHERE pId=" . $_POST['edit_id'];
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
}
?>
<div>
    <?php
    if (isset($_POST['update_product'])) {
        $name = $_POST['name'];
        $category = $_POST['category'];
        $new_category = $_POST['new_category'];
        $price = $_POST['price'];
        $description = trim($_POST['description']);
        $image_url = $_POST['image_url'];
        $_POST['image_url'] ? null : $image_url = $row['image_url'];

        // تحقق إذا تم إدخال تصنيف جديد
        if (!empty($new_category)) {
            // إضافة التصنيف الجديد إلى قاعدة البيانات
            $insertCatSql = "INSERT INTO Categories (NAME) VALUES ('$new_category')";
            if ($conn->query($insertCatSql) === TRUE) {
                $category = $conn->insert_id; // الحصول على معرف التصنيف الجديد
            }
        }

        // تحديث بيانات المنتج
        $updateSql = "UPDATE products SET NAME='$name', cId=$category, price=$price, description='$description', image_url='$image_url' WHERE pId=" . $_POST['edit_id'];
        if (isset($_POST['offer'])) {
            $offer_price = $_POST['offer_price'];
            $offerSql = "UPDATE products SET offer_price=$offer_price, is_offer=1 WHERE pId=" . $_POST['edit_id'];
        }
        else{
            $offerSql = "UPDATE products SET is_offer=0, offer_price=NULL WHERE pId=" . $_POST['edit_id'];
        }
        if ($conn->query($updateSql) === TRUE && $conn->query($offerSql) === TRUE) {
            echo "<p style='color: green;'>Product updated successfully .</p>";
            // إعادة تحميل الصفحة لعرض البيانات المحدثة
            // echo "<script>setTimeout(function(){ window.location.reload(); }, 1000);</script>";
        } else {
            echo "<p style='color: red;'>Error updating product: " . $conn->error . "</p>";
        }
    }
    ?>
    <table class="add_product_table">
        <form method="POST">
            <tr>
                <th>
                    <label for="name">Product Name:</label>
                </th>
                <td>
                    <input type="text" id="name" name="name" value="<?php echo $row['NAME'] ?>" required>
                </td>
            </tr>
            <tr>
                <!-- التصنيف  -->
                <th>
                    <label for="category">Category:</label>
                </th>
                <td class="cat-row">
                    <select id="category" name="category" required>
                        <?php
                        $catSql = "SELECT * FROM Categories";
                        $catResult = $conn->query($catSql);
                        if ($catResult->num_rows > 0) {
                            while ($catRow = $catResult->fetch_assoc()) {
                                if ($catRow['cId'] == $row['cId']) {
                        ?>
                                    <option value="<?php echo $catRow['cId']; ?>" selected><?php echo $catRow['NAME']; ?></option>
                                <?php
                                } else {
                                ?>
                                    <option value="<?php echo $catRow['cId']; ?>"><?php echo $catRow['NAME']; ?></option>
                        <?php
                                }
                            }
                        }
                        ?>
                    </select>
                </td>
                <td class="cat-row">
                    <input type="text" name="new_category" id="new_category" placeholder="Or enter new category">
                </td>
            </tr>
            <tr>
                <th>
                    <label for="price">Price (JOD):</label>
                </th>
                <td>
                    <input type="number" id="price" name="price" step="0.01" value="<?php echo $row['price'] ?>" required>
                    <hr>
                    <input type="checkbox" name="offer" id="offer">
                    <input type="number" name="offer_price" id="offer_price" step="0.01" placeholder="Offer Price (JOD)(un check if no offer)">
                    <script>
                        const offerCheckbox = document.getElementById('offer');
                        const offerPriceInput = document.getElementById('offer_price');
                        <?php if ($row['is_offer'] == 0) { ?>
                            offerPriceInput.disabled = true;
                        <?php } else { ?>
                            offerCheckbox.checked = true;
                            offerPriceInput.value = "<?php echo $row['offer_price']; ?>";
                        <?php } ?>
                        offerCheckbox.addEventListener('change', function() {
                            if (this.checked) {
                                offerPriceInput.disabled = false;
                            } else {
                                offerPriceInput.disabled = true;
                                offerPriceInput.value = '';
                            }
                        });
                    </script>

                </td>
            </tr>
            <tr>
                <th>
                    <label for="image_url">Image</label>
                </th>
                <td>
                    <input type="file" accept="image/*" id="image_url" name="image_url" value="../imgs/<?php echo $row['image_url'] ?>">
                    <img id="imagePreview" src="../imgs/<?php echo $row['image_url'] ?>" alt="Image Preview" width="180" height="180" style="display: block; margin-top: 10px;">
                    <!-- <span id="imageurl">No image<span> -->
                    <button onclick="delet()" id="delete_btn" hidden>X</button>
                    <!-- سكريبت لإظهار الصوره بعد اختيارها -->
                    <script>
                        const photoInput = document.getElementById('image_url');
                        const imagePreview = document.getElementById('imagePreview');
                        // const imageurl = document.getElementById('imageurl');

                        // Listen for the "change" event (when a user picks a file)
                        photoInput.addEventListener('change', function() {
                            const file = this.files[0];

                            if (file) {
                                // Create a FileReader to read the file
                                const reader = new FileReader();

                                // When the file is loaded, set the image source
                                reader.onload = function(e) {
                                    imagePreview.setAttribute('src', e.target.result);
                                    imagePreview.style.display = 'block'; // Show the image
                                    delet.style.display = 'inline'; // Show the delete button
                                    // imageurl.innerText = file.name; // Show the file name
                                }

                                // Read the file as a Data URL (base64)
                                reader.readAsDataURL(file);
                            } else {
                                // If user cancels the file selection, reset the image preview
                                imagePreview.setAttribute('src', '../imgs/<?php echo $row['image_url'] ?>');
                            }
                        });
                    </script>
                    <script>
                        const delet = document.getElementById('delete_btn');
                        delet.addEventListener('click', function(event) {
                            event.preventDefault(); // Prevent form submission
                            imagePreview.setAttribute('src', '../imgs/<?php echo $row['image_url'] ?>'); // Reset the image source
                            photoInput.value = ''; // Clear the file input
                            delet.style.display = 'none'; // Hide the delete button
                        });
                    </script>
                </td>
            </tr>
            <tr>
                <th>
                    <label for="description">Description:</label>
                </th>
                <td>
                    <textarea id="description" name="description" rows="4" cols="50" required>
                        <?php echo $row['description']; ?>
                    </textarea>
                </td>
            </tr>
            <tr style="background-color: white;">
                <td colspan="2" style="text-align: center;">
                    <input type="hidden" name="edit_id" value="<?php echo $row['pId']; ?>">
                    <input type="hidden" name="update_product" value="true">
                    <button type="submit" name="admin_page" value="edit_product" class="add_product_btn">Update Product</button>
                </td>
            </tr>
        </form>
    </table>
</div>