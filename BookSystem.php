<?php
// DATABASE CONNECTION
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'bookdb';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// VARIABLES
$title = $author = $year = $price = '';
$update = false; // Flag to check if we are in 'Edit' mode
$book_id = 0;
$message = '';

// 1. CREATE OPERATION (Add New Book)
if (isset($_POST['save'])) {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $year = trim($_POST['year']);
    $price = trim($_POST['price']);

    if ($title == '' || $author == '' || $year == '' || $price == '') {
        $message = 'All fields are required!';
    } else {
        $stmt = $conn->prepare('INSERT INTO boooks (title, author, year, price) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssii', $title, $author, $year, $price);
        if ($stmt->execute()) {
            $message = 'Artifact added successfully!';
        } else {
            $message = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// 2. DELETE OPERATION
if (isset($_GET['delete'])) {
    $book_id = $_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM boooks WHERE book_id = ?');
    $stmt->bind_param('i', $book_id);
    $stmt->execute();
    $stmt->close();
    $message = 'Artifact deleted!';
}

// 3. SELECT OPERATION (Load data for Editing)
if (isset($_GET['edit'])) {
    $book_id = $_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM boooks WHERE book_id = ?');
    $stmt->bind_param('i', $book_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    if ($result_edit->num_rows == 1) {
        $row = $result_edit->fetch_assoc();
        $title = $row['title'];
        $author = $row['author'];
        $year = $row['year'];
        $price = $row['price'];
        $update = true;
    }
    $stmt->close();
}

// 4. UPDATE OPERATION
if (isset($_POST['update'])) {
    $book_id = $_POST['book_id'];
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $year = trim($_POST['year']);
    $price = trim($_POST['price']);

    if ($title == '' || $author == '' || $year == '' || $price == '') {
        $message = 'All fields are required!';
    } else {
        $stmt = $conn->prepare('UPDATE boooks SET title=?, author=?, year=?, price=? WHERE book_id=?');
        $stmt->bind_param('ssiii', $title, $author, $year, $price, $book_id);
        if ($stmt->execute()) {
            $message = 'Artifact updated successfully!';
        } else {
            $message = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $update = false;
        $title = $author = $year = $price = '';
    }
}

// 5. SELECT ALL OPERATION
$result = $conn->query('SELECT * FROM boooks');

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Page profile</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f6f8;
        color: #333;
        margin: 0;
        padding: 30px 20px;
    }
    h2, h3 {
        text-align: center;
        color: #85afd9ff; 
        margin-bottom: 25px;
    }
    .container {
        width: 90%;
        max-width: 600px; 
        margin: 0 auto;
        background: #fff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    form {
        display: flex;
        flex-direction: column;
        gap: 15px; 
        margin-bottom: 30px;
    }
    label {
        font-weight: bold;
        color: #555;
        margin-bottom: -5px; 
    }
    input[type=text], input[type=number] {
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        width: 100%;
        box-sizing: border-box; 
        transition: border-color 0.3s;
    }
    input:focus {
        border-color: #85afd9ff;
        outline: none;
    }
    button {
        background-color: #85afd9ff;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s;
        margin-top: 10px; 
    }
    button:hover {
        background-color: #0056b3;
    }
    
    a.button {
        text-decoration: none;
        color: #fff;
        background: #6c757d;
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 0.9em;
        display: inline-block;
        transition: background-color 0.3s;
    }
    a.button:hover {
        background: #5a6268;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #e0e0e0;
        padding: 12px 8px; 
        text-align: center;
    }
    th {
        background-color: #85afd9ff;
        color: white;
        font-weight: bold;
    }
    td {
        background-color: #fefefe;
    }
    tr:nth-child(even) td {
        background-color: #f9f9f9;
    }
    
    .message {
        text-align: center;
        margin: 15px 0;
        padding: 10px;
        font-weight: bold;
        border-radius: 5px;
        background-color: #e6f7ff; 
        color: #333;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Page profile</h2>

    <?php if ($message != '') echo '<p class="message">' . htmlspecialchars($message) . '</p>'; ?>

    <form method="post" action="">
        <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">

        <label>Author:</label>
        <input type="text" name="author" value="<?php echo htmlspecialchars($author); ?>">

        <label>Year:</label>
        <input type="number" name="year" value="<?php echo htmlspecialchars($year); ?>">

        <label>Price:</label>
        <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>">

        <?php if ($update): ?>
            <button type="submit" name="update">Update artifact</button>
            <a href="" class="button">Cancel</a>
        <?php else: ?>
            <button type="submit" name="save">Add an artifact</button>
        <?php endif; ?>
    </form>

    <h3>Artifacts list</h3>
    <table>
        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['book_id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars($row['author']); ?></td>
                <td><?php echo htmlspecialchars($row['year']); ?></td>
                <td><?php echo htmlspecialchars($row['price']); ?></td>
                <td>
                    <a href="?edit=<?php echo $row['book_id']; ?>" class="button">Edit</a>
                    <a href="?delete=<?php echo $row['book_id']; ?>" class="button" style="background:#dc3545;" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php $conn->close(); ?>

</body>
</html>
