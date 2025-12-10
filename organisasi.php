<?php
$sql = "SELECT * FROM organisasi ORDER BY tahun_selesai DESC";
$result = $conn->query($sql);
?>
<h2><i class="fa-solid fa-users"></i>Pengalaman Organisasi</h2>
<div class="styled-list">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="list-item">
        <h5><?php echo $row['nama_organisasi']; ?></h5>
        <p><?php echo $row['jabatan']; ?> | <?php echo $row['tahun_mulai']; ?> - <?php echo $row['tahun_selesai']; ?></p>
    </div>
    <?php endwhile; ?>
</div>