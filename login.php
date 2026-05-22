<?php
// Start a new session or resume existing one
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Ensure proper mobile responsiveness -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirjautuminen</title>

    <!-- Link to external CSS file for styling -->
    <link rel="stylesheet" href="style.css">

    <!-- Duplicate viewport meta tag (not necessary, but left unchanged) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <div class="navbar">
    </div>

    <header class="header">

        <!-- Logo section -->
        <div class="logo">
            <img src="logo.png" alt="logo"> <!-- site logo image -->
        </div>

        <!-- Navigation links on the right side of header -->
        <div class="nav-right"> 
            <a href="login.php">Kirjäudu sisään</a>
            <a href="rekisteri.php">Rekisteröidy</a>
        </div>

    </header>

    <main>
        <div class="container">
            <h2>Kirjautuminen</h2>

            <!-- Login form -->
            <form method="post">
                <input type="text" name="username" placeholder="Käyttäjätunnus"><br><br>
                <input type="password" name="password" placeholder="Salasana"><br><br>
                <button type="submit" name="login">Kirjaudu</button>
            </form>
        </div>

    <?php

    // Connect to MySQL database (updated database name)
    $yhteys = new mysqli("localhost", "root", "", "verkkokauppa");

    // Check if connection failed and stop execution if so
    if ($yhteys->connect_error) {
        die("Yhteys epäonnistui: " . $yhteys->connect_error);
    }

    // Set correct character encoding for database communication
    $yhteys->set_charset("utf8");

    // Check if login form was submitted
    if(isset($_POST["login"])){

        // Get user input from form
        $username = $_POST["username"];
        $password = $_POST["password"];

        // Query database for user with matching login
        // NOTE: user is searched only by login (username)
        $sql = "SELECT * FROM users WHERE login='$username'";
        $result = $yhteys->query($sql);

        // Check if exactly one user was found
        if($result->num_rows == 1){

            // Fetch user data as associative array
            $user = $result->fetch_assoc();

            // Verify password against hashed password in database
            if(password_verify($password, $user["password"])){

                // Save user role into session (for access control)
                $_SESSION["rooli"] = $user["role"];

                // Save username into session (for user tracking)
                $_SESSION["username"] = $user["login"];

                // Redirect user to shop page after successful login
                header("Location: shop.php");
                exit();

            } else {
                // Wrong password case
                echo "<p>Väärä käyttäjätunnus tai salasana</p>";
            }

        } else {
            // User not found case
            echo "<p>Väärä käyttäjätunnus tai salasana</p>";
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