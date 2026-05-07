<?php require 'config/database.php'; require 'layout/header.php'; 
$posts = $pdo->query("SELECT p.*, c.name as category FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY created_at DESC")->fetchAll();
?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="mb-5 text-center">
            <h1 class="display-4 fw-bold">Writings & Thoughts</h1>
            <p class="text-muted">Explore the latest stories and insights.</p>
        </div>
        <div class="row">
            <?php foreach($posts as $post): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-light text-dark mb-2"><?= $post['category'] ?? 'General' ?></span>
                        <h3 class="fw-bold mb-3"><?= $post['title'] ?></h3>
                        <p class="text-muted small mb-4"><?= substr(strip_tags($post['content']), 0, 150) ?>...</p>
                        <a href="post.php?id=<?= $post['id'] ?>" class="text-dark fw-bold text-decoration-none">Read More →</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require 'layout/footer.php'; ?>