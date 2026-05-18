<?php
session_start();
if (!isset($_SESSION['user_logged']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php'); exit;
}
include '../includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Get image filename before deleting
$stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if ($post) {
    // Delete image file if not default
    if ($post['image'] !== 'default.jpg') {
        $path = '../uploads/' . $post['image'];
        if (file_exists($path)) @unlink($path);
    }
    $pdo->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
}

header('Location: dashboard.php');
exit;
