<?php
include 'koneksi.php';

if (isset($_POST['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_POST['keyword']);
    $query = mysqli_query($koneksi, "SELECT nama_santri FROM santri_putri WHERE nama_santri LIKE '%$keyword%' LIMIT 10");
    
    if (mysqli_num_rows($query) > 0) {
        echo '<ul style="list-style: none; padding: 0; margin: 0;">';
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<li style="padding: 8px; border-bottom: 1px solid #eee; cursor: pointer;">' . htmlspecialchars($row['nama_santri']) . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p style="padding: 8px; color: #999;">Nama tidak ditemukan</p>';
    }
}
?>
