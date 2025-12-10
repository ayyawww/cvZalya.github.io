<?php
$sql = "SELECT * FROM identitas WHERE id=1";
$result = $conn->query($sql);
$data = $result->fetch_assoc();
?>
<h2><i class="fa-solid fa-user-tie"></i>Identitas Pribadi</h2>
<table class="table table-borderless identitas-table">
    <tbody>
        <tr>
            <th>Nama</th>
            <td>: <?php echo $data['nama']; ?></td>
        </tr>
        <tr>
            <th>Tempat, Tgl Lahir</th>
            <td>: <?php echo $data['ttl']; ?></td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>: <?php echo $data['alamat']; ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td>: <?php echo $data['email']; ?></td>
        </tr>
        <tr>
            <th>Telepon</th>
            <td>: <?php echo $data['telepon']; ?></td>
        </tr>
    </tbody>
</table>

<hr class="my-4">

<h4>Tentang Saya</h4>
<p class="text-muted">
    <?php echo $data['tentang_saya'] ?? 'Saya adalah seorang siswi di SMKN 1 Bawang, Banjarnegara, Saya berada dijurusan PPLG (Pengambangan Perangkat Lunak Dan Gim) yang tertuju pada kelas RPl (Rekayasa Perangkat Lunak).'; ?>
</p> 