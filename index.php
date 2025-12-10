<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    // Fetch identity data for title and sidebar
    $sql_identitas = "SELECT * FROM identitas WHERE id=1";
    $result_identitas = $conn->query($sql_identitas);
    $identitas = $result_identitas->fetch_assoc();
    ?>
    <title><?php echo isset($identitas['nama']) ? $identitas['nama'] . ' | CV' : 'My CV'; ?></title>
    
    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Mobile Header with Sidebar Toggle -->
<header class="mobile-header d-md-none">
    <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
    </button>
    <h5 class="mb-0"><?php echo isset($identitas['nama']) ? $identitas['nama'] : 'My CV'; ?></h5>
</header>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky">
                <?php include 'sidebar_profile.php'; ?>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10">
            <div class="content-area">
                <div class="page-section" data-aos="fade-up">
                    <?php
                    $page = isset($_GET['page']) ? $_GET['page'] : 'identitas';

                    switch ($page) {
                        case 'pendidikan':
                            include 'pendidikan.php';
                            break;
                        case 'pengalaman':
                            include 'pengalaman.php';
                            break;
                        case 'organisasi':
                            include 'organisasi.php';
                            break;
                        case 'keahlian':
                            include 'keahlian.php';
                            break;
                        default:
                            include 'identitas.php';
                            break;
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
      duration: 600,
      once: true
  });

  // Handle sidebar open/close for mobile view
  const sidebar = document.getElementById('sidebarMenu');
  if (sidebar) {
      sidebar.addEventListener('show.bs.collapse', function () {
          document.body.classList.add('sidebar-open');
      });
      sidebar.addEventListener('hide.bs.collapse', function () {
          document.body.classList.remove('sidebar-open');
      });
  }
</script>
</body>
</html>