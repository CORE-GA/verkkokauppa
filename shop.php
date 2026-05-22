<?php
// Start session (needed for login and shopping cart functionality)
session_start();

// Connect to MySQL database
$yhteys = new mysqli("localhost", "root", "", "verkkokauppa");

// Check database connection error
if ($yhteys->connect_error) {
    die("Yhteys epäonnistui: " . $yhteys->connect_error);
}

// Set UTF-8 encoding for database communication
$yhteys->set_charset("utf8");

// ================= LOGIN CHECK =================

// If user is not logged in
if(!isset($_SESSION["username"])){

    // Redirect to login page
    header("Location: login.php");

    exit();
}

// ================= SEARCH =================

$search = ""; // variable for search input

// If search parameter exists in URL
if(isset($_GET["search"])){
    $search = $_GET["search"]; // store search value
}

// ================= CATEGORY FILTER =================

$categories = []; // array for selected categories

// If categories are selected
if(isset($_GET["cat"])){
    $categories = $_GET["cat"]; // store selected categories
}

// ================= SQL QUERY =================

// Base query (always true condition for easier appending filters)
$sql = "SELECT * FROM products WHERE 1";

// If search is not empty
if($search != ""){
    $sql .= " AND name LIKE '%$search%'";
}

// If category filter is not empty
if(!empty($categories)){
    $catList = implode(",", $categories); // convert array to comma-separated string
    $sql .= " AND category_id IN ($catList)";
}

// Execute SQL query
$result = $yhteys->query($sql);

// ================= SESSION CART =================

// If cart session ID does not exist
if(!isset($_SESSION["cart_session"])){

    // Create a unique cart session identifier
    $_SESSION["cart_session"] = bin2hex(random_bytes(15));
}

$session = $_SESSION["cart_session"];

// ================= CREATE CART IF NOT EXISTS =================

// Check if cart exists for this session
$cartSql = "SELECT * FROM cart WHERE session='$session'";
$cartResult = $yhteys->query($cartSql);

// If no cart exists
if($cartResult->num_rows == 0){

    // Create new cart
    $createCart = "INSERT INTO cart (session) VALUES ('$session')";
    $yhteys->query($createCart);

    // Get newly created cart ID
    $cart_id = $yhteys->insert_id;

} else {

    // If cart already exists, fetch it
    $cart = $cartResult->fetch_assoc();

    $cart_id = $cart["id"];
}

// ================= ADD TO CART =================

if(isset($_POST["add_to_cart"])){

    // Get selected product ID
    $product_id = $_POST["product_id"];

    // Check if product already exists in cart
    $checkSql = "SELECT * FROM cart_item
    WHERE cart_id='$cart_id'
    AND product_id='$product_id'";

    $checkResult = $yhteys->query($checkSql);

    // If product already exists in cart
    if($checkResult->num_rows > 0){

        // Increase quantity by 1
        $updateSql = "UPDATE cart_item
        SET amount = amount + 1
        WHERE cart_id='$cart_id'
        AND product_id='$product_id'";

        $yhteys->query($updateSql);

    } else {

        // If product is not in cart, insert it with quantity 1
        $insertSql = "INSERT INTO cart_item
        (cart_id, product_id, amount)
        VALUES
        ('$cart_id', '$product_id', 1)";

        $yhteys->query($insertSql);
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <!-- Responsive layout -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verkkokauppa</title>

    <!-- Link to CSS file -->
    <link rel="stylesheet" href="style.css?v=5">

    <!-- Duplicate viewport meta tag (not necessary but unchanged) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header class="header">

    <div class="logo">

        <img src="logo.png" alt="logo">

    </div>

    <div class="nav-right">

        <!-- Link to cart page -->
        <a href="cart.php">Ostoskori</a>

        <!-- Link to home page -->
        <a href="index.php">Etusivu</a>

        <!-- Display logged-in username -->
        <span>
            <?php echo $_SESSION["username"]; ?>
        </span>

        <!-- Logout link -->
        <a href="logout.php">
            Logout
        </a>

    </div>

</header>

<main>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="container">

        <h1>Verkkokauppa</h1>

        <!-- ================= SEARCH FORM ================= -->
        <form method="GET">

            <!-- Search input with preserved value -->
            <input type="text" name="search" placeholder="Etsi tuotteita"
            value="<?php echo $search; ?>">

            <br><br>

            <!-- ================= CATEGORY FILTER ================= -->

            <!-- Select all checkbox -->
            <label>
                <input type="checkbox" onclick="checkAll(this)"> Kaikki
            </label>

            <br>

            <?php
            // Generate category checkboxes (1–7)
            for($i = 1; $i <= 7; $i++){
            ?>
                <label>
                    <input type="checkbox" name="cat[]" value="<?php echo $i; ?>"
                    <?php if(in_array($i, $categories)) echo "checked"; ?>>
                    Luokka <?php echo $i; ?>
                </label>
            <?php
            }
            ?>

            <br><br>

            <!-- Submit search button -->
            <button type="submit">Hae</button>

        </form>

        <!-- Display number of products found -->
        <p>Yhteensä <?php echo $result->num_rows; ?> tuotetta</p>

        <!-- ================= PRODUCT LIST ================= -->
        <div class="products">

            <?php
            // Loop through all products from database
            while($row = $result->fetch_assoc()){
            ?>
                <div class="card">

                    <!-- Product name -->
                    <h3><?php echo $row["name"]; ?></h3>

                    <!-- Product category -->
                    <p>Luokka <?php echo $row["category_id"]; ?></p>

                    <!-- Product description -->
                    <p><?php echo $row["description"]; ?></p>

                    <div class="bottom">

                        <!-- Product price -->
                        <strong><?php echo $row["prize"]; ?>€</strong>

                        <!-- Add to cart form -->
                        <form method="POST">

                            <!-- Hidden product ID -->
                            <input type="hidden"
                            name="product_id"
                            value="<?php echo $row["id"]; ?>">

                            <!-- Add to cart button -->
                            <button type="submit"
                            name="add_to_cart">
                                Osta
                            </button>

                        </form>

                    </div>

                </div>
            <?php
            }
            ?>

        </div>

    </div>
</main>

<footer class="footer">

    <!-- Footer text -->
    <p>© Grigorii Razuvaev, OMNIA</p>

</footer>

<!-- ================= JAVASCRIPT ================= -->

<script>
// Function to select/deselect all category checkboxes
function checkAll(source){

    // Get all category checkboxes
    let checkboxes = document.getElementsByName('cat[]');

    // Loop through all checkboxes
    for(let i=0; i<checkboxes.length; i++){

        // Set each checkbox state to match "Kaikki" checkbox
        checkboxes[i].checked = source.checked;
    }
}
</script>

</body>
</html>