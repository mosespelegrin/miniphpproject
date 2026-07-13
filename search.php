<?php
include 'conn.php';

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['keyword'])) {
    $keyword = $_POST['keyword'] ?? '';

    // Prepare the SQL query to search by filename
    $sql = "SELECT * FROM images WHERE filename LIKE ?";
    $stmt = mysqli_prepare($conn, $sql);
    $keyword = "%$keyword%";
    mysqli_stmt_bind_param($stmt, "s", $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div>";
            echo "<img src='uploads/" . $row['filename'] . "' alt='" . $row['filename'] . "'>";
            echo "<p>Uploaded on: " . $row['uploaded_at'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "No images found.";
    }
} else {
    echo "Please enter a keyword.";
}
?>
