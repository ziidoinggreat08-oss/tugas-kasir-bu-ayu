<?php
session_start();
require_once 'db.php'; // Pastikan file db.php ada dan benar

// >>> ROUTER UNTUK SEMUA AKSI (HARUS DI PALING ATAS) <<<
 $page = isset($_GET['page']) ? $_GET['page'] : 'beranda'; // Diubah dari 'dashboard'

// Cek login (kecuali untuk halaman login dan register)
if ($page !== 'login' && $page !== 'login_proses' && !isset($_SESSION['user_id'])) { // Diubah dari 'login_action'
    header("Location: index.php?page=login");
    exit();
}

// Proses Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php?page=login");
    exit();
}

// Jika halaman adalah aksi, jalankan file aksi dan hentikan eksekusi
switch ($page) {
    case 'login_proses': // Diubah dari 'login_action'
        require_once 'login_proses.php'; // Diubah
        exit(); // Hentikan script setelah aksi selesai
    case 'produk_proses': // Diubah dari 'produk_action'
        require_once 'produk_proses.php'; // Diubah
        exit();
    case 'pelanggan_proses': // Diubah dari 'pelanggan_action'
        require_once 'pelanggan_proses.php'; // Diubah
        exit();
    case 'transaksi_proses': // Diubah dari 'transaksi_action'
        require_once 'transaksi_proses.php'; // Diubah
        exit();
    case 'pengguna_proses': // Diubah dari 'user_action'
        require_once 'pengguna_proses.php'; // Diubah
        exit();
}
// >>> AKHIR DARI ROUTER AKSI <<<


// Definisikan semua menu item dan role yang dibutuhkan untuk melihatnya
 $menu_items = [
    'beranda'   => ['title' => 'Beranda', 'icon' => 'bi-speedometer2', 'role' => null], // Diubah dari 'dashboard'
    'produk'    => ['title' => 'Produk', 'icon' => 'bi-box', 'role' => null],
    'pelanggan' => ['title' => 'Pelanggan', 'icon' => 'bi-people', 'role' => null],
    'transaksi' => ['title' => 'Transaksi', 'icon' => 'bi-cart', 'role' => null],
    'laporan'   => ['title' => 'Laporan Stok', 'icon' => 'bi-file-earmark-text', 'role' => null],
    'pengguna'  => ['title' => 'Manajemen User', 'icon' => 'bi-person-gear', 'role' => 'admin'], // Diubah dari 'user'
];

// Fungsi untuk mendapatkan judul halaman
function getPageTitle($page_key) {
    $titles = [
        'login'      => 'Login',
        'beranda'    => 'Beranda', // Diubah dari 'dashboard'
        'produk'     => 'Manajemen Produk',
        'pelanggan'  => 'Manajemen Pelanggan',
        'transaksi'  => 'Transaksi Baru',
        'laporan'    => 'Laporan Stok',
        'pengguna'   => 'Manajemen User', // Diubah dari 'user'
        'struk'      => 'Struk Transaksi'
    ];
    return isset($titles[$page_key]) ? $titles[$page_key] : 'Halaman';
}

