<?php
session_start();
require "conn.php"; // your database connection

// Encryption key and IV for email
define('ENCRYPTION_KEY', 'your_secret_key_here_32chars'); // must be 32 chars
define('ENCRYPTION_IV', 'your_iv_16_chars'); // must be 16 chars

function encrypt_email($email) {
    return openssl_encrypt($email, "AES-256-CBC", ENCRYPTION_KEY, 0, ENCRYPTION_IV);
}

function decrypt_email($encrypted_email) {
    return openssl_decrypt($encrypted_email, "AES-256-CBC", ENCRYPTION_KEY, 0, ENCRYPTION_IV);
}

// ---------------------- REGISTER ----------------------
if(isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $encrypted_email = encrypt_email($email);

    // Check if email exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$encrypted_email]);
    if($stmt->rowCount() > 0){
        $_SESSION['error'] = "Email already registered!";
        header("Location: register.html");
        exit();
    }

    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, contact_number) VALUES (?,?,?,?)");
    $stmt->execute([$fullname, $encrypted_email, $password, $contact]);

    $_SESSION['success'] = "Registered successfully! Login now.";
    header("Location: login.html");
    exit();
}

// ---------------------- LOGIN ----------------------
if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $encrypted_email = encrypt_email($email);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$encrypted_email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['email'] = decrypt_email($user['email']); // store decrypted email
        header("Location: view.html");
        exit();
    } else {
        $_SESSION['error'] = "Invalid email or password!";
        header("Location: login.html");
        exit();
    }
}

// ---------------------- ADD TO CART ----------------------
if(isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    $_SESSION['success'] = "Product added to cart!";
    header("Location: view.html");
    exit();
}
?>