<?php
// Start session (used for cart and user tracking)
session_start();

// ================= DATABASE CONNECTION =================

// Connect to MySQL database
$yhteys = new mysqli("localhost", "root", "", "verkkokauppa");

// Stop execution if connection fails
if($yhteys->connect_error){
    die("Virhe yhteydessä");
}

// Set UTF-8 encoding
$yhteys->set_charset("utf8");

// ================= SESSION =================

// Get cart session ID
$session = $_SESSION["cart_session"];

// ================= GET CART =================

// Find cart by session ID
$cartSql = "SELECT * FROM cart
WHERE `session`='$session'";

// Execute query
$cartResult = $yhteys->query($cartSql);

// Convert result to associative array
$cart = $cartResult->fetch_assoc();

// Get cart ID
$cart_id = $cart["id"];

// ================= GET CART ITEMS =================

// Select products inside cart
$sql = "SELECT

products.name,
products.prize,
cart_item.amount

FROM cart_item

JOIN products
ON cart_item.product_id = products.id

WHERE cart_item.cart_id='$cart_id'";

// Execute query
$result = $yhteys->query($sql);

// ================= CALCULATE TOTAL =================

$total = 0; // total price of order

// array for storing order items
$items = [];

// Loop through cart items
while($row = $result->fetch_assoc()){

    // Add to total price
    $total += $row["prize"] * $row["amount"];

    // Store item for order summary display
    $items[] = $row;
}

// ================= FORM DATA =================

// Customer name
$name = $_POST["name"];

// Customer email
$email = $_POST["email"];

// Customer phone
$phone = $_POST["phone"];

// ================= TIMESTAMP =================

// Current date and time
$date = date("Y-m-d H:i:s");

// ================= CREATE ORDER =================

// Insert new order into database
$orderSql = "INSERT INTO orders

(`session`, name, email, phone, datetime)

VALUES

('$session', '$name', '$email', '$phone', '$date')";

// Execute order insert
$yhteys->query($orderSql);

// ================= ORDER ID =================

// Get ID of newly created order
$order_id = $yhteys->insert_id;

// ================= LINK ORDER TO CART =================

// Update cart with order ID
$updateCart = "UPDATE cart
SET order_id='$order_id'
WHERE id='$cart_id'";

// Execute update
$yhteys->query($updateCart);

// ================= RESET CART SESSION =================

// Remove old cart session
unset($_SESSION["cart_session"]);

// Create new empty cart session
$_SESSION["cart_session"] = bin2hex(random_bytes(15));

?>

<!DOCTYPE html>
<html lang="fi">

<head>

    <meta charset="UTF-8">

    <!-- Responsive design -->
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Tilaus valmis</title>

    <!-- Link stylesheet -->
    <link rel="stylesheet" href="style.css?v=5">

    <!-- Duplicate viewport meta tag (not necessary but unchanged) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body>

<!-- ================= HEADER ================= -->

<header class="header">

    <div class="logo">

        <img src="logo.png" alt="logo">

    </div>

</header>

<!-- ================= MAIN CONTENT ================= -->
<main>
    <div class="container">

        <!-- Success message -->
        <h1>Kiitos tilauksesta!</h1>

        <p>Tilauksesi on vastaanotettu onnistuneesti.</p>

        <br>

        <!-- Order number -->
        <h2>

            Tilausnumero:
            #<?php echo $order_id; ?>

        </h2>

        <br>

        <!-- Total price -->
        <h3>

            Yhteensä:
            <?php echo $total; ?>€

        </h3>

        <br><br>

        <br>

        <h2>Tilauksen tuotteet</h2>

        <?php
        // Loop through ordered items
        foreach($items as $item){
        ?>

        <div class="card">

            <!-- Product name -->
            <h3>
                <?php echo $item["name"]; ?>
            </h3>

            <!-- Quantity -->
            <p>
                Määrä:
                <?php echo $item["amount"]; ?>
            </p>

            <!-- Single item price -->
            <p>
                Hinta:
                <?php echo $item["prize"]; ?>€
            </p>

            <!-- Total for this product -->
            <strong>
                Yhteensä:
                <?php echo $item["prize"] * $item["amount"]; ?>€
            </strong>

        </div>

        <br>

        <?php
        }
        ?>

        <!-- Back to shop button -->
        <a href="shop.php" class="shop-btn">

            Takaisin kauppaan

        </a>

    </div>
</main>

<!-- ================= FOOTER ================= -->

<footer class="footer">

    <p>© Grigorii Razuvaev, OMNIA</p>

</footer>

</body>
</html>