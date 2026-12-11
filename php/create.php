<?php
require 'db.php';

$error = $first = $last = $email = $dob = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $dob = $_POST['dob'] ?? '';

    if ($first === '' || $last === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter your name and a valid email.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (first_name, last_name, email, password, dob) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$first, $last, $email, password_hash($password, PASSWORD_DEFAULT), $dob ?: null]);
            header('Location: login.php');
            exit;
        }
    }
}
$pageTitle = 'Register';
require 'header.php';
?>

<center>
    <h2>Create Your Account</h2>
    <p><b><?= e($error) ?></b></p>
    <form method="post" action="create.php">
        <p><label for="first_name">First name</label><br><input type="text" id="first_name" name="first_name" value="<?= e($first) ?>" required></p>
        <p><label for="last_name">Last name</label><br><input type="text" id="last_name" name="last_name" value="<?= e($last) ?>" required></p>
        <p><label for="email">Email</label><br><input type="email" id="email" name="email" value="<?= e($email) ?>" required></p>
        <p><label for="password">Password</label><br><input type="password" id="password" name="password" required></p>
        <p><label for="dob">Date of birth</label><br><input type="date" id="dob" name="dob" value="<?= e($dob) ?>"></p>
        <button type="submit">Register</button>
    </form>
    <p><a href="login.php">I already have an account</a></p>
</center>

<?php require 'footer.php'; ?>
