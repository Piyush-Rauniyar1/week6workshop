<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include DB connection
include 'db.php';

// =====================
// 1️⃣ Handle Add Book
// =====================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $category = $_POST['category'] ?? '';
    $quantity = $_POST['quantity'] ?? 0;

    if ($title && $author && $category && $quantity > 0) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, category, quantity) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $author, $category, $quantity);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}

// =====================
// 2️⃣ Handle Delete Book
// =====================
if (isset($_GET['book_id'])) {
    $book_id = (int) $_GET['book_id'];
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

// =====================
// 3️⃣ Handle Search
// =====================
$search_category = $_GET['category'] ?? '';
if ($search_category) {
    $stmt = $conn->prepare("SELECT * FROM books WHERE category LIKE ?");
    $like = "%$search_category%";
    $stmt->bind_param("s", $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM books");
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #333; }
        form { margin-bottom: 20px; }
        input, button { padding: 8px; margin: 4px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #aaa; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        a { color: red; text-decoration: none; }
    </style>
</head>
<body>

<h2>📚 Library Management System</h2>

<!-- Add Book Form -->
<form action="index.php" method="post">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit">Add Book</button>
</form>

<!-- Search Form -->
<form action="index.php" method="get">
    <input type="text" name="category" placeholder="Search by Category" value="<?php echo htmlspecialchars($search_category); ?>">
    <button type="submit">Search</button>
</form>

<!-- Book List Table -->
<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Action</th>
</tr>

<?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['author']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
                <a href="index.php?book_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6">No books found.</td>
    </tr>
<?php endif; ?>
</table>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
