<?php
require 'db.php';
require_login();

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: abc.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chosen = array_intersect($categories, (array) ($_POST['interests'] ?? []));
    $stmt = $pdo->prepare('UPDATE users SET interests = ? WHERE id = ?');
    $stmt->execute([implode(',', $chosen), $_SESSION['user_id']]);
    $message = 'Saved.';
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$interests = explode(',', $user['interests']);
$pageTitle = 'My Account';
require 'header.php';
?>

<h2>My Account</h2>
<p><b><?= e($message) ?></b></p>
<p>Name: <?= e($user['first_name'] . ' ' . $user['last_name']) ?></p>
<p>Email: <?= e($user['email']) ?></p>

<form method="post" action="profile.php">
    <h3>Topics I like</h3>
    <?php foreach ($categories as $cat): ?>
        <input type="checkbox" name="interests[]" value="<?= e($cat) ?>" <?= in_array($cat, $interests) ? 'checked' : '' ?>>
        <?= e($cat) ?><br>
    <?php endforeach; ?>
    <br>
    <button type="submit">Save</button>
</form>
<br>
<form method="post" action="profile.php">
    <button type="submit" name="logout">Sign Out</button>
</form>

<?php require 'footer.php'; ?>
