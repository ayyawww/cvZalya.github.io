<?php
// This file displays the profile information in the sidebar.
?>
<!-- Close button for mobile -->
<button type="button" class="btn-close btn-close-white d-md-none" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-label="Close"></button>

<div class="profile-info">
    <?php 
        $profile_pic_path = 'img/profile/zalya.jpg'; // Default placeholder
        $profile_dir = 'img/profile/';
        $files = glob($profile_dir . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
        if ($files && count($files) > 0) {
            $profile_pic_path = $files[0];
        }
    ?>
    <img src="<?php echo $profile_pic_path; ?>" class="profile-pic" alt="Foto Profil">
    <h4><?php echo $identitas['nama'] ?? 'Nama Anda'; ?></h4>
    <p><?php echo $identitas['tagline'] ?? 'Tagline Anda'; ?></p>
</div>

<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link <?php echo (!isset($_GET['page']) || $_GET['page'] == 'identitas') ? 'active' : ''; ?>" href="?page=identitas">
            <i class="fa-solid fa-user-tie"></i>Identitas
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'pendidikan') ? 'active' : ''; ?>" href="?page=pendidikan">
            <i class="fa-solid fa-graduation-cap"></i>Pendidikan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'pengalaman') ? 'active' : ''; ?>" href="?page=pengalaman">
            <i class="fa-solid fa-briefcase"></i>Pengalaman
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'organisasi') ? 'active' : ''; ?>" href="?page=organisasi">
            <i class="fa-solid fa-users"></i>Organisasi
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'keahlian') ? 'active' : ''; ?>" href="?page=keahlian">
            <i class="fa-solid fa-star"></i>Keahlian
        </a>
    </li>
</ul>

<div class="social-links">
    <a href="<?php echo $identitas['linkedin_url'] ?? '#'; ?>" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
    <a href="<?php echo $identitas['github_url'] ?? '#'; ?>" target="_blank"><i class="fa-brands fa-github"></i></a>
</div>
