<?php require '../config/database.php'; require '../layout/header.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $slug = strtolower(str_replace(' ', '-', $_POST['name']));
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
    $stmt->execute([$_POST['name'], $slug]);
}
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<div class="row">
    <div class="col-md-4">
        <form method="POST" class="card p-4 shadow-sm">
            <h5 class="fw-bold mb-3">Add Category</h5>
            <input type="text" name="name" class="form-control mb-3" placeholder="Category Name" required>
            <button type="submit" class="btn btn-dark w-100">Save</button>
        </form>
    </div>
    <div class="col-md-8">
        <div class="card p-4 shadow-sm">
            <table class="table">
                <thead><tr><th>Name</th><th>Slug</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach($cats as $c): ?>
                    <tr><td><?= $c['name'] ?></td><td><code><?= $c['slug'] ?></code></td>
                    <td><a href="delete.php?id=<?= $c['id'] ?>" class="text-danger">Delete</a></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require '../layout/footer.php'; ?>