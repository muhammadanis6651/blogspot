<?php require '../config/database.php'; require '../layout/header.php';
$posts = $pdo->query("SELECT p.*, c.name as category FROM posts p LEFT JOIN categories c ON p.category_id = c.id ORDER BY id DESC")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manage Posts</h2>
    <a href="create.php" class="btn btn-dark btn-sm">Create Post</a>
</div>
<div class="card shadow-sm p-4">
    <table class="table align-middle">
        <thead><tr><th>Title</th><th>Category</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach($posts as $p): ?>
            <tr>
                <td class="fw-bold"><?= $p['title'] ?></td>
                <td><?= $p['category'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                    <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require '../layout/footer.php'; ?>