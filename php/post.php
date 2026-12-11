<?php
require 'db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM articles WHERE id = ?');
    $stmt->execute([(int) $_POST['delete_id']]);
    header('Location: post.php');
    exit;
}

$category = $_GET['category'] ?? 'All';
if (in_array($category, $categories)) {
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE category = ? ORDER BY id DESC');
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query('SELECT * FROM articles ORDER BY id DESC');
}
$articles = $stmt->fetchAll();
$pageTitle = 'Manage Posts';
require 'header.php';
?>

<h2>Manage Posts</h2>
<p><a href="add.php">Write a new story</a></p>

<form method="get" action="post.php">
    Show category:
    <select name="category">
        <option>All</option>
        <?php foreach ($categories as $cat): ?>
            <option <?= $cat === $category ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Show</button>
</form>
<br>

<table border="1" cellpadding="6" width="100%">
    <tr><th>Picture</th><th>Headline</th><th>Category</th><th colspan="2">Action</th></tr>
    <?php foreach ($articles as $a): ?>
        <tr>
            <td>
                <?php if ($a['image'] !== ''): ?>
                    <img src="<?= e($a['image']) ?>" width="100" alt="<?= e($a['title']) ?>">
                <?php endif; ?>
            </td>
            <td><?= e($a['title']) ?></td>
            <td><?= e($a['category']) ?></td>
            <td><a href="edit.php?id=<?= $a['id'] ?>">Edit</a></td>
            <td>
                <form method="post" action="post.php">
                    <input type="hidden" name="delete_id" value="<?= $a['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require 'footer.php'; ?>
