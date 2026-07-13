<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>HOME</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: azure;
            font-family: Arial, sans-serif;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 50%;
            text-align: center;
        }
        h1 {
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 20px;
        }
        input[type="text"], input[type="date"] {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        button:active {
                background-color: #45a037}
        a {
            color: #4CAF50;
            text-decoration: none;
            display: block;
            margin-top: 20px;
        }
        a:hover {
            text-decoration: underline;
            
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-shadow:3px 2px rgba(0,0,255,0.9) ;">Welcome, <?php echo $_SESSION['username']; ?></h1> 
        <h1>Woogle Image Search</h1>
        <form method="POST" action="search.php">
            <input type="text" name="keyword" placeholder="Search images by name...">
            
            <button type="submit">Search</button>
        </form>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
