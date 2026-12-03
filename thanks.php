<html>

<head>
    <style>
        body {
            background-color: blue;
            font-family:'Times New Roman', Times, serif;
        }

        h1 {
            color: red;
            font-size: 3.5em;
            text-align: middle;
            margin-top: 35px;
        }

    </style>
</head>

<?php
    // Start the session
    session_start();
  // Retrieve the customer name from the session variable
     if (isset($_SESSION['user']));
         $user = $_SESSION['user']; 
     
         $customerName = "Valued Customer";
// Display the thank you message
   echo "<h1>Thank You, $customerName!</h1>";
   echo
"<p>Your order has been received and will be delivered soon.<p>";
    ?>
</html>