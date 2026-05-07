<?php 
require '../config/database.php'; 
require '../layout/header.php'; 

// Ambil data post berdasarkan ID
$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) { die("Postingan tidak ditemukan."); }

// Ambil semua kategori untuk dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="index.php" class="btn btn-light btn-sm me-3">←</a>
            <h2 class="fw-bold m-0">Edit Postingan</h2>
        </div>

        <div class="card shadow-sm p-4 p-md-5 border-0">
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?= $post['id'] ?>">

                <div class="mb-4">
                    <label class="form-label fw-semibold">Judul Postingan</label>
                    <input type="text" name="title" class="form-control form-control-lg" value="<?= htmlspecialchars($post['title']) ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Pilih Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $post['category_id'] ? 'selected' : '' ?>>
                                <?= $cat['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konten / Isi Postingan</label>
                    <textarea name="content" class="form-control" rows="12" required><?= htmlspecialchars($post['content']) ?></textarea>
                </div>

                <div class="row g-2">
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-dark btn-lg w-100">Simpan Perubahan</button>
                    </div>
                    <div class="col-md-4">
                        <a href="index.php" class="btn btn-outline-secondary btn-lg w-100">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require '../layout/footer.php'; ?>