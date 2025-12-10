<?php
$sql = "SELECT * FROM pengalaman ORDER BY tahun_mulai DESC";
$result = $conn->query($sql);
?>
<h2><i class="fa-solid fa-briefcase"></i>Pengalaman</h2>
<div class="timeline">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="timeline-item">
        <h5><?php echo $row['posisi']; ?></h5>
        <h6><?php echo $row['tempat']; ?> | <?php echo $row['tahun_mulai']; ?> - <?php echo $row['tahun_selesai']; ?></h6>
        <p><?php echo $row['deskripsi']; ?></p>
        <?php 
            $image_path = 'https://placehold.co/400x200/e2e8f0/64748b?text=Bukti+Pengalaman'; // Default placeholder
            if (!empty($row['bukti_foto'])) {
                $local_path = 'img/pengalaman/' . $row['bukti_foto'];
                $image_path = $local_path;
            }
        ?>
        <img src="<?php echo $image_path; ?>" alt="Bukti untuk <?php echo $row['posisi']; ?>">
    </div>
    <?php endwhile; ?>
</div>