<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - MyShop</title>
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

        .register-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }

        h2 { color: #2196f3; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; }
        button { width: 100%; padding: 12px; background: #2196f3; color: #fff; border: none; border-radius: 5px; cursor: pointer; margin-top: 15px; }
        button:hover { background: #1976d2; }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Create an Account</h2>
    <form id="registerForm">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <button type="submit">Register</button>
    </form>
</div>

<script>
    const form = document.getElementById('registerForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // prevent actual form submission
        // Simple validation for password match
        const password = form.password.value;
        const confirm = form.confirm_password.value;
        if(password !== confirm) {
            alert("Passwords do not match!");
            return;
        }
        // Simulate registration success
        alert("Registration successful! Redirecting to login page...");
        window.location.href = "login.html"; // redirect to login page
    });
</script>

</body>
</html>