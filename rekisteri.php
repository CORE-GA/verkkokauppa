<?php
// Start or resume session for user data handling
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Ensure mobile responsiveness -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekisteri</title>

    <!-- Link external CSS stylesheet -->
    <link rel="stylesheet" href="style.css">

    <!-- Duplicate viewport meta tag (not needed but unchanged) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header class="header">

    <!-- Logo section -->
    <div class="logo">
        <img src="logo.png" alt="logo"> <!-- site logo -->
    </div>

    <!-- Navigation links -->
    <div class="nav-right"> 
        <a href="login.php">Kirjäudu sisään</a>
        <a href="rekisteri.php">Rekisteröidy</a>
    </div>

</header>

<main>
    <div class="container">
        <h4>Rekisteröidy käyttäjäksi</h4>

        <!-- Registration form -->
        <form action="rekisteri.php" method="post">
            <input type="text" name="login" placeholder="Käyttäjätunnus"/><br><br>
            <input type="text" name="password" placeholder="Salasana"/><br><br>
            <input type="text" name="email" placeholder="Sähköposti"/><br><br>
            <input type="submit" name="done" class="button" value="Rekisteröidy"><br><br>
        </form>
    </div>

<?php

// Connect to MySQL database (updated database name)
$yhteys = new mysqli("localhost", "root", "", "verkkokauppa");

// Stop execution if connection fails
if ($yhteys->connect_error) {
    die("Yhteys epäonnistui: " . $yhteys->connect_error);
}

// Set correct encoding for database communication
$yhteys->set_charset("utf8");

// Check if form was submitted
if (isset($_POST["done"])) {

    // Get user input from form
    $login = $_POST["login"];
    $password = $_POST["password"];
    $email = $_POST["email"];

    // Check if username already exists in database
    $checkSql = "SELECT * FROM users WHERE login = '$login'";
    $checkResult = $yhteys->query($checkSql);

    // Ensure login is not empty
    if ($login != "") {

        // If username already exists
        if ($checkResult->num_rows > 0) {

            echo "<br> Login on jo otettu <br>";

        } else {

            // Set default role for new user (0 = normal user)
            // Hash password for security before saving
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user into database
            $sql = "INSERT INTO users
            (login, email, password, role)

            VALUES

            ('$login', '$email', '$hashedPassword', 0)";

            $result = $yhteys->query($sql);

            // Confirm insertion success
            if ($result) {
                echo "Lisätty";
            }

            // Redirect user to login page after registration
            header("Location: login.php");
        }
    }
}
?>

</main>

<footer class="footer">

    <!-- Footer copyright -->
    <p>© Grigorii Razuvaev, OMNIA</p>

</footer>

</body>
</html>