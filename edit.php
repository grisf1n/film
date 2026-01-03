<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if(!$movie) {
    header("Location: dashboard.php");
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
    
    $stmt = $pdo->prepare("UPDATE movies SET judul_film=?, sutradara=?, genre=?, tahun_rilis=?, durasi_menit=?, negara=?, rating=?, sinopsis=? WHERE id=?");
    
    if($stmt->execute([$judul_film, $sutradara, $genre, $tahun_rilis, $durasi_menit, $negara, $rating, $sinopsis, $id])) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal mengupdate film!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film - Movie Database</title>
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
                <h2>✏️ EDIT FILM</h2>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label>Judul Film *</label>
                        <input type="text" name="judul_film" class="form-control" value="<?php echo htmlspecialchars($movie['judul_film']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sutradara *</label>
                        <input type="text" name="sutradara" class="form-control" value="<?php echo htmlspecialchars($movie['sutradara']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Genre *</label>
                        <select name="genre" class="form-control" required>
                            <option value="Action" <?php echo $movie['genre']=='Action'?'selected':''; ?>>Action</option>
                            <option value="Comedy" <?php echo $movie['genre']=='Comedy'?'selected':''; ?>>Comedy</option>
                            <option value="Drama" <?php echo $movie['genre']=='Drama'?'selected':''; ?>>Drama</option>
                            <option value="Horror" <?php echo $movie['genre']=='Horror'?'selected':''; ?>>Horror</option>
                            <option value="Romance" <?php echo $movie['genre']=='Romance'?'selected':''; ?>>Romance</option>
                            <option value="Sci-Fi" <?php echo $movie['genre']=='Sci-Fi'?'selected':''; ?>>Sci-Fi</option>
                            <option value="Thriller" <?php echo $movie['genre']=='Thriller'?'selected':''; ?>>Thriller</option>
                            <option value="Animation" <?php echo $movie['genre']=='Animation'?'selected':''; ?>>Animation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun Rilis *</label>
                        <input type="number" name="tahun_rilis" class="form-control" value="<?php echo $movie['tahun_rilis']; ?>" min="1900" max="2025" required>
                    </div>
                    <div class="form-group">
                        <label>Durasi (menit) *</label>
                        <input type="number" name="durasi_menit" class="form-control" value="<?php echo $movie['durasi_menit']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Negara *</label>
                        <input type="text" name="negara" class="form-control" value="<?php echo htmlspecialchars($movie['negara']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Rating (1-10) *</label>
                        <input type="number" name="rating" class="form-control" value="<?php echo $movie['rating']; ?>" min="1" max="10" step="0.1" required>
                    </div>
                    <div class="form-group">
                        <label>Sinopsis</label>
                        <textarea name="sinopsis" class="form-control" rows="4"><?php echo htmlspecialchars($movie['sinopsis']); ?></textarea>
                    </div>
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-success">💾 UPDATE</button>
                        <a href="dashboard.php" class="btn btn-secondary">❌ BATAL</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>