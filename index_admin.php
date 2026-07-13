<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: azure;
            font-family: Arial, sans-serif;
        }
        .login {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .login label {
            margin-top: 10px;
            display: block;
        }
        .login input[type="text"], .login input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .login input[type="submit"] {
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .login input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <form method="post" action="login_admin.php" class="login">
        <label for="admin_name">Admin Name</label>
        <input type="text" id="admin_name" name="admin_name" required>
        <label for="admin_pass">Password</label>
        <input type="password" id="admin_pass" name="admin_pass" required>
        <input type="submit" value="Login">
    </form>
</body>
</html>
