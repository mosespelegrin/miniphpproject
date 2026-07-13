<?php
session_start();
include 'conn.php';

if (isset($_POST['admin_name']) && isset($_POST['admin_pass'])) {

    function validate($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $admin_name = validate($_POST['admin_name']);
    $admin_pass = validate($_POST['admin_pass']);

    if (empty($admin_name)) {
        header("Location: index_admin.php?error=Admin name required");
        exit();
    } elseif (empty($admin_pass)) {
        header("Location: index_admin.php?error=Password is required");
        exit();
    } else {
        $sql = "SELECT * FROM admins WHERE admin_name='$admin_name' AND admin_pass='$admin_pass'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if ($row['admin_name'] === $admin_name && $row['admin_pass'] === $admin_pass) {
                $_SESSION['admin_name'] = $row['admin_name'];
                header("Location: admin_home.php");
                exit();
            } else {
                header("Location: index_admin.php?error=Incorrect admin name or password");
                exit();
            }
        } else {
            header("Location: index_admin.php?error=Incorrect admin name or password");
            exit();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
?>
