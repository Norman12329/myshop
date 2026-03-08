<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - MyShop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2196f3;
            margin-bottom: 30px;
        }

        .profile-info p {
            font-size: 16px;
            margin: 10px 0;
        }

        .profile-info strong {
            color: #555;
        }

        .edit-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #2196f3;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }

        .edit-btn:hover {
            background-color: #1976d2;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Your Profile</h2>
    <div class="profile-info">
        <p><strong>Name:</strong> John Doe</p>
        <p><strong>Email:</strong> johndoe@example.com</p>
        <p><strong>Orders Placed:</strong> 5</p>
        <p><strong>Member Since:</strong> January 2026</p>
    </div>

    <a href="update_profile.html" class="edit-btn">Edit Profile</a>
</div>

</body>
</html>