// Header HTML (MULAI OUTPUT HTML DARI SINI)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getPageTitle($page); ?> - Sistem Penjualan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- Custom CSS untuk Tampilan Baru -->
    <style>
        html, body {
            height: 100%;
            background-color: #f0f2f5;
        }
        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100%;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #343a40, #212529);
            color: #fff;
            transition: all 0.3s;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            overflow-y: auto;
        }
        .sidebar .sidebar-header {
            padding: 20px;
            text-align: center;
            background: rgba(0,0,0,0.1);
        }
        .sidebar .sidebar-header h3 {
            font-size: 1.5rem;
            margin: 0;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 15px 20px;
            border-radius: 0;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }
        .sidebar .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 15px;
            background: rgba(0,0,0,0.2);
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex-grow: 1;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
        }
        .page-header {
            background-color: #fff;
            padding: 20px 30px;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .content-area {
            flex-grow: 1;
            padding: 30px;
        }
        .content-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 25px;
        }

        /* Mobile Responsiveness */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -250px;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<div class="wrapper">
    <!-- Sidebar -->
    <nav class="sidebar d-none d-lg-block" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="bi bi-shop"></i> Sistem Penjualan</h3>
        </div>
        <ul class="nav flex-column">
            <?php
            $current_page = isset($_GET['page']) ? $_GET['page'] : 'beranda'; // Diubah dari 'dashboard'
            foreach ($menu_items as $page_key => $item) {
                $can_see = false;
                if ($item['role'] === null) {
                    $can_see = true;
                } elseif (isset($_SESSION['level']) && $_SESSION['level'] === $item['role']) {
                    $can_see = true;
                }

                if ($can_see) {
                    $active_class = ($current_page === $page_key) ? 'active' : '';
                    echo '<a class="nav-link ' . $active_class . '" href="index.php?page=' . $page_key . '">';
                    echo '<i class="bi ' . $item['icon'] . '"></i> ' . $item['title'];
                    echo '</a>';
                }
            }
            ?>
        </ul>
        <div class="sidebar-footer">
            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none dropdown-toggle" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> <?php echo $_SESSION['username']; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="index.php?logout=true"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mobile Sidebar (Offcanvas) -->
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header bg-dark text-white">
            <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body bg-dark text-white p-0">
            <ul class="nav flex-column">
                <?php foreach ($menu_items as $page_key => $item) {
                    $can_see = ($item['role'] === null) || (isset($_SESSION['level']) && $_SESSION['level'] === $item['role']);
                    if ($can_see) {
                        $active_class = ($current_page === $page_key) ? 'active' : '';
                        echo '<a class="nav-link ' . $active_class . '" href="index.php?page=' . $page_key . '" data-bs-dismiss="offcanvas">';
                        echo '<i class="bi ' . $item['icon'] . '"></i> ' . $item['title'];
                        echo '</a>';
                    }
                } ?>
            </ul>
            <div class="sidebar-footer mt-auto p-3">
                 <a href="index.php?logout=true" class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar for Mobile -->
        <nav class="navbar navbar-light bg-light d-lg-none">
            <div class="container-fluid">
                <button class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <span class="navbar-brand mb-0 h1">Sistem Penjualan</span>
            </div>
        </nav>

        <!-- Page Header -->
        <div class="page-header">
            <h4 class="mb-0"><?php echo getPageTitle($page); ?></h4>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <div class="content-card">
                <?php
                // >>> ROUTER UNTUK TAMPILAN (HANYA MENAMPILKAN HALAMAN) <<<
                switch ($page) {
                    case 'login':
                        require_once 'login.php';
                        break;
                    case 'beranda': // Diubah dari 'dashboard'
                        require_once 'beranda.php'; // Diubah
                        break;
                    case 'produk':
                        require_once 'produk.php';
                        break;
                    case 'pelanggan':
                        require_once 'pelanggan.php';
                        break;
                    case 'transaksi':
                        require_once 'transaksi.php';
                        break;
                    case 'struk':
                        require_once 'struk.php';
                        break;
                    case 'laporan':
                        require_once 'laporan.php';
                        break;
                    case 'pengguna': // Diubah dari 'user'
                        require_once 'pengguna.php'; // Diubah
                        break;
                    default:
                        echo "<h1>Halaman Tidak Ditemukan</h1>";
                        break;
                }
                ?>
            </div>
        </div>
    </main>
</div>
<?php else: ?>
    <!-- Jika belum login, tampilkan halaman login tanpa sidebar -->
    <div class="container mt-5">
        <?php
        switch ($page) {
            case 'login':
                require_once 'login.php';
                break;
            default:
                // Ini sudah ditangani di atas, tapi sebagai jaga-jaga
                header("Location: index.php?page=login");
                break;
        }
        ?>
    </div>
<?php endif; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>