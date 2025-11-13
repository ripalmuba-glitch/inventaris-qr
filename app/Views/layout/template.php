<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasir Berbasis QR</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

    <style>
        :root { --sidebar-width: 260px; --sidebar-bg: #111827; --sidebar-hover: #1f2937; --primary-color: #3b82f6; --text-muted: #9ca3af; --header-height: 64px; }
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; overflow-x: hidden; margin: 0; }
        
        /* SIDEBAR */
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0; background-color: var(--sidebar-bg); z-index: 1050; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); display: flex; flex-direction: column; overflow-y: auto; scrollbar-width: none; }
        #sidebar::-webkit-scrollbar { display: none; }
        .sidebar-header { height: var(--header-height); display: flex; align-items: center; padding: 0 24px; color: white; font-weight: 700; font-size: 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.05); background-color: rgba(0,0,0,0.2); }
        .nav-link { color: var(--text-muted); padding: 12px 24px; font-size: 0.92rem; font-weight: 500; display: flex; align-items: center; transition: all 0.2s ease; border-left: 3px solid transparent; text-decoration: none; margin-bottom: 2px; }
        .nav-link:hover { color: #fff; background-color: var(--sidebar-hover); }
        .nav-link.active { color: white; background-color: rgba(59, 130, 246, 0.1); border-left-color: var(--primary-color); }
        .nav-link i { width: 24px; text-align: center; margin-right: 12px; font-size: 1.1rem; transition: transform 0.2s; }
        .nav-link:hover i { transform: translateX(2px); }
        .sidebar-heading { color: #6b7280; font-size: 0.7rem; text-transform: uppercase; font-weight: 700; padding: 24px 24px 8px; letter-spacing: 1px; }
        
        /* CONTENT */
        #main-content { min-height: 100vh; margin-left: var(--sidebar-width); transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .top-navbar { height: var(--header-height); background: white; border-bottom: 1px solid #e5e7eb; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1040; }
        
        /* RESPONSIVE */
        body.sb-sidenav-toggled #sidebar { transform: translateX(-100%); }
        body.sb-sidenav-toggled #main-content { margin-left: 0; }
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); box-shadow: 10px 0 20px rgba(0,0,0,0.2); }
            #main-content { margin-left: 0 !important; }
            body.sb-sidenav-toggled #sidebar { transform: translateX(0); }
            body.sb-sidenav-toggled #mobile-overlay { display: block; }
        }
        #mobile-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1045; backdrop-filter: blur(2px); }
    </style>
</head>
<body>

<div id="mobile-overlay" onclick="toggleMenu()"></div>

<nav id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                <i class="fa-solid fa-cube fa-sm"></i>
            </div>
            <span>KASIR PRO</span>
        </div>
    </div>

    <div class="d-flex flex-column py-2">
        <a href="<?= base_url('/') ?>" class="nav-link <?= uri_string() == '/' ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-pie"></i> <span>Dashboard</span>
        </a>
        
        <div class="sidebar-heading">Point of Sales</div>
        <a href="<?= base_url('kasir') ?>" class="nav-link <?= strpos(uri_string(), 'kasir') === 0 ? 'active' : '' ?>">
            <i class="fa-solid fa-cash-register text-warning"></i> <span>Menu Kasir</span>
        </a>

        <?php if(session()->get('role') == 'admin'): ?>
            <div class="sidebar-heading">Data Master</div>
            <a href="<?= base_url('barang') ?>" class="nav-link <?= strpos(uri_string(), 'barang') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-box"></i> <span>Data Barang</span>
            </a>
            <a href="<?= base_url('kategori') ?>" class="nav-link <?= strpos(uri_string(), 'kategori') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-tag"></i> <span>Kategori</span>
            </a>
            <a href="<?= base_url('satuan') ?>" class="nav-link <?= strpos(uri_string(), 'satuan') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-scale-balanced"></i> <span>Satuan</span>
            </a>

            <div class="sidebar-heading">Transaksi</div>
            <a href="<?= base_url('transaksi/masuk') ?>" class="nav-link">
                <i class="fa-solid fa-arrow-right-to-bracket text-success"></i> <span>Barang Masuk</span>
            </a>
            <a href="<?= base_url('transaksi/keluar') ?>" class="nav-link">
                <i class="fa-solid fa-arrow-right-from-bracket text-danger"></i> <span>Barang Keluar</span>
            </a>

            <div class="sidebar-heading">Laporan & Setting</div>
            <a href="<?= base_url('laporan') ?>" class="nav-link <?= strpos(uri_string(), 'laporan') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-file-pdf"></i> <span>Laporan Stok</span>
            </a>
            
            <a href="<?= base_url('keuangan') ?>" class="nav-link <?= strpos(uri_string(), 'keuangan') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-sack-dollar text-success"></i> <span>Laba Rugi</span>
            </a>

            <a href="<?= base_url('setting') ?>" class="nav-link <?= strpos(uri_string(), 'setting') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-gear"></i> <span>Pengaturan Toko</span>
            </a>
        <?php endif; ?>
        
        <?php if(session()->get('role') == 'petugas'): ?>
            <div class="sidebar-heading">Informasi</div>
            <a href="<?= base_url('barang') ?>" class="nav-link <?= strpos(uri_string(), 'barang') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-search"></i> <span>Cek Stok Barang</span>
            </a>
        <?php endif; ?>

        <div class="mt-5 px-3 pb-4">
            <a href="<?= base_url('logout') ?>" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center" style="border-color: #374151; color: #9ca3af;">
                <i class="fa-solid fa-power-off me-2"></i> Keluar
            </a>
        </div>
    </div>
</nav>

<div id="main-content">
    <nav class="top-navbar">
        <button class="btn btn-light border-0 rounded-circle shadow-sm" id="sidebarToggle" onclick="toggleMenu()" style="width: 40px; height: 40px;">
            <i class="fa-solid fa-bars text-secondary"></i>
        </button>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                <div class="text-end me-3 d-none d-md-block">
                    <div class="fw-bold" style="font-size: 0.9rem;"><?= session()->get('nama') ?></div>
                    <div class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= session()->get('role') ?></div>
                </div>
                <img src="https://ui-avatars.com/api/?name=<?= session()->get('nama') ?>&background=3b82f6&color=fff" class="rounded-circle shadow-sm" width="38" height="38">
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2">
                <li><a class="dropdown-item small text-danger" href="<?= base_url('logout') ?>"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar</a></li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid p-4">
        <?= $this->renderSection('konten') ?>
    </div>

    <footer class="text-center py-4 text-muted small">
        Copyright &copy; <?= date('Y') ?> Sistem Inventaris Pro. All rights reserved.
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    function toggleMenu() { document.body.classList.toggle('sb-sidenav-toggled'); }
    $(document).ready(function() { $('.datatable').DataTable(); });
</script>

<?= $this->renderSection('script') ?>

</body>
</html>