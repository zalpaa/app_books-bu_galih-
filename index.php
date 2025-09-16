<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $judul_buku = $_POST['judul_buku'];
    $penulis_buku = $_POST['penulis_buku'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $id_users = 1; 

    $tambah_data = mysqli_query($koneksi, "
        INSERT INTO buku (id_users, judul_buku, penulis_buku, tahun_terbit, status, tanggal_tambah) 
        VALUES ('$id_users', '$judul_buku', '$penulis_buku', '$tahun_terbit', 'belum', NOW())
    ");

    if($tambah_data){
        header("location:index.php?tambah=sukses");
        exit();
    }
}

if(isset($_POST['update'])){
    $id_buku = $_POST['id_buku'];
    $update_data = mysqli_query($koneksi, "
        UPDATE buku 
        SET status = 'sudah', tanggal_selesai = NOW() 
        WHERE id_buku = '$id_buku'
    ");

    if($update_data){
        header("location:index.php?ubah=sukses");
        exit();
    }
}

if(isset($_POST['delete'])){
    $id_buku = $_POST['id_buku'];
    $delete_data = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku = '$id_buku'");

    if($delete_data){
        header("location:index.php?hapus=sukses");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>BOOKS APP</h1>

    <div class="tambah">
        <form action="" method="post">
            <div>
                <label for="judul_buku">Judul Buku</label>
                <input type="text" name="judul_buku" placeholder="Judul Buku" required>
            </div>
            <div>
                <label for="penulis_buku">Penulis</label>
                <input type="text" name="penulis_buku" placeholder="Penulis" required>
            </div>
            <div>
                <label for="tahun_terbit">Tahun Terbit</label>
                <input type="date" name="tahun_terbit" required>
            </div>
            <button type="submit" name="simpan">Simpan</button>
        </form>
    </div>

    <div class="search">
        <form action="" method="get">
            <input type="search" class="searchbar" name="search" placeholder="Search buku...">
        </form>
    </div>

    <?php
    if(isset($_GET['search']) && !empty($_GET['search'])){
        $key = $_GET['search'];
        $search = mysqli_query($koneksi, "
            SELECT * FROM buku 
            WHERE judul_buku LIKE '%$key%' 
               OR penulis_buku LIKE '%$key%' 
               OR tahun_terbit LIKE '%$key%'
            ORDER BY tanggal_tambah DESC
        ");

        if($search && mysqli_num_rows($search) > 0){
            echo '<div class="main">';
            echo '<div class="blm" style="grid-column: span 2;">';
            echo '<h2>HASIL PENCARIAN: "' . htmlspecialchars($key) . '"</h2>';
            echo '<div class="set">';
            
            while($buku = mysqli_fetch_assoc($search)) {
                echo '<div class="buku">';
                echo '<p class="tanggal">' . date('l, j F Y', strtotime($buku['tanggal_tambah'])) . '</p>';
                echo '<p><span>Judul Buku :</span> ' . $buku['judul_buku'] . '</p>';
                echo '<p><span>Penulis :</span> ' . $buku['penulis_buku'] . '</p>';
                echo '<p><span>Tahun Terbit :</span> ' . $buku['tahun_terbit'] . '</p>';
                
                if($buku['status'] == 'sudah' && !empty($buku['tanggal_selesai'])){
                    echo '<p><span class="selesai">Tanggal Selesai :</span> ' . date('l, j F Y', strtotime($buku['tanggal_selesai'])) . '</p>';
                }
                
                echo '<div class="btn">';
                echo '<form action="" method="post">';
                echo '<input type="hidden" name="id_buku" value="' . $buku['id_buku'] . '">';
                
                if($buku['status'] == 'belum'){
                    echo '<button type="submit" name="update" class="s">Selesai Baca</button>';
                } else {
                    echo '<button type="button" class="s" disabled style="background-color: #95a5a6; cursor: not-allowed;">Belum Selesai Baca</button>';
                }
                
                echo '<button type="submit" name="delete" class="h">Hapus</button>';
                echo '</form>';
                echo '</div>';
                echo '</div>';
            }
            
            echo '</div></div></div>';
        } else {
            echo '<div class="main">';
            echo '<div class="blm" style="grid-column: span 2;">';
            echo '<h2>HASIL PENCARIAN</h2>';
            echo '<div class="set">';
            echo '<p style="text-align: center; color: #7f8c8d; font-style: italic; padding: 20px;">Tidak ada hasil untuk "' . htmlspecialchars($key) . '"</p>';
            echo '</div></div></div>';
        }
    } else {
    ?>

    <div class="main">
        <div class="blm">
            <h2>Belum Selesai Baca</h2>
            <div class="set">
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM buku WHERE status = 'belum' ORDER BY tanggal_tambah DESC");
                if($result && mysqli_num_rows($result) > 0) {
                    while($buku = mysqli_fetch_assoc($result)) {
                ?>
                <div class="buku">
                    <p class="tanggal"><?= date('l, j F Y', strtotime($buku['tanggal_tambah'])); ?></p>
                    <p><span>Judul Buku :</span> <?= $buku['judul_buku']; ?></p>
                    <p><span>Penulis :</span> <?= $buku['penulis_buku']; ?></p>
                    <p><span>Tahun Terbit :</span> <?= $buku['tahun_terbit']; ?></p>
                    <div class="btn">
                        <form action="" method="post">
                            <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                            <button type="submit" name="update" class="s">Selesai Baca</button>
                            <button type="submit" name="delete" class="h">Hapus</button>
                        </form>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    echo '<p style="text-align: center; color: #7f8c8d; font-style: italic; padding: 20px;">Belum ada buku yang ditambahkan</p>';
                }
                ?>
            </div>
            </div>
        <div class="sdh">
            <h2>Selesai Baca</h2>
            <div class="set">
                <?php
                $result = mysqli_query($koneksi, "SELECT * FROM buku WHERE status = 'sudah' ORDER BY tanggal_selesai DESC");
                if($result && mysqli_num_rows($result) > 0) {
                    while($buku = mysqli_fetch_assoc($result)) {
                ?>
                <div class="buku">
                    <p class="tanggal"><?= date('l, j F Y', strtotime($buku['tanggal_tambah'])); ?></p>
                    <p><span>Judul Buku :</span> <?= $buku['judul_buku']; ?></p>
                    <p><span>Penulis :</span> <?= $buku['penulis_buku']; ?></p>
                    <p><span>Tahun Terbit :</span> <?= $buku['tahun_terbit']; ?></p>
                    <p><span class="selesai">Tanggal Selesai :</span> <?= date('l, j F Y', strtotime($buku['tanggal_selesai'])); ?></p>
                    <div class="btn">
                        <form action="" method="post">
                            <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                            <button type="button" class="s" disabled style="background-color: #95a5a6; cursor: not-allowed;">Belum Selesai Baca</button>
                            <button type="submit" name="delete" class="h">Hapus</button>
                        </form>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    echo '<p style="text-align: center; color: #7f8c8d; font-style: italic; padding: 20px;">Belum ada buku yang selesai dibaca</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <?php } ?>

</body>
</html>