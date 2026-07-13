<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
<body style="display: flex; justify-content: center; align-items: center; height: 100vh; background-color: azure;">
    <form method="post" action="login.php" class="login">
        <label for="name">Username</label><br>
        <input type="text" id="name" name="name" placeholder="enter username"><br>
        <label for="pass">Password</label><br>
        <input type="password" id="pass" name="pass" placeholder="enter password"><br>
        <input type="submit" value="Login" style="background-color: lightblue;">
    </form>
</body>
</html>
