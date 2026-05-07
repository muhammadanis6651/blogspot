<?php 
require '../config/database.php'; 
require '../layout/header.php'; 

// Ambil kategori untuk pilihan dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Tulis Cerita Baru</h2>
                <p class="text-muted">Bagikan pemikiran Anda kepada dunia.</p>
            </div>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">Batal</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="store.php" method="POST">
                    
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold small text-uppercase text-muted">Judul Postingan</label>
                        <input type="text" name="title" id="title" class="form-control form-control-lg border-0 bg-light" 
                               placeholder="Contoh: Cara Menjadi Web Developer Modern" required>
                    </div>

                    <div class="mb-4">
                        <label for="category_id" class="form-label fw-bold small text-uppercase text-muted">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select border-0 bg-light" required>
                            <option value="" disabled selected>Pilih kategori yang sesuai...</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="content" class="form-label fw-bold small text-uppercase text-muted">Isi Tulisan</label>
                        <textarea name="content" id="content" class="form-control border-0 bg-light" 
                                  rows="12" placeholder="Tuliskan isi pikiran Anda di sini..." required></textarea>
                        <div class="form-text mt-2 italic text-muted small">
                            Tips: Gunakan paragraf yang singkat agar lebih mudah dibaca.
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg fw-bold shadow-sm">
                            Publikasikan Sekarang
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tambahan style lokal agar form terlihat lebih modern */
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25 red; /* Menghilangkan ring biru bootstrap default */
        border: 1px solid #000 !important;
    }
    textarea {
        resize: none;
    }
    .form-label {
        letter-spacing: 0.5px;
    }
</style>

<?php require '../layout/footer.php'; ?>