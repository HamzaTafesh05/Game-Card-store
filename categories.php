<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>

    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/categories.css">
        <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>
<body>

<header>
    <?php include 'partail/nav.php'; ?>
</header>

<section class="categories">
    <h2>Categories</h2>

    <div class="categories-container">
        <?php
                    ini_set('display_errors', '1');

        include 'dbconfig.php';

        $query = "SELECT * FROM categories";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <a href="category_products.php?cat_id='.$row['cId'].'" class="category-card">
                <img src="imgs/'.$row['NAME'].'" alt="'.$row['NAME'].'">
                <h3>'.$row['NAME'].'</h3>
                </a>
                ';
}

        } else {
            echo "<p class='empty'>No categories found</p>";
        }
        ?>
    </div>
</section>

<footer>
    <?php include 'partail/footer.html'; ?>
</footer>

</body>
</html>
<style>
    body {
    background-color: #1b1b1b;
    font-family: 'Poppins', sans-serif;
}

.categories {
    padding: 40px 20px;
}

.categories h2 {
    text-align: center;
    color: #fff;
    font-size: 36px;
    margin-bottom: 30px;
}

.categories-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    max-width: 1200px;
    margin: auto;
}

.category-card {
    background: #222;
    border-radius: 12px;
    overflow: hidden;
    text-align: center;
    border: 1px solid #333;
    box-shadow: 0 4px 10px rgba(0,0,0,0.4);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}

.category-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.6);
}

.category-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.category-card h3 {
    color: #fff;
    padding: 15px;
    font-weight: 600;
}

.empty {
    color: #ccc;
    text-align: center;
}

</style>