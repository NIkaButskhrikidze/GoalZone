<?php
session_start();
if (!isset($_SESSION['user_logged']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php'); exit;
}
include '../includes/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = $_POST['category'] ?? '';
    $allowed_cats = ['Premier League','La Liga','Champions League','Serie A','Bundesliga','World Cup'];

    if (!$title || !$description || !in_array($category, $allowed_cats)) {
        $error = 'გთხოვთ შეავსოთ ყველა სავალდებულო ველი.';
    } elseif (empty($_FILES['image']['name'])) {
        $error = 'სურათი სავალდებულოა.';
    } else {
        $allowed_exts = ['jpg','jpeg','png','webp','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_exts)) {
            $error = 'დასაშვები ფორმატებია: JPG, PNG, WEBP, GIF';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'სურათის ზომა არ უნდა აღემატებოდეს 5MB-ს.';
        } else {
            $filename = uniqid('post_') . '.' . $ext;
            $target   = '../uploads/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $stmt = $pdo->prepare(
                    "INSERT INTO posts (title, description, image, category, author_id) VALUES (?,?,?,?,?)"
                );
                $stmt->execute([$title, $description, $filename, $category, $_SESSION['user_id']]);
                header('Location: dashboard.php');
                exit;
            }
            $error = 'სურათის ატვირთვა ვერ მოხერხდა.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>პოსტის დამატება | GoalZone</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <h2>GoalZone</h2>
            <p><?= htmlspecialchars($_SESSION['user_name']) ?></p>
        </div>
        <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> პანელი</a>
        <a href="add-post.php" class="active"><i class="fa-solid fa-plus"></i> პოსტის დამატება</a>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> საიტი</a>
        <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> გასვლა</a>
    </aside>

    <main class="admin-content">
        <div class="admin-header">
            <h1>ახალი პოსტი</h1>
            <a href="dashboard.php" class="btn-cancel"><i class="fa-solid fa-arrow-left"></i> უკან</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger" style="margin-bottom:20px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:28px;max-width:720px;">
            <form action="add-post.php" method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>სათაური *</label>
                    <input type="text" name="title" required
                           value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>კატეგორია *</label>
                    <select name="category" required>
                        <?php foreach (['Premier League','La Liga','Champions League','Serie A','Bundesliga','World Cup'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= (isset($_POST['category']) && $_POST['category'] === $cat) ? 'selected' : '' ?>>
                            <?= $cat ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>ტექსტი *</label>
                    <textarea name="description" rows="10" required><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
                </div>
                <div class="form-group">
                    <label>სურათი * (JPG/PNG/WEBP, მაქს. 5MB)</label>
                    <input type="file" name="image" accept="image/*" required>
                </div>
                <div style="display:flex;gap:10px;align-items:center;margin-top:6px;">
                    <button type="submit" class="btn-main">
                        <i class="fa-solid fa-paper-plane"></i> გამოქვეყნება
                    </button>
                    <a href="dashboard.php" class="btn-cancel">გაუქმება</a>
                </div>
            </form>
        </div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
