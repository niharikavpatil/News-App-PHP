<?php
require 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // demo only: no email is actually sent
    $message = 'If this email is registered, please contact the admin to reset the password.';
}
$pageTitle = 'Forgot Password';
require 'header.php';
?>

<center>
    <h2>Reset Password</h2>
    <p><b><?= e($message) ?></b></p>
    <form method="post" action="forgot.php">
        <p><label for="email">Registered email</label><br><input type="email" id="email" name="email" required></p>
        <button type="submit">Continue</button>
    </form>
    <p><a href="login.php">Back to Sign In</a></p>
</center>

<?php require 'footer.php'; ?>
