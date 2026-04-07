<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery</title>
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/gallery.css">
        <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>
<body>
    <header>
        <?php include 'partail/nav.php'; ?>
    </header>
    <section class="gallery">
        <h2>Products Gallery</h2>

    <div class="gallery-container">
        <?php
                    ini_set('display_errors', '1');

            include 'dbconfig.php';
            $query = "SELECT NAME, image_url FROM products";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '
                    <div class="gallery-card">
                        <img src="imgs/'.$row['image_url'].'" alt="'.$row['NAME'].'">
                        <p>'.$row['NAME'].'</p>
                    </div>
                    ';
            }
            } else {
            echo "<p class='empty'>No products found</p>";
        }
        ?>
    </div>
</section>
    <footer>
       <?php include 'partail/footer.html'; ?>
    </footer>

</body>
</html>