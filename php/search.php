<?php
require 'db.php';

$q = trim($_GET['q'] ?? '');
$results = [];
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE title LIKE ? OR description LIKE ? ORDER BY published_at DESC');
    $stmt->execute(["%$q%", "%$q%"]);
    $results = $stmt->fetchAll();
}
$pageTitle = 'Search';
require 'header.php';
?>

<h2>Search the Archive</h2>
<form method="get" action="search.php">
    <input type="search" name="q" size="50" value="<?= e($q) ?>" placeholder="Type a keyword" required>
    <button type="submit">Search</button>
</form>

<?php if ($q !== ''): ?>
    <h3><?= count($results) ?> result(s) for "<?= e($q) ?>"</h3>
    <ol>
        <?php foreach ($results as $a): ?>
            <li><a href="rm.php?id=<?= $a['id'] ?>"><?= e($a['title']) ?></a> (<?= e($a['category']) ?>)</li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<?php require 'footer.php'; ?>
