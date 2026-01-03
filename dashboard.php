<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Statistik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM movies");
$total_movies = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT AVG(rating) as avg_rating FROM movies");
$avg_rating = round($stmt->fetch()['avg_rating'], 1);

$stmt = $pdo->query("SELECT COUNT(DISTINCT genre) as total_genre FROM movies");
$total_genre = $stmt->fetch()['total_genre'];

// Ambil semua data film
$stmt = $pdo->query("SELECT * FROM movies ORDER BY created_at DESC");
$movies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Movie Database</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <div class="navbar-brand">🎬 MOVIE DATABASE</div>
            <div class="navbar-menu">
                <span>Halo, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong></span>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <div style="font-size: 48px;">🎬</div>
                <div class="stat-number"><?php echo $total_movies; ?></div>
                <div class="stat-label">TOTAL FILM</div>
            </div>
            <div class="stat-card">
                <div style="font-size: 48px;">⭐</div>
                <div class="stat-number"><?php echo $avg_rating; ?></div>
                <div class="stat-label">RATA-RATA RATING</div>
            </div>
            <div class="stat-card">
                <div style="font-size: 48px;">🎭</div>
                <div class="stat-number"><?php echo $total_genre; ?></div>
                <div class="stat-label">GENRE</div>
            </div>
        </div>
        
        <div class="table-container">
            <div class="mb-3">
                <a href="tambah.php" class="btn btn-success">➕ TAMBAH FILM BARU</a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Film</th>
                        <th>Sutradara</th>
                        <th>Genre</th>
                        <th>Tahun</th>
                        <th>Durasi</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($movies) > 0): ?>
                        <?php $no = 1; foreach($movies as $movie): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($movie['judul_film']); ?></strong></td>
                            <td><?php echo htmlspecialchars($movie['sutradara']); ?></td>
                            <td><?php echo htmlspecialchars($movie['genre']); ?></td>
                            <td><?php echo $movie['tahun_rilis']; ?></td>
                            <td><?php echo $movie['durasi_menit']; ?> menit</td>
                            <td><span class="rating-badge">⭐ <?php echo $movie['rating']; ?></span></td>
                            <td class="action-buttons">
                                <a href="edit.php?id=<?php echo $movie['id']; ?>" class="btn btn-success">✏️ Edit</a>
                                <a href="hapus.php?id=<?php echo $movie['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data film</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>