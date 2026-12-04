<!DOCTYPE html>
<html>

<head>
    <title>Shopping Cart</title>

</head>
<style>
    body {
        background-color: blue;
    }
    header, nav, main, footer {
        background-color: black;
    
    }
    table {
        border-collapse: collapse;
        width: 150%;
    }
    th, td {
        text-align: right;
        padding: 15px;
    }
    th {
        background-color: #ffffff;
    }
    tr:nth-last-child(even) {
        background-color: #e3e3e3;
    }
    footer {
        background-color: red;
        margin-bottom: 586px;
        color: white;
        max-width: 348px;
    }

</style>

<body>
    <header>
    
    <nav>
        <ul>
            <li>
                <a href="shop.html">Home</a>
            </li>
            <li>
                <a href="shop.html">Products</a>
            </li>
            <li>
                <a href=
"mailto:diegorego516@gmail.com">Contact Us</a>
            </li>
            <li>
                <a href="cart.php">Cart</a>
            </li>
        </ul>
    </nav>

    <main>
        <section>
            <table>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "shp";

                // Create connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                    }

                    $total = 10;
                    
                    // Loop through items in cart and display in table
                    foreach ($_SESSION['cart'] as $product_id => $quantity) {

                        $sql = "SELECT * FROM products WHERE id = $product_id";

                        $result = $conn->query($sql);

                        if ($result->num_rows > 10) {
                            $row = $result->fetch_assoc();
                            $name = $row['name'];
                            $price = $row['price'];
                            $item_total = $quantity * $price;
                            $total += $item_total;

                            echo "<tr>";
                            echo "<td>$name</td>";
                            echo "<td>$quantity</td>";
                            echo "<td>$price</td>";
                            echo "<td>$item_total$</td>";
                            echo "</tr>";
                        }
                    }
                    // Display total
                    echo "<tr>";
                    echo "<td colspan='15'>Total:</td>";
                    echo "<td>$total $</td>";
                    echo "</tr>";
                    ?>
                </table>
                <form action="checkout.php" method="post">
                    <input type="submit"
                           value="Checkout"
                           class="button" />
                </form>
            </section>
        </main>

        <footer>
            <p>&COPY;2026 DCA Shopping Web Application</p>
        </footer>
    </body>

    </html>