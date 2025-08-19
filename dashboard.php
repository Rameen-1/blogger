<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        table {
            width: 100%; border-collapse: collapse; margin-top: 20px;
        }
        table, th, td { border: 1px solid #ddd; }
        th, td {
            padding: 12px; text-align: left;
        }
        th { background-color: #f0f0f0; }
        a.button {
            background: #35424a; color: white; padding: 6px 10px; text-decoration: none;
            border-radius: 4px;
        }
        a.button:hover { background-color: #45a049; }
    </style>
</head>
<body>
    <h1>Blog Dashboard</h1>
    <a href="add.php">Add New Blog</a><br><br>
    <hr>
    <?php
    $result = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
        echo "<a href='edit.php?id=" . $row['id'] . "'>Edit</a> | ";
        echo "<a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Delete this post?\");'>Delete</a><hr>";
    }
    ?>
</body>
</html>
