<?php
// Start session (needed for user authentication and cart tracking)
session_start();

// ================= DATABASE CONNECTION =================

// Connect to MySQL database
$yhteys = new mysqli("localhost", "root", "", "verkkokauppa");

// Stop execution if connection fails
if($yhteys->connect_error){
    die("Virhe"); // simple error message
}

// Set UTF-8 encoding for database communication
$yhteys->set_charset("utf8");

// ================= AUTH CHECK =================

// If user is not logged in
if(!isset($_SESSION["username"])){

    // Redirect to login page
    header("Location: login.php");

    exit();
}

// ================= SESSION CART =================

// Get cart session ID from session storage
$session = $_SESSION["cart_session"];

// ================= GET CART =================

// Fetch cart data for current session
$cartSql = "SELECT * FROM cart WHERE session='$session'";
$cartResult = $yhteys->query($cartSql);

// Convert result to associative array
$cart = $cartResult->fetch_assoc();

// Get cart ID
$cart_id = $cart["id"];

// ================= DELETE ITEM =================

// If delete button is pressed
if(isset($_POST["delete"])){

    // Get item ID from form
    $item_id = $_POST["item_id"];

    // Delete item from cart_item table
    $deleteSql = "DELETE FROM cart_item
    WHERE id='$item_id'";

    $yhteys->query($deleteSql);
}

// ================= INCREASE QUANTITY =================

// If plus button is pressed
if(isset($_POST["plus"])){

    $item_id = $_POST["item_id"];

    // Increase product quantity by 1
    $plusSql = "UPDATE cart_item
    SET amount = amount + 1
    WHERE id='$item_id'";

    $yhteys->query($plusSql);
}

// ================= DECREASE QUANTITY =================

// If minus button is pressed
if(isset($_POST["minus"])){

    $item_id = $_POST["item_id"];

    // Decrease quantity only if greater than 1
    $minusSql = "UPDATE cart_item
    SET amount = amount - 1
    WHERE id='$item_id'
    AND amount > 1";

    $yhteys->query($minusSql);
}

// ================= FETCH CART ITEMS =================

// Query to get all cart items with product details
$sql = "SELECT
cart_item.id as item_id,
cart_item.amount,
products.name,
products.description,
products.prize

FROM cart_item

JOIN products
ON cart_item.product_id = products.id

WHERE cart_item.cart_id='$cart_id'";

// Execute query
$result = $yhteys->query($sql);
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <!-- Responsive layout -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verkkokauppa</title>

    <!-- CSS stylesheet -->
    <link rel="stylesheet" href="style.css?v=5">

    <!-- Duplicate viewport meta tag (not needed but left unchanged) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header class="header">

    <div class="logo">
        <img src="logo.png" alt="logo"> <!-- site logo -->
    </div>

    <div class="nav-right">

        <!-- Link back to shop page -->
        <a href="shop.php">Kauppa</a>

    </div>
</header>

<main>

    <div class="container">

        <h1>Ostoskori</h1>

        <?php
        // If cart is empty
        if($result->num_rows == 0){
            echo "<p>Ostoskori on tyhjä</p>";
        }
        ?>

        <!-- ================= CART ITEMS ================= -->
        <div class="products">

        <?php
        $total = 0; // total price

        // Loop through cart items
        while($row = $result->fetch_assoc()){

        // Calculate total price
        $total += $row["prize"] * $row["amount"];
        ?>

        <div class="card">

            <!-- Product name -->
            <h3><?php echo $row["name"]; ?></h3>

            <!-- Product description -->
            <p><?php echo $row["description"]; ?></p>

            <!-- Quantity -->
            <p>Määrä: <?php echo $row["amount"]; ?></p>

            <!-- Total price for this item -->
            <strong>
                <?php echo $row["prize"] * $row["amount"]; ?>€
            </strong>

            <br><br>

            <div class="button-plusminus">

                <!-- ================= PLUS BUTTON ================= -->
                <form method="POST">

                    <input type="hidden"
                    name="item_id"
                    value="<?php echo $row["item_id"]; ?>">

                    <button name="plus">+</button>

                </form>

                <!-- ================= MINUS BUTTON ================= -->
                <form method="POST">

                    <input type="hidden"
                    name="item_id"
                    value="<?php echo $row["item_id"]; ?>">

                    <button name="minus">-</button>

                </form>

                <!-- ================= DELETE BUTTON ================= -->
                <form method="POST">

                    <input type="hidden"
                    name="item_id"
                    value="<?php echo $row["item_id"]; ?>">

                    <button name="delete">
                        Poista
                    </button>

                </form>

            </div>
        </div>

        <?php
        }
        ?>

        </div>

        <!-- Total price of cart -->
        <h2>Yhteensä: <?php echo $total; ?>€</h2>

    </div>

    <?php
    // Show order form only if cart is not empty
    if($result->num_rows > 0){
    ?>

    <!-- ================= ORDER FORM ================= -->
    <div class="order-form">

        <h2>Tilaus</h2>

        <form action="order.php" method="POST">

            <!-- Customer name -->
            <input type="text"
            name="name"
            placeholder="Nimi"
            required>

            <br><br>

            <!-- Customer email -->
            <input type="email"
            name="email"
            placeholder="Email"
            required>

            <br><br>

            <!-- Customer phone -->
            <input type="text"
            name="phone"
            placeholder="Puhelin"
            required>

            <br><br>

            <!-- Submit order button -->
            <button type="submit" name="order">
                Tee tilaus
            </button>

        </form>

    </div>

    <?php
    }
    ?>

</main>

<footer class="footer">

    <!-- Footer text -->
    <p>© Grigorii Razuvaev, OMNIA</p>

</footer>

</body>
</html>