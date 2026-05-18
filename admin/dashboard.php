<?php
session_start();
// Fix: was checking $_SESSION['admin_logged'] — should be user_logged + admin role
if (!isset($_SESSION['user_logged']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
$total_posts = count($posts);
$total_views = $pdo->query("SELECT COALESCE(SUM(views),0) FROM posts")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Comment count (graceful fallback)
try {
    $total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
} catch (\Exception $e) {
    $total_comments = 0;
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard | GoalZone Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <h2><i class="fa-solid fa-futbol" style="margin-right:7px;"></i>GoalZone</h2>
            <p>გამარჯობა, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>
        </div>
        <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> პანელი</a>
        <a href="add-post.php"><i class="fa-solid fa-plus"></i> პოსტის დამატება</a>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> საიტი</a>
        <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> გასვლა</a>
    </aside>

    <!-- Content -->
    <main class="admin-content">
        <div class="admin-header">
            <h1>პოსტების მართვა</h1>
            <a href="add-post.php" class="btn-main"><i class="fa-solid fa-plus"></i> ახალი პოსტი</a>
        </div>

        <!-- Stats -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-label"><i class="fa-solid fa-newspaper"></i> სტატიები</div>
                <div class="stat-val"><?= $total_posts ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fa-regular fa-eye"></i> ჯამური ნახვები</div>
                <div class="stat-val"><?= number_format($total_views) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fa-solid fa-users"></i> მომხმარებლები</div>
                <div class="stat-val"><?= $total_users ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label"><i class="fa-regular fa-comments"></i> კომენტარები</div>
                <div class="stat-val"><?= $total_comments ?></div>
            </div>
        </div>

        <!-- Table -->
        <table class="admin-table">
            <thead>
                <tr>
                    <th>სურათი</th>
                    <th>სათაური</th>
                    <th>კატეგორია</th>
                    <th>ნახვები</th>
                    <th>თარიღი</th>
                    <th>მოქმედება</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td>
                        <img src="../uploads/<?= htmlspecialchars($post['image']) ?>"
                             width="56" height="42" style="object-fit:cover;border-radius:6px;"
                             alt="<?= htmlspecialchars($post['title']) ?>">
                    </td>
                    <td><?= htmlspecialchars(mb_strimwidth($post['title'], 0, 55, '…')) ?></td>
                    <td>
                        <span style="background:var(--green-glow);color:var(--green);padding:2px 8px;border-radius:4px;font-size:12px;font-weight:600;">
                            <?= htmlspecialchars($post['category']) ?>
                        </span>
                    </td>
                    <td><?= number_format($post['views']) ?></td>
                    <td><?= date('d.m.Y', strtotime($post['created_at'])) ?></td>
                    <td style="white-space:nowrap;">
                        <a href="edit-post.php?id=<?= $post['id'] ?>" class="btn-edit-sm" title="რედაქტირება">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="delete-post.php?id=<?= $post['id'] ?>" class="btn-delete-sm"
                           data-confirm="დარწმუნებული ხართ, რომ წაშლით?" title="წაშლა">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>
