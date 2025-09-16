<?php
include 'koneksi.php';

$key = isset($_GET['search']) ? $_GET['search'] : '';

$result = mysqli_query($koneksi, "
    SELECT * FROM buku 
    WHERE judul_buku LIKE '%$key%' 
       OR penulis_buku LIKE '%$key%' 
       OR tahun_terbit LIKE '%$key%'
");

while($buku = mysqli_fetch_assoc($result)) {
?>
    <div class="buku"> 
        <p><?= $buku['tanggal_tambah']; ?></p>
        <p><span>Judul Buku : </span><?= $buku['judul_buku']; ?></p>
        <p><span>Penulis : </span><?= $buku['penulis_buku']; ?></p>
        <p><span>Tahun Terbit : </span><?= $buku['tahun_terbit']; ?></p>
        <div class="btn">
            <form action="" method="post">
                <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                <button type="submit" name="update" value="<?= $buku['id_buku']; ?>">Selesai Dibaca</button>
                <button type="submit" name="delete" value="<?= $buku['id_buku']; ?>">Hapus</button>
            </form>
        </div>
    </div>
<?php } ?>
 