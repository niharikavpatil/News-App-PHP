<?php
session_start();

try {
    $pdo = new PDO('mysql:host=localhost;dbname=newswave_db;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database not connected. Start MySQL and import schema.sql.');
}

$categories = ['Science', 'Technology', 'Health', 'Gadgets'];

// make text safe before showing it on a page
function e($text)
{
    return htmlspecialchars($text ?? '');
}

// only signed in users may add, edit or delete
function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// save the uploaded picture and return its path ('' if nothing was chosen)
function upload_picture(&$error)
{
    if (empty($_FILES['image']['name'])) {
        return '';
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
    $info = $_FILES['image']['error'] === UPLOAD_ERR_OK ? getimagesize($_FILES['image']['tmp_name']) : false;

    if ($info === false || !isset($types[$info[2]])) {
        $error = 'Please upload a JPG, PNG or GIF picture (2 MB or smaller).';
        return '';
    }
    $path = 'images/' . uniqid('news_') . '.' . $types[$info[2]];
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $path)) {
        $error = 'The picture could not be saved.';
        return '';
    }
    return $path;
}
