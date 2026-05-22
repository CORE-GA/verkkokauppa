<?php

session_start();

// end session
session_destroy();

// back to login
header("Location: login.php");

?>