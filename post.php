<?php
include 'includes/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Increment views (safe atomic update)
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$id]);

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    echo '<div style="text-align:center;padding:80px 20px;color:var(--text-muted);">
            <i class="fa-solid fa-circle-exclamation" style="font-size:40px;opacity:.3;display:block;margin-bottom:12px;"></i>
            <h2>პოსტი ვერ მოიძებნა</h2>
            <a href="index.php" class="btn-read" style="display:inline-block;margin-top:16px;">მთავარი გვერდი</a>
          </div>';
    include 'includes/footer.php';
    exit;
}

// Handle comment submission
$comment_success = false;
$comment_error   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_content'])) {
    $content     = trim($_POST['comment_content']);
    $author_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'სტუმარი';
    $user_id     = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

    if (mb_strlen($content) >= 3) {
        $cs = $pdo->prepare(
            "INSERT INTO comments (post_id, user_id, author_name, content) VALUES (?, ?, ?, ?)"
        );
        $cs->execute([$id, $user_id, $author_name, $content]);
        $comment_success = true;
    } else {
        $comment_error = 'კომენტარი ძალიან მოკლეა.';
    }
}

// Fetch comments (check table exists)
$comments = [];
try {
    $cs = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? ORDER BY created_at DESC");
    $cs->execute([$id]);
    $comments = $cs->fetchAll();
} catch (\Exception $e) {
    // comments table may not exist yet
}

// Related posts
$related_stmt = $pdo->prepare(
    "SELECT id, title, image FROM posts WHERE category = ? AND id != ? ORDER BY views DESC LIMIT 3"
);
$related_stmt->execute([$post['category'], $id]);
$related = $related_stmt->fetchAll();
?>

<article class="single-post">
    <span class="post-category-badge"><?= htmlspecialchars($post['category']) ?></span>
    <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>

    <div class="post-meta">
        <span><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($post['created_at'])) ?></span>
        <span><i class="fa-regular fa-eye"></i> <?= number_format($post['views']) ?> ნახვა</span>
        <span><i class="fa-solid fa-tag"></i> <?= htmlspecialchars($post['category']) ?></span>
    </div>

    <div class="post-full-img">
        <img src="/football-blog/uploads/<?= htmlspecialchars($post['image']) ?>"
             alt="<?= htmlspecialchars($post['title']) ?>">
    </div>

    <div class="post-content">
        <?= nl2br(htmlspecialchars($post['description'])) ?>
    </div>
</article>

<!-- Related posts -->
<?php if (!empty($related)): ?>
<section style="max-width:760px;margin:28px auto 0;">
    <h3 style="font-family:var(--font-display);font-size:20px;letter-spacing:.04em;margin-bottom:14px;color:var(--green);">
        მსგავსი სტატიები
    </h3>
    <div class="posts-grid" style="grid-template-columns:repeat(auto-fill,minmax(220px,1fr));">
        <?php foreach ($related as $r): ?>
        <article class="post-card">
            <div class="card-img" style="height:140px;">
                <img src="/football-blog/uploads/<?= htmlspecialchars($r['image']) ?>"
                     alt="<?= htmlspecialchars($r['title']) ?>" loading="lazy">
            </div>
            <div class="card-body">
                <h3><?= htmlspecialchars(mb_strimwidth($r['title'], 0, 65, '…')) ?></h3>
                <div class="card-footer" style="margin-top:auto;">
                    <span></span>
                    <a href="post.php?id=<?= $r['id'] ?>" class="btn-read">სრულად</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Comments -->
<section class="comments-section">
    <h3><i class="fa-regular fa-comments"></i> კომენტარები (<?= count($comments) ?>)</h3>

    <?php if ($comment_success): ?>
        <div class="alert alert-success">კომენტარი დამატებულია!</div>
    <?php endif; ?>
    <?php if ($comment_error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($comment_error) ?></div>
    <?php endif; ?>

    <div class="comment-form">
        <form action="post.php?id=<?= $id ?>" method="POST">
            <div class="form-group">
                <?php if (!isset($_SESSION['user_logged'])): ?>
                <label style="font-size:13px;color:var(--text-muted);margin-bottom:6px;display:block;">
                    კომენტარი (შესვლა არ არის საჭირო)
                </label>
                <?php endif; ?>
                <textarea name="comment_content" placeholder="დაწერეთ კომენტარი..." rows="4"></textarea>
            </div>
            <button type="submit" class="btn-main" style="margin-top:10px;">
                <i class="fa-solid fa-paper-plane"></i> გაგზავნა
            </button>
        </form>
    </div>

    <?php if (!empty($comments)): ?>
        <?php foreach ($comments as $c): ?>
        <div class="comment-item">
            <div class="comment-avatar">
                <?= mb_strtoupper(mb_substr($c['author_name'], 0, 1)) ?>
            </div>
            <div class="comment-body">
                <h4><?= htmlspecialchars($c['author_name']) ?></h4>
                <time><?= date('d M Y, H:i', strtotime($c['created_at'])) ?></time>
                <p style="margin-top:6px;"><?= nl2br(htmlspecialchars($c['content'])) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="color:var(--text-muted);font-size:14px;text-align:center;padding:20px;">
            კომენტარები ჯერ არ არის. პირველი იყავი!
        </p>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
