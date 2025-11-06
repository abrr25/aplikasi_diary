<?php
include 'config.php';

// PROSES CREATE (Tambah Catatan)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO notes (title, content) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $content]);

    header("Location: index.php");
    exit;
}

// PROSES READ (Ambil Semua Catatan)
$sql = "SELECT * FROM notes ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Diary Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Catatan Diary Sederhana</h1>

        <form action="index.php" method="POST" class="note-form">
            <h2>Tambah Catatan Baru</h2>
            <input type="text" name="title" placeholder="Judul Catatan" required>
            <textarea name="content" rows="5" placeholder="Isi Catatan..." required></textarea>
            <button type="submit" name="tambah">Tambah</button>
        </form>

        <h2>Daftar Catatan</h2>
        <div class="notes-list">
            <?php if (empty($notes)): ?>
                <p>Belum ada catatan.</p>
            <?php else: ?>
                <?php foreach ($notes as $note): ?>
                    <div class="note-item">
                        <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($note['content'])); ?></p>
                        <small>Dibuat pada: <?php echo $note['created_at']; ?></small>
                        
                        <div class="note-actions">
                            <a href="edit.php?id=<?php echo $note['id']; ?>">Edit</a>
                            <a href="delete.php?id=<?php echo $note['id']; ?>" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus catatan ini?');">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>