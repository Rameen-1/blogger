<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Blog Post</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        input[type="text"], textarea {
            width: 100%; padding: 10px; margin-bottom: 10px;
            border: 1px solid #ccc; border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #35424a; color: white; padding: 10px 15px;
            border: none; border-radius: 4px; cursor: pointer;
        }
        input[type="submit"]:hover { background-color: #45a049; }
    </style>
</head>
<body>
<h2>Add New Blog</h2>
<form method="POST" enctype="multipart/form-data">
    Title: <input type="text" name="title"><br>
    Author: <input type="text" name="author"><br>
    Content:<br><textarea name="content" rows="10" cols="50"></textarea><br>
    Image: <input type="file" name="image"><br>
    <input type="submit" name="submit" value="Add Blog">
</form>

<?php
if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $content = $conn->real_escape_string($_POST['content']);
    $imageName = "";

    if ($_FILES['image']['name']) {
        $imageName = 'uploads/' . time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $imageName);
    }

    $conn->query("INSERT INTO blogs (title, author, content, image) VALUES ('$title', '$author', '$content', '$imageName')");
    echo "Blog added!";
}
?>
</body>
</html>
