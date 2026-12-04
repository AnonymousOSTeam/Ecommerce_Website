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
    $_SESSION["cart"][$product_id];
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
                        <img src="https://github.com/AnonymousOSTeam/Ecommerce_Website/blob/main/diego-home-cyber.jpg"
                        
                                    alt="Product 1">
                                    <p>USB with 2 Extra Ports</p>
                                    <p><span>$12</span></p>

                                    <form method="post" action="shop.php">
                                        <input type="hidden"
                                               name="product_id"
                                               value="1">
                                        <label for="product1_quantity">
                                        </label>
                                        <input type="number"
                                               id="product1_quantity"
                                               name="product_id"
                                               value="1">
                                        <label for="product1_quantity">
                                            Quantity:
                                        </label>
                                        <input type="number"
                                               id="product1_quantity">
                                               name="product_quantity"
                                               value=""
                                               min="0"
                                               max="10">
                                        <button type="submit"
                                                  name="add_to_cart">
                                            Add to Cart</button>
                                    </form>
                            </li>
                            <li>
                                <h3>DCA USB-C-Series-Port-Pineapple</h3>
                                <img src="https://github.com/AnonymousOSTeam/Ecommerce_Website/blob/main/diego-home-cyber.jpg"

                                alt="Product 2">
                            <p>150% steel encasing</p>
                            <p>
                                <span>150BRL</span>
                        </p>

                        <form method="post" action="shop.php">
                            <input type="hidden"
                                   name="product_id"
                                   value="2">
                            <label for="product2_quantity">
                                  Quantity:
                            </label>
                            <input type="number"
                                   id="product2_quantity"
                                   name="product_quantity"
                                   value=""
                                   min="0"
                                   max="10">
                            <button type="submit"
                                    name="add_to_cart">
                                Add to Cart
                            </button>
                        </form>
                    </li>
                    <li>
                        <h3>DCA White-Hat-Hacker Work-Notebook </h3>
                        <img src="https://github.com/AnonymousOSTeam/Ecommerce_Website/blob/main/diego-home-cyber.jpg"
                                        alt="Product 3">
                                    <p>White Color High Budget Work Notebook</p>
                                         <span>250BRL</span>
                                    </p>

                                    <form method="post" action="shop.php">
                                        <input type="hidden"
                                               name="product_id"
                                               value="3">
                                        <label for="product3_quantity">
                                              Quantity:
                                        </label>
                                        <input type="number"
                                               id="product3_quantity"
                                               name="product_quantity"
                                               value=""
                                               min="10"
                                               max="20">
                                        <button type="submit"
                                                name="add_to_cart">
                                            Add to Cart
                                        </button>
                                    </form>
                                </li>

                                <!-- Add forms for the other products here -->
                            </ul>
                    </section>
                </main>
                <footer>
                    <p>&COPY;2026 DCA Shopping Web Application</p>
                </footer>
                <script src="shop.php"></script>
            </body>
        </html>
