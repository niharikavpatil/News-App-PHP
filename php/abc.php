<?php
require 'db.php';

$category = $_GET['category'] ?? '';
if (in_array($category, $categories)) {
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE category = ? ORDER BY published_at DESC');
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query('SELECT * FROM articles ORDER BY published_at DESC');
}
$articles = $stmt->fetchAll();
$pageTitle = 'Front Page';
require 'header.php';
?>

<p align="center">
    <b>Sections:</b>
    <a href="abc.php">All</a>
    <?php foreach ($categories as $cat): ?>
        | <a href="abc.php?category=<?= e($cat) ?>"><?= e($cat) ?></a>
    <?php endforeach; ?>
</p>

<?php if (!$articles): ?>
    <p align="center">No stories in this section yet.</p>
<?php endif; ?>

<table cellpadding="10" width="100%">
    <?php foreach ($articles as $a): ?>
        <tr>
            <td width="220">
                <?php if ($a['image'] !== ''): ?>
                    <img src="<?= e($a['image']) ?>" width="200" alt="<?= e($a['title']) ?>">
                <?php endif; ?>
            </td>
            <td>
                <h3><?= e($a['title']) ?></h3>
                <p><small><?= e($a['category']) ?> | <?= date('d F Y', strtotime($a['published_at'])) ?></small></p>
                <a href="rm.php?id=<?= $a['id'] ?>">Continue reading</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require 'footer.php'; ?>
