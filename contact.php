<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Game Cards Store</title>
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/contact.css">
        <link rel="icon" href="assests/images/logo.png" type="image/png">

</head>
<body>
    <header>
        <?php include 'partail/nav.php'; ?>
    </header>

    <section class="contact-page">
        <h2>Contact Us</h2>
        <p class="subhead">We will get back to you in 24 hours</p>
        
        <div class="contact-form">
            <form method="POST" action="contact_submit.php">
                <input type="text" name="FirstName" placeholder="First Name" required>
                <input type="text" name="LastName" placeholder="Last Name" required>
                <input type="email" name="Email" placeholder="Email" required>
                <input type="text" name="PhoneNumber" placeholder="Phone Number" required>
                <textarea name="Message" placeholder="Type your message here..." required></textarea>
                <button type="submit" name="submit">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <?php include 'partail/footer.html'; ?>
    </footer>
</body>
</html>
