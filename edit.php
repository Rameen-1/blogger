<?php include 'db.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM blogs WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head><title>Edit Blog</title></head>
<body>
<h2>Edit Blog</h2>
<form method="POST">
    Title: <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>"><br>
    Author: <input type="text" name="author" value="<?= htmlspecialchars($row['author']) ?>"><br>
    Content:<br><textarea name="content" rows="10" cols="50"><?= htmlspecialchars($row['content']) ?></textarea><br>
    <input type="submit" name="submit" value="Update Blog">
</form>

<?php
if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $content = $conn->real_escape_string($_POST['content']);

    $conn->query("UPDATE blogs SET title='$title', author='$author', content='$content' WHERE id=$id");
    echo "Blog updated!";
}
?>
</body>
</html>
