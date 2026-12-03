<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraryDB - Add Book</title>
</head>
<body>
    <h2>Register New Book</h2>

    <form action="proses.php" method="POST">
        <label for="title">Book Title:</label><br>
        <input type="text" id="title" name="title" required><br><br>

        <label for="author">Author:</label><br>
        <input type="text" id="author" name="author" required><br><br>

        <button type="submit">Save Book</button>
    </form>

    <br>
    <a href="papar.php">View All Books</a>
</body>
</html>