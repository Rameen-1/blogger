<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog Home</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        .post { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        .post h2 { margin-bottom: 5px; }
        .post p { margin-top: 0; }
        .button {
            display: inline-block; padding: 8px 12px; background-color: #35424a;
            color: white; text-decoration: none; border-radius: 4px;
        }
        .button:hover { background-color: #45a049; }
    </style>
</head>
<body>
    <h1>My Blogger</h1>
    <a href="dashboard.php">Go to Dashboard</a>
    <hr>
    <?php
    $result = $conn->query("SELECT * FROM blogs ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
        echo "<p><strong>Author:</strong> " . htmlspecialchars($row['author']) . "</p>";
        echo "<p>" . substr(strip_tags($row['content']), 0, 150) . "...</p>";
        echo "<a href='view.php?id=" . $row['id'] . "'>Read More</a><hr>";
    }
    ?>
</body>
</html>
