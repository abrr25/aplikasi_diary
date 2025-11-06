<?php
include 'config.php';

// PROSES DELETE (Hapus Catatan)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM notes WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>