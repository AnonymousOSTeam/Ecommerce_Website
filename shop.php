<?php
session_start();

// Start the session
// Check if the add to cart button is clicked
if (isset($_POST["add_to_cart"])) {

    // Get the product ID from the form
    $product_id = $_POST["product_id"];

    // Initialize the cart session variable
    // if it does not exist
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
        header("location:cart.php");
    }

    // Add the product and quantity to the cart 
    $_SESSION["cart"][$product_id] = $product_quantity;
    header("location:cart.php");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>DCA Shopping Web Application</title>
        <link rel="stylesheet"
              href="shop.css">
    </head>
    <body>
        <header>
            <h1>Welcome <?php
            $user = $_SESSION["user"];
            echo $user["name"];
            ?> to DCA Shopping Web Application</h1>
        </header>
        <nav>
            <ul>
                <li><a href="shop.html">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="logout.php">Logout</a></li>

            </ul>
        </nav>
        <main>
            <section>
                <h2>Products</h2>
                <ul>
                    <li>
                        <h3>DCA USB-C-Series-Port-Pineapple</h3>
                        <img src= 