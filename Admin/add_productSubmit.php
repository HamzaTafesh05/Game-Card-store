<?php
    include("../dbconfig.php");
    // Retrieve form data
    $name = $_POST['name'];
    $category = $_POST['category'];
    $new_category = trim($_POST['new_category']);
    $price = $_POST['price'];
    $description = $_POST['description'];
    // $image_url = $_FILES['image_url']['name'];
    $image_url = $_POST['image_url'];
    // echo $image_url? "Image URL: " . $image_url : "No image uploaded";
    // echo '<br>';
    // echo $new_category? "New Category: " . $new_category : $category;
    // echo '<br>';
    // Check if a new category is provided
    if(!empty($new_category)){
        // Insert the new category into the database
        $insertCatSql = "INSERT INTO Categories (NAME) VALUES ('$new_category')";
        if($conn->query($insertCatSql) === TRUE){
            $category = $conn->insert_id; // Get the new category ID
        }
    }
    // Insert the new product into the database
    $sql="INSERT INTO products (cId, NAME, description, price, image_url";
    if (isset($_POST['offer'])) {
            $offer_price = $_POST['offer_price'];
            $sql .= ", offer_price, is_offer) VALUES ($category, '$name', '$description', $price, '$image_url', $offer_price, 1";
        }
        else{
            $sql .= ") VALUES ($category, '$name', '$description', $price, '$image_url'";
        }
    if($conn->query($sql) === TRUE){
        header("Location: admin_dash.php?addProd=TRUE");
    } else{
        header("Location: admin_dash.php?addProd=FALSE&prodError=" . urlencode($conn->error));
    }
?>