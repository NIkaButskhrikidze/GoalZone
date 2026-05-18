<?php
session_start();
if (!isset($_SESSION['user_logged']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php'); exit;
}
include '../includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) { header('Location: dashboard.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = $_POST['category'] ?? '';
    $allowed_cats = ['Premier League','La Liga','Champions League','Serie A','Bundesliga','World Cup'];
    $image = $post['image'];

    if (!$title || !$description || !in_array($category, $allowed_cats)) {
        $error = 'გთხოვთ შეავსოთ ყველა სავალდებულო ველი.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_exts = ['jpg','jpeg','png','webp','gif'];
            if (in_array($ext, $allowed_exts) && $_FILES['image']['size'] <= 5*1024*1024) {
                $filename = uniqid('post_') . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $filename)) {
                    // Delete old image if not default
                    if ($image !== 'default.jpg' && file_exists('../uploads/' . $image)) {
                        @unlink('../uploads/' . $image);
                    }
                    $image = $filename;
                }
            } else {
                $error = 'სურათის ფორმატი ან ზომა არასწორია.';
            }
        }

        if (!$error) {
            $update = $pdo->prepare(
                "UPDATE posts SET title=?, description=?, image=?, category=?, updated_at=NOW() WHERE id=?"
            );
            $update->execute([$title, $description, $image, $category, $id]);
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>რედაქტირება | GoalZone</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-brand"><h2>GoalZone</h2><p><?= htmlspecialchars($_SESSION['user_name']) ?></p></div>
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> პანელი</a>
        <a href="add-post.php"><i class="fa-solid fa-plus"></i> პოსტის დამატება</a>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> საიტი</a>
        <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> გასვლა</a>
    </aside>

    <main class="admin-content">
        <div class="admin-header">
            <h1>პოსტის რედაქტირება</h1>
            <a href="dashboard.php" class="btn-cancel"><i class="fa-solid fa-arrow-left"></i> უკან</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" style="margin-bottom:20px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:28px;max-width:720px;">
            <form action="" method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>სათაური *</label>
                    <input type="text" name="title" required value="<?= htmlspecialchars($post['title']) ?>">
                </div>
                <div class="form-group">
                    <label>კატეგორია *</label>
                    <select name="category" required>
                        <?php foreach (['Premier League','La Liga','Champions League','Serie A','Bundesliga','World Cup'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= $post['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>ტექსტი *</label>
                    <textarea name="description" rows="10" required><?= htmlspecialchars($post['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label>სურათი (დატოვეთ ცარიელი, თუ არ ცვლით)</label>
                    <input type="file" name="image" accept="image/*">
                    <p class="form-hint">
                        მიმდინარე: <?= htmlspecialchars($post['image']) ?>
                        <img src="../uploads/<?= htmlspecialchars($post['image']) ?>"
                             height="40" style="border-radius:4px;vertical-align:middle;margin-left:8px;">
                    </p>
                </div>
                <div style="display:flex;gap:10px;margin-top:6px;">
                    <button type="submit" class="btn-main"><i class="fa-solid fa-floppy-disk"></i> შენახვა</button>
                    <a href="dashboard.php" class="btn-cancel">გაუქმება</a>
                </div>
            </form>
        </div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
