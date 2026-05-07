<?php
// 1. Arahkan ke file yang benar (database.php bukan koneksi.php)
require '../config/database.php';

if ($_POST) {
    try {
        // 2. Gunakan variabel $pdo (sesuai isi database.php)
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, category_id) VALUES (?, ?, ?)");
        
        // 3. Eksekusi dengan data dari form
        $stmt->execute([
            $_POST['title'], 
            $_POST['content'], 
            $_POST['category_id']
        ]);

        // 4. Jika berhasil, kembali ke halaman daftar post
        header("Location: index.php");
        exit();
        
    } catch (PDOException $e) {
        // Jika ada error database
        die("Error simpan data: " . $e->getMessage());
    }
}
?>