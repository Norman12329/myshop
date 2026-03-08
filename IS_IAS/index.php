<?php
require "conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to MyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 150px;
        }

        h1 {
            font-size: 36px;
            color: #2196f3;
        }

        p {
            font-size: 18px;
            color: #555;
            margin: 20px 0;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #2196f3;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .btn:hover {
            background-color: #1976d2;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Welcome to MyShop!</h1>
    <p>Click the button below to see our products.</p>
    <a href="view.php" class="btn">View Products</a>
</div>

</body>
</html>