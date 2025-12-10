<?php
$sql = "SELECT * FROM pendidikan ORDER BY tahun_selesai DESC";
$result = $conn->query($sql);
?>
<h2><i class="fa-solid fa-graduation-cap"></i>Riwayat Pendidikan</h2>
<div class="styled-list">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="list-item">
        <h5><?php echo $row['institusi']; ?></h5>
        <p><?php echo $row['jenjang']; ?> | <?php echo $row['tahun_mulai']; ?> - <?php echo $row['tahun_selesai']; ?></p>
    </div>
    <?php endwhile; ?>
</div>