<?php
require "conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile - MyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .update-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            width: 400px;
            text-align: center;
        }

        h2 {
            color: #2196f3;
            margin-bottom: 25px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2196f3;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background-color: #1976d2;
        }

        .back-link {
            display: block;
            margin-top: 15px;
            font-size: 14px;
            color: #2196f3;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .message {
            margin: 10px 0;
            color: green;
        }

        .error {
            margin: 10px 0;
            color: red;
        }
    </style>
</head>
<body>

<div class="update-container">
    <h2>Update Your Profile</h2>

    <!-- Example success/error messages -->
    <p class="message" id="success-message" style="display:none;">Profile updated successfully!</p>
    <p class="error" id="error-message" style="display:none;">Passwords do not match!</p>

    <form id="updateForm">
        <input type="text" name="name" placeholder="Full Name" value="John Doe" required>
        <input type="email" name="email" placeholder="Email" value="johndoe@example.com" required>
        <input type="password" name="password" placeholder="New Password">
        <input type="password" name="confirm_password" placeholder="Confirm New Password">
        <button type="submit">Update Profile</button>
    </form>

    <a href="profile.html" class="back-link">Back to Profile</a>
</div>

<script>
    // Placeholder client-side "CRUD" simulation
    const form = document.getElementById('updateForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const password = form.password.value;
        const confirm = form.confirm_password.value;

        if(password && password !== confirm) {
            document.getElementById('error-message').style.display = 'block';
            document.getElementById('success-message').style.display = 'none';
        } else {
            document.getElementById('success-message').style.display = 'block';
            document.getElementById('error-message').style.display = 'none';
            // Here you can later connect with PHP to update database
            console.log('Profile updated (simulation)');
        }
    });
</script>

</body>
</html>