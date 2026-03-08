<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MyShop - About Us</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
    }

    .header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 20px;
        background-color: #2196f3;
        color: #fff;
    }
    .logo h1 { margin: 0; }
    .nav-links { display: flex; gap: 15px; }
    .nav-links a {
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        padding: 8px 12px;
        border-radius: 4px;
    }
    .nav-links a:hover { background-color: rgba(255, 255, 255, 0.2); }

    .main-content {
        max-width: 900px;
        margin: 40px auto;
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .main-content h2 {
        color: #2196f3;
        margin-top: 0;
    }
    .main-content p {
        font-size: 16px;
        line-height: 1.6;
        color: #555;
    }
    .contact-info {
        margin-top: 20px;
        background-color: #f1f1f1;
        padding: 15px;
        border-radius: 6px;
    }
    .contact-info p {
        margin: 5px 0;
        font-weight: bold;
        color: #333;
    }

    @media (max-width: 768px) {
        .main-content { margin: 20px; padding: 20px; }
        .nav-links { flex-wrap: wrap; }
    }
</style>
</head>
<body>

<header class="header">
    <div class="logo"><h1>MyShop</h1></div>
    <nav class="nav-links">
        <a href="view.html">Home</a>
        <a href="aboutus.html">About Us</a>
        <a href="order.html">Your Orders</a>
        <a href="profile.html">Profile</a>
        <a href="login.html">Login</a>
    </nav>
</header>

<div class="main-content">
    <h2>About MyShop</h2>
    <p>Welcome to MyShop! We are passionate about bringing you high-quality products ranging from premium perfumes and essential oils to organic coffee and health supplements. Our goal is to provide a seamless shopping experience with products that you can trust.</p>
    
    <h2>Our Mission</h2>
    <p>Our mission is to make everyday shopping simple, enjoyable, and reliable. We carefully select every product for quality, safety, and satisfaction. Whether you’re buying for yourself or as a gift, we aim to make every purchase a delight.</p>
    

        <h3>Contact Information</h3>
        <p>Company Name: MyShop Inc.</p>
        <p>Email: support@myshop.com</p>
        <p>Contact Number: +63 912 345 6789</p>
    
</div>

</body>
</html>