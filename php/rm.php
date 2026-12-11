<?php
require 'db.php';

$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$a = $stmt->fetch();
$pageTitle = $a ? $a['title'] : 'Not found';
require 'header.php';
?>

<?php if ($a): ?>
    <h2><?= e($a['title']) ?></h2>
    <p><i><?= e($a['category']) ?> | <?= date('d F Y', strtotime($a['published_at'])) ?> | By <?= e($a['author']) ?></i></p>
    <?php if ($a['image'] !== ''): ?>
        <p align="center"><img src="<?= e($a['image']) ?>" width="600" alt="<?= e($a['title']) ?>"></p>
    <?php endif; ?>
    <p><?= nl2br(e($a['description'])) ?></p>
<?php else: ?>
    <h2>Story not found</h2>
<?php endif; ?>

<p><a href="abc.php">Back to Front Page</a></p>

<?php require 'footer.php'; ?>
