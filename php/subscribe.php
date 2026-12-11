<?php
require 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter your name and a valid email.';
    } else {
        $stmt = $pdo->prepare('INSERT IGNORE INTO subscribers (name, email) VALUES (?, ?)');
        $stmt->execute([$name, $email]);
        $message = 'Thank you, you are on the list.';
    }
}
$pageTitle = 'Newsletter';
require 'header.php';
?>

<center>
    <h2>Join the Weekly Newsletter</h2>
    <p><b><?= e($message) ?></b></p>
    <form method="post" action="subscribe.php">
        <p><label for="name">Your name</label><br><input type="text" id="name" name="name" required></p>
        <p><label for="email">Your email</label><br><input type="email" id="email" name="email" required></p>
        <button type="submit">Join</button>
    </form>
</center>

<?php require 'footer.php'; ?>
