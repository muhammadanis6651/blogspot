<?php require 'config/database.php'; require 'layout/header.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT p.*, c.name as category FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]); $post = $stmt->fetch();
if (!$post) { die("Post Not Found."); }
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <header class="mb-5">
            <h1 class="display-3 fw-bold mb-3"><?= $post['title'] ?></h1>
            <div class="d-flex align-items-center text-muted">
                <span class="badge bg-dark me-3"><?= $post['category'] ?></span>
                <span><?= date('M d, Y', strtotime($post['created_at'])) ?></span>
            </div>
        </header>
        <div class="content fs-5 lh-lg">
            <?= nl2br(htmlspecialchars($post['content'])) ?>
        </div>
        <div class="mt-5 pt-5 border-top">
            <a href="index.php" class="btn btn-outline-dark">Back to Home</a>
        </div>
    </div>
</div>
<?php require 'layout/footer.php'; ?>