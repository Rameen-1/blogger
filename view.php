<?php include 'db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM blogs WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title><?= htmlspecialchars($row['title']) ?></title></head>
<body>
    <h1><?= htmlspecialchars($row['title']) ?></h1>
    <p><strong>Author:</strong> <?= htmlspecialchars($row['author']) ?></p>
    <?php if ($row['image']) echo "<img src='" . $row['image'] . "' width='400'><br><br>"; ?>
    <p><?= nl2br($row['content']) ?></p>
    <a href="index.php">← Back to homepage</a>
</body>
</html>
