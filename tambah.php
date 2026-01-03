<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_film = $_POST['judul_film'];
    $sutradara = $_POST['sutradara'];
    $genre = $_POST['genre'];
    $tahun_rilis = $_POST['tahun_rilis'];
    $durasi_menit = $_POST['durasi_menit'];
    $negara = $_POST['negara'];
    $rating = $_POST['rating'];
    $sinopsis = $_POST['sinopsis'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $pdo->prepare("INSERT INTO movies (judul_film, sutradara, genre, tahun_rilis, durasi_menit, negara, rating, sinopsis, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if($stmt->execute([$judul_film, $sutradara, $genre, $tahun_rilis, $durasi_menit, $negara, $rating, $sinopsis, $user_id])) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal menambahkan film!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film - Movie Database</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <div class="navbar-brand">🎬 MOVIE DATABASE</div>
            <div class="navbar-menu">
                <a href="dashboard.php" class="btn btn-secondary">⬅️ Kembali</a>
            </div>
        </div>
        
        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <div class="card-header">
                <h2>➕ TAMBAH FILM BARU</h2>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Judul Film *</label>
                        <input type="text" name="judul_film" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Sutradara *</label>
                        <input type="text" name="sutradara" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Genre *</label>
                        <select name="genre" class="form-control" required>
                            <option value="">Pilih Genre</option>
                            <option value="Action">Action</option>
                            <option value="Comedy">Comedy</option>
                            <option value="Drama">Drama</option>
                            <option value="Horror">Horror</option>
                            <option value="Romance">Romance</option>
                            <option value="Sci-Fi">Sci-Fi</option>
                            <option value="Thriller">Thriller</option>
                            <option value="Animation">Animation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun Rilis *</label>
                        <input type="number" name="tahun_rilis" class="form-control" min="1900" max="2025" required>
                    </div>
                    <div class="form-group">
                        <label>Durasi (menit) *</label>
                        <input type="number" name="durasi_menit" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Negara *</label>
                        <input type="text" name="negara" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Rating (1-10) *</label>
                        <input type="number" name="rating" class="form-control" min="1" max="10" step="0.1" required>
                    </div>
                    <div class="form-group">
                        <label>Sinopsis</label>
                        <textarea name="sinopsis" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-success">💾 SIMPAN</button>
                        <a href="dashboard.php" class="btn btn-secondary">❌ BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>