<?php
$sql = "SELECT * FROM keahlian";
$result = $conn->query($sql);
?>
<h2><i class="fa-solid fa-star"></i>Keahlian</h2>
<div class="keahlian-pills">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="keahlian-pill">
        <?php echo $row['nama_keahlian']; ?> (<?php echo $row['tingkat']; ?>)
    </div>
    <?php endwhile; ?>
</div>
