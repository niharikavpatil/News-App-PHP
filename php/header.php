<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= e($pageTitle) ?> - NewsWave</title>
</head>
<body>

<center>
    <h1><font face="Georgia" size="7">NewsWave</font></h1>
    <p><i>Small stories from the world of science and technology</i></p>
</center>
<hr>
<p align="center">
    <a href="abc.php">Front Page</a> |
    <a href="post.php">Manage Posts</a> |
    <a href="search.php">Search</a> |
    <a href="subscribe.php">Newsletter</a> |
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php">My Account</a>
    <?php else: ?>
        <a href="login.php">Sign In</a>
    <?php endif; ?>
</p>
<hr>
