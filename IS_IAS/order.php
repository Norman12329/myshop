<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Orders - MyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2196f3;
            margin-bottom: 30px;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #2196f3;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status-pending {
            color: #ff9800;
            font-weight: bold;
        }

        .status-completed {
            color: #4caf50;
            font-weight: bold;
        }

        .status-cancelled {
            color: #f44336;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Your Orders</h2>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <!-- Example Orders -->
        <tr>
            <td>1001</td>
            <td>Product 1</td>
            <td>2</td>
            <td>$59.98</td>
            <td class="status-completed">Completed</td>
        </tr>
        <tr>
            <td>1002</td>
            <td>Product 2</td>
            <td>1</td>
            <td>$29.99</td>
            <td class="status-pending">Pending</td>
        </tr>
        <tr>
            <td>1003</td>
            <td>Product 3</td>
            <td>3</td>
            <td>$89.97</td>
            <td class="status-cancelled">Cancelled</td>
        </tr>
        <!-- Add more orders dynamically via PHP if needed -->
    </tbody>
</table>

</body>
</html>