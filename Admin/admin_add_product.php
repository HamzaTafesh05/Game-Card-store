<div>
    <table class="add_product_table">
        <form method="POST" action="add_productSubmit.php">
            <tr>
                <th>
                    <label for="name">Product Name:</label>
                </th>
                <td>
                    <input type="text" id="name" name="name" required>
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
                        include("../dbconfig.php");
                        $catSql = "SELECT * FROM Categories";
                        $catResult = $conn->query($catSql);
                        if ($catResult->num_rows > 0) {
                            while ($catRow = $catResult->fetch_assoc()) {
                        ?>
                                <option value="<?php echo $catRow['cId']; ?>"><?php echo $catRow['NAME']; ?></option>
                        <?php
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
                    <input type="number" id="price" name="price" step="0.01" required>
                    <hr>
                    <input type="checkbox" name="offer" id="offer">
                    <input type="number" name="offer_price" id="offer_price" step="0.01" placeholder="Offer Price (JOD)(un check if no offer)">
                    <script>
                        const offerCheckbox = document.getElementById('offer');
                        const offerPriceInput = document.getElementById('offer_price');
                        offerPriceInput.disabled = true;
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
                    <input type="file" accept="image/*" id="image_url" name="image_url">
                    <img id="imagePreview" src="#" alt="Image Preview" width="180" height="180" style="display: none; margin-top: 10px;">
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
                                // If user cancels, hide the preview
                                imagePreview.style.display = 'none';
                                imagePreview.setAttribute('src', '#');
                            }
                        });
                    </script>
                    <script>
                        const delet = document.getElementById('delete_btn');
                        delet.addEventListener('click', function(event) {
                            event.preventDefault(); // Prevent form submission
                            imagePreview.style.display = 'none'; // Hide the image preview
                            imagePreview.setAttribute('src', '#'); // Reset the image source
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
                    <textarea id="description" name="description" rows="4" cols="50" required></textarea>
                </td>
            </tr>
            <tr style="background-color: white;">
                <td colspan="2" style="text-align: center;">
                    <button type="submit" class="add_product_btn">Add Product</button>
                </td>
            </tr>
        </form>
    </table>
</div>