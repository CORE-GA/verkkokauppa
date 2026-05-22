<?php
// Start session (will be used later for features like shopping cart)
session_start();
?>

<!DOCTYPE html> <!-- Declare HTML5 document -->
<html lang="fi"> <!-- Set page language to Finnish -->

<head>
    <meta charset="UTF-8"> <!-- Set character encoding -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsive design -->
    <title>Tuottajamarket</title> <!-- Browser tab title -->

    <!-- Link main CSS stylesheet -->
    <link rel="stylesheet" href="style.css?v=5">

    <!-- Import Google Fonts (Roboto) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- Import Google Material Icons -->
    <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

    <!-- Duplicate viewport meta tag (not necessary but left unchanged) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<!-- ================= HEADER SECTION ================= -->
<header class="header">

    <!-- Website logo -->
    <div class="logo">
        <img src="logo.png" alt="logo"> <!-- site logo image -->
    </div>

    <!-- Button linking to shop page -->
    <a href="shop.php" class="shop-btn">
        Kauppaan →
    </a>

</header>


<!-- ================= HERO SECTION ================= -->
<section class="hero">

    <div class="hero-content">

        <!-- Main headline -->
        <h1>Tuoretta lähiruokaa suoraan kotiovellesi!</h1>

        <!-- Subtitle / description -->
        <p>Tuottajamarket - Kaupunkilaisille vaivatonta lähiruoan hankintaa.</p>

        <!-- Call-to-action button -->
        <a href="shop.php" class="cta-btn">
            Selaa tuotteita
        </a>

    </div>

</section>


<!-- ================= HOW IT WORKS SECTION ================= -->
<section class="how">

    <h2>Kuinka Se Toimii</h2>

    <div class="steps">

        <!-- Step 1: Registration -->
        <div class="step">

            <!-- Icon -->
            <span class="material-symbols-outlined icon">
                person_add
            </span>

            <h3>1. Rekisteröityminen</h3>

            <p>
                Start by registering to the Tuottajamarket service with your own username and password.
            </p>

        </div>

        <!-- Step 2: Browse products -->
        <div class="step">

            <span class="material-symbols-outlined icon">
                storefront
            </span>

            <h3>2. Selaa tuotteita</h3>

            <p>
                After logging in, you can browse a wide selection of high-quality locally produced food products and explore different categories.
            </p>

        </div>

        <!-- Step 3: Add to cart -->
        <div class="step">

            <span class="material-symbols-outlined icon">
                shopping_cart
            </span>

            <h3>3. Lisää ostoskoriin</h3>

            <p>
                Once you find products you like, you can add them to your shopping cart. You can select items from different categories.
            </p>

        </div>

        <!-- Step 4: Review cart -->
        <div class="step">

            <span class="material-symbols-outlined icon">
                checklist
            </span>

            <h3>4. Tarkista ostokset</h3>

            <p>
                Go to your cart and review your selections before confirming the order. You can change quantities or remove items if needed.
            </p>

        </div>

        <!-- Step 5: Confirm order -->
        <div class="step">

            <span class="material-symbols-outlined icon">
                payments
            </span>

            <h3>5. Tilauksen vahvistus</h3>

            <p>
                When you're satisfied with your cart, confirm your order and enter the required delivery details.
            </p>

        </div>

        <!-- Step 6: Delivery -->
        <div class="step">

            <span class="material-symbols-outlined icon">
                local_shipping
            </span>

            <h3>6. Toimitus</h3>

            <p>
                Wait for your products to arrive at your doorstep. Tuottajamarket delivers high-quality local food products conveniently to you.
            </p>

        </div>

        <!-- Step 7: Enjoy -->
        <div class="step">

            <span class="material-symbols-outlined icon">
                restaurant
            </span>

            <h3>7. Nauti</h3>

            <p>
                Your delivered products are now ready to enjoy. Enjoy fresh and high-quality local food in your everyday life!
            </p>

        </div>

    </div>

</section>


<!-- ================= FOOTER SECTION ================= -->
<footer class="footer">

    <!-- Copyright -->
    <p>© Grigorii Razuvaev, OMNIA</p>

</footer>

</body>
</html>