<?php
session_start();

if (isset($_SESSION['user_logged']) && $_SESSION['user_role'] === 'admin') {
    header('Location: dashboard.php');
    exit;
}

// ============================================================
// ადმინის Credentials (მხოლოდ ეს ანგარიში მუშაობს)
// ============================================================
define('ADMIN_EMAIL',    'admin@goalzone.com');
define('ADMIN_PASSWORD', 'GoalZone2025!');
define('ADMIN_NAME',     'Admin');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        if ($email === ADMIN_EMAIL && $password === ADMIN_PASSWORD) {
            session_regenerate_id(true);
            $_SESSION['user_logged'] = true;
            $_SESSION['user_id']     = 1;
            $_SESSION['user_name']   = ADMIN_NAME;
            $_SESSION['user_email']  = ADMIN_EMAIL;
            $_SESSION['user_role']   = 'admin';
            header('Location: dashboard.php');
            exit;
        }
        $error = 'არასწორი ელ-ფოსტა ან პაროლი.';
    } else {
        $error = 'გთხოვთ შეავსოთ ყველა ველი.';
    }
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>ადმინ შესვლა | GoalZone</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">

<div class="login-card">
    <div class="login-logo">
        <i class="fa-solid fa-futbol" style="color:var(--green);"></i> Goal<span>Zone</span>
    </div>
    <h2>ადმინ პანელი</h2>
    <p style="font-size:13px;color:var(--text-muted);margin-bottom:20px;">
        <i class="fa-solid fa-shield-halved" style="color:var(--green);margin-right:5px;"></i>
        მხოლოდ ავტორიზებული ადმინისთვის
    </p>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="login-form">
        <div class="form-group">
            <label for="email"><i class="fa-regular fa-envelope"></i> ელ-ფოსტა</label>
            <input type="email" id="email" name="email" autocomplete="email" required
                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
        </div>
        <div class="form-group">
            <label for="password"><i class="fa-solid fa-lock"></i> პაროლი</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn-block">
            <i class="fa-solid fa-right-to-bracket"></i> შესვლა
        </button>
    </form>

    <p style="margin-top:20px;text-align:center;font-size:12px;color:var(--text-faint);">
        <i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>
        წვდომა მხოლოდ ადმინისთვის. საჯარო რეგისტრაცია გამორთულია.
    </p>

    <a href="../index.php" style="display:block;text-align:center;margin-top:12px;font-size:13px;color:var(--text-muted);">
        <i class="fa-solid fa-arrow-left" style="margin-right:5px;"></i>საიტზე დაბრუნება
    </a>
</div>

</body>
</html>
