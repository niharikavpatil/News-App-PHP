<?php
require 'db.php';

$error = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        header('Location: post.php');
        exit;
    }
    $error = 'Wrong email or password.';
}
$pageTitle = 'Sign In';
require 'header.php';
?>

<center>
    <h2>Sign In</h2>
    <p><b><?= e($error) ?></b></p>
    <form method="post" action="login.php">
        <p><label for="email">Email</label><br><input type="email" id="email" name="email" value="<?= e($email) ?>" required></p>
        <p><label for="password">Password</label><br><input type="password" id="password" name="password" required></p>
        <button type="submit">Sign In</button>
    </form>
    <p><a href="forgot.php">Forgot password?</a> | <a href="create.php">Register</a></p>
</center>

<?php require 'footer.php'; ?>
