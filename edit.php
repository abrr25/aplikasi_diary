<?php
include 'config.php';

// Inisialisasi variabel
$note = null;
$id = $_GET['id'] ?? null; // Ambil ID dari URL

// Jika tidak ada ID di URL, kembalikan ke halaman utama
if (!$id) {
    header("Location: index.php");
    exit;
}

// C.R.U.D - UPDATE (Proses saat tombol "Simpan Perubahan" ditekan)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $id_to_update = $_POST['id'];

    // Siapkan dan jalankan kueri UPDATE
    $sql = "UPDATE notes SET title = ?, content = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $content, $id_to_update]);

    // Kembalikan ke halaman utama setelah update
    header("Location: index.php");
    exit;
}

// C.R.U.D - READ (Ambil data catatan untuk ditampilkan di formulir)
$sql = "SELECT * FROM notes WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$note = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika catatan dengan ID tersebut tidak ditemukan, kembalikan ke halaman utama
if (!$note) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Catatan</h1>

        <form action="edit.php?id=<?php echo $id; ?>" method="POST" class="note-form">
            
            <input type="hidden" name="id" value="<?php echo $note['id']; ?>">
            
            <input type="text" name="title" placeholder="Judul Catatan" 
                   value="<?php echo htmlspecialchars($note['title']); ?>" required>
                   
            <textarea name="content" rows="10" placeholder="Isi Catatan..." 
                      required><?php echo htmlspecialchars($note['content']); ?></textarea>
                      
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="index.php" class="back-link">Batal</a>
        </form>
    </div>
</body>
</html>