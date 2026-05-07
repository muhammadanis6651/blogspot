<?php
require '../config/database.php';

if ($_POST) {
    try {
        // Gunakan variabel $pdo
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category_id = ? WHERE id = ?");
        
        $stmt->execute([
            $_POST['title'], 
            $_POST['content'], 
            $_POST['category_id'],
            $_POST['id'] // ID yang dikirim dari input hidden di edit.php
        ]);

        header("Location: index.php");
        exit();
        
    } catch (PDOException $e) {
        die("Error update data: " . $e->getMessage());
    }
}
?>