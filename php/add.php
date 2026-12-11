<?php
require 'db.php';
require_login();

$title = $content = $category = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? '';

    if ($title === '' || $content === '' || !in_array($category, $categories)) {
        $error = 'Please fill in all the fields.';
    }
    $image = $error === '' ? upload_picture($error) : '';

    if ($error === '') {
        $stmt = $pdo->prepare('INSERT INTO articles (title, category, description, image, author) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$title, $category, $content, $image, $_SESSION['user_name']]);
        header('Location: post.php');
        exit;
    }
}
$pageTitle = 'New Story';
require 'header.php';
?>

<h2>Write a New Story</h2>
<p><b><?= e($error) ?></b></p>

<form method="post" action="add.php" enctype="multipart/form-data">
    <p><label for="title">Headline</label><br>
    <input type="text" id="title" name="title" size="60" value="<?= e($title) ?>" required></p>

    <p><label for="category">Category</label><br>
    <select id="category" name="category">
        <?php foreach ($categories as $cat): ?>
            <option <?= $cat === $category ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
    </select></p>

    <p><label for="content">Story</label><br>
    <textarea id="content" name="content" rows="8" cols="60" required><?= e($content) ?></textarea></p>

    <p><label for="image">Picture</label><br>
    <input type="file" id="image" name="image" accept="image/*"></p>

    <button type="submit">Publish</button>
</form>
<p><a href="post.php">Back to Manage Posts</a></p>

<?php require 'footer.php'; ?>
