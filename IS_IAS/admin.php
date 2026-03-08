<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - MyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #2196f3;
            color: #fff;
            padding: 15px 20px;
            text-align: center;
        }

        h1 {
            margin: 0;
        }

        .dashboard {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 30px;
        }

        .card {
            background-color: #fff;
            width: 250px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            margin-bottom: 15px;
            color: #2196f3;
        }

        .card a {
            display: block;
            margin: 8px 0;
            text-decoration: none;
            color: #fff;
            background-color: #2196f3;
            padding: 8px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .card a:hover {
            background-color: #1976d2;
        }

        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Admin Dashboard</h1>
</header>

<div class="dashboard">
    <!-- Users Management -->
    <div class="card">
        <h3>Users</h3>
        <a href="admin_users.html">View Users</a>
        <a href="admin_add_user.html">Add User</a>
    </div>

    <!-- Products Management -->
    <div class="card">
        <h3>Products</h3>
        <a href="admin_products.html">View Products</a>
        <a href="admin_add_product.html">Add Product</a>
    </div>

    <!-- Orders Management -->
    <div class="card">
        <h3>Orders</h3>
        <a href="admin_orders.html">View Orders</a>
    </div>

    <!-- Settings -->
    <div class="card">
        <h3>Settings</h3>
        <a href="admin_settings.html">Manage Settings</a>
    </div>
</div>

</body>
</html>