<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "librarydb";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Handle Delete when ?delete_id= is clicked
if (isset($_GET["delete_id"])) {
    $delete_id = (int) $_GET["delete_id"];
    $del_stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $del_stmt->bind_param("i", $delete_id);
    $del_stmt->execute();
    $del_stmt->close();

    // Refresh page cleanly so the deleted ID is removed from the URL
    header("Location: papar.php");
    exit();
}

// 2. Handle Search by title or author
$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $like = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT id, title, author FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY id DESC");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, title, author FROM books ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraryDB - Book List</title>
</head>
<body>
    <h2>Books in LibraryDB</h2>

    <!-- Search Bar -->
    <form method="GET" action="papar.php">
        <input type="text" name="search" placeholder="Search title or author..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
        <?php if ($search !== ""): ?>
            <a href="papar.php">Reset</a>
        <?php endif; ?>
    </form>
    <br>

    <!-- Book Table -->
    <?php if ($result && $result->num_rows > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["id"]); ?></td>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["author"]); ?></td>
                    <td>
                        <a href="papar.php?delete_id=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this book?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No books found.</p>
    <?php endif; ?>

    <br>
    <a href="index.php">Add Another Book</a>
</body>
</html>
<?php
if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>