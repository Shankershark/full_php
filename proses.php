<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "librarydb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title  = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");

    if ($title !== "" && $author !== "") {
        $stmt = $conn->prepare("INSERT INTO books (title, author) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $author);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>Book added to librarydb successfully.</p>";
        } else {
            echo "<p style='color:red;'>Insert error: " . htmlspecialchars($stmt->error) . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red;'>Please fill in both title and author.</p>";
    }
}

$conn->close();
?>
<br>
<a href="index.php">Back to Form</a> | <a href="papar.php">View All Books</a>