<!DOCTYPE html>
<?php
/** @var string $judul */
/** @var string $page */
/** @var string $menu */

$judul    = $judul ?? 'Dashboard';
$menu     = $menu ?? 'dashboard';
$page     = $page ?? '';
$namaUser = session()->get('nama_user') ?? session()->get('nama') ?? 'Admin';
?>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GIS Sebaran_UMKM | <?= esc($judul) ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/fontawesome-free/css/all.min.css">
  <!-- Bootstrap Color Picker -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/dist/css/adminlte.min.css">

  <!-- leaflet -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <!-- jQuery -->
  <script src="<?= base_url('AdminLTE') ?>/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?= base_url('AdminLTE') ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- Select2 -->
  <script src="<?= base_url('AdminLTE') ?>/plugins/select2/js/select2.full.min.js"></script>
  <!-- bootstrap color picker -->
  <script src="<?= base_url('AdminLTE') ?>/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>

  <!-- DataTables  & Plugins -->
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/jszip/jszip.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/pdfmake/pdfmake.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/pdfmake/vfs_fonts.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
  <script src="<?= base_url('AdminLTE') ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

  <!-- AdminLTE App -->
  <script src="<?= base_url('AdminLTE') ?>/dist/js/adminlte.min.js"></script>

  <style>
    :root {
      --gis-sidebar: #0b132b;
      --gis-sidebar-2: #111d3a;
      --gis-accent: #0ea5e9;
      --gis-accent-2: #10b981;
      --gis-bg: #eef4f8;
    }

    html, body {
      overflow-x: hidden;
    }

    .main-header.navbar {
      background: linear-gradient(90deg, #ffffff 0%, #f0f9ff 55%, #ecfdf5 100%);
      border-bottom: 1px solid #dbeafe;
      box-shadow: 0 4px 16px rgba(14, 165, 233, 0.08);
    }

    /* Sidebar UMKM berwarna + bebas horizontal scroll */
    .main-sidebar {
      background:
        radial-gradient(circle at 15% 8%, rgba(14, 165, 233, 0.24), transparent 45%),
        radial-gradient(circle at 85% 92%, rgba(16, 185, 129, 0.18), transparent 48%),
        linear-gradient(180deg, var(--gis-sidebar) 0%, var(--gis-sidebar-2) 100%) !important;
      border-right: 1px solid rgba(125, 211, 252, 0.14);
      overflow-x: hidden;
    }

    .main-sidebar .sidebar {
      overflow-x: hidden !important;
    }

    .brand-link {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
      padding: 0.95rem 1rem !important;
      background: rgba(255, 255, 255, 0.03);
    }

    .brand-link .brand-image {
      width: 34px;
      height: 34px;
      object-fit: cover;
      margin-right: 0.6rem;
      box-shadow: 0 0 0 2px rgba(56, 189, 248, 0.45);
    }

    .brand-text {
      font-weight: 700 !important;
      letter-spacing: 0.25px;
      background: linear-gradient(90deg, #ffffff 0%, #bae6fd 65%, #a7f3d0 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .user-panel {
      padding: 0.85rem 0.75rem !important;
      margin: 0.75rem 0.5rem 0.9rem !important;
      border-radius: 14px;
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(16, 185, 129, 0.1));
      border: 1px solid rgba(125, 211, 252, 0.22) !important;
      position: relative;
      overflow: hidden;
    }

    .user-panel::after {
      content: "";
      position: absolute;
      top: 0;
      left: -120%;
      width: 65%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.14), transparent);
      animation: gisShineLoop 5.5s ease-in-out infinite;
    }

    @keyframes gisShineLoop {
      0%, 72% { left: -120%; }
      100% { left: 160%; }
    }

    .user-panel .image img {
      width: 38px;
      height: 38px;
      object-fit: cover;
      border: 2px solid #34d399;
    }

    .form-control-sidebar {
      background-color: rgba(255, 255, 255, 0.07) !important;
      border: 1px solid rgba(125, 211, 252, 0.2) !important;
      color: #f0f9ff !important;
      border-radius: 10px 0 0 10px !important;
    }

    .form-control-sidebar::placeholder {
      color: #94a3b8 !important;
    }

    .btn-sidebar {
      background: linear-gradient(135deg, #0284c7, #0d9488) !important;
      border: 0 !important;
      color: #ffffff !important;
      border-radius: 0 10px 10px 0 !important;
    }

    .sidebar-dark-primary .nav-sidebar > .nav-item {
      margin-bottom: 4px;
    }

    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link {
      position: relative;
      border-radius: 11px;
      padding: 0.64rem 0.85rem;
      color: #cbd5e1;
      overflow: hidden;
      transition: transform 0.2s ease, color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    /* Warna ikon khas per modul UMKM */
    .nav-item .nav-link[href*="Admin"] .nav-icon,
    .nav-item .nav-link[href$="Admin"] .nav-icon { color: #38bdf8; }
    .nav-item .nav-link[href*="Wilayah"] .nav-icon { color: #34d399; }
    .nav-item .nav-link[href*="skala-usaha"] .nav-icon { color: #fbbf24; }
    .nav-item .nav-link[href*="umkm"] .nav-icon { color: #fb7185; }
    .nav-item .nav-link[href*="User"] .nav-icon { color: #a78bfa; }
    .nav-item .nav-link[href*="Setting"] .nav-icon { color: #2dd4bf; }

    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover {
      background: linear-gradient(90deg, rgba(14, 165, 233, 0.2), rgba(16, 185, 129, 0.14)) !important;
      color: #ffffff !important;
      transform: translateX(4px);
    }

    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover .nav-icon {
      transform: scale(1.16) rotate(-5deg);
      filter: drop-shadow(0 0 6px currentColor);
    }

    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
      background: linear-gradient(90deg, #0284c7 0%, #0d9488 100%) !important;
      color: #ffffff !important;
      font-weight: 600;
      box-shadow: 0 8px 20px rgba(14, 165, 233, 0.35);
    }

    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active .nav-icon {
      color: #ffffff !important;
    }

    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active::before {
      content: "";
      position: absolute;
      left: 0;
      top: 18%;
      bottom: 18%;
      width: 4px;
      border-radius: 0 6px 6px 0;
      background: #fde047;
      box-shadow: 0 0 10px #fde047;
    }

    .content-wrapper {
      background:
        radial-gradient(circle at 92% 6%, rgba(16, 185, 129, 0.09), transparent 34%),
        radial-gradient(circle at 12% 18%, rgba(14, 165, 233, 0.1), transparent 38%),
        var(--gis-bg) !important;
    }

    .content-header h1 {
      font-weight: 800;
      color: #0f172a;
      font-size: 1.5rem;
      position: relative;
      display: inline-block;
    }

    .content-header h1::after {
      content: "";
      display: block;
      width: 44px;
      height: 3px;
      margin-top: 4px;
      border-radius: 999px;
      background: linear-gradient(90deg, #0284c7, #10b981, #f59e0b);
    }

    @keyframes gisFadeUp {
      from {
        opacity: 0;
        transform: translateY(14px) scale(0.99);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .content .row > [class*="col-"],
    .content .card {
      animation: gisFadeUp 0.48s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .btn-logout {
      color: #e11d48 !important;
      font-weight: 600;
      border-radius: 9px;
      padding: 6px 12px !important;
      transition: background-color 0.18s ease, transform 0.18s ease;
    }

    .btn-logout:hover {
      background-color: #ffe4e6;
      transform: translateY(-1px);
    }

    .main-footer {
      background: linear-gradient(90deg, #ffffff 0%, #f8fafc 100%);
      border-top: 1px solid #e2e8f0;
      font-size: 0.85rem;
      color: #64748b;
    }

    @media (prefers-reduced-motion: reduce) {
      .user-panel::after,
      .content .row > [class*="col-"],
      .content .card,
      .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link,
      .btn-logout {
        animation: none !important;
        transition: none !important;
      }
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= base_url('Admin') ?>" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= base_url() ?>" target="_blank" class="nav-link">Lihat Peta</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">
      <li class="nav-item mr-2">
        <a href="<?= base_url('auth/logout') ?>" class="nav-link btn-logout">
          <i class="fas fa-sign-out-alt mr-1"></i> Log Out
        </a>
      </li>
    </ul>
  </nav>

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('Admin') ?>" class="brand-link d-flex align-items-center">
      <img src="<?= base_url('AdminLTE/dist/img/user1.png') ?>" alt="User Logo" class="brand-image img-circle elevation-3" style="opacity: .95">
      <span class="brand-text font-weight-light">GIS Sebaran UMKM</span>
    </a>

    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <img src="<?= base_url('AdminLTE') ?>/dist/img/avatar5.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="<?= base_url('Admin') ?>" class="d-block text-white font-weight-bold"><?= esc($namaUser) ?></a>
          <small class="text-success"><i class="fas fa-circle mr-1" style="font-size: 7px;"></i>Administrator</small>
        </div>
      </div>

      <div class="form-inline mb-2 px-1">
        <div class="input-group w-100" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Cari menu UMKM..." aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar" type="button">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?= base_url('Admin') ?>" class="nav-link <?= $menu == 'dashboard' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?= base_url('Wilayah') ?>" class="nav-link <?= $menu == 'wilayah' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>Wilayah</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?= base_url('skala-usaha') ?>" class="nav-link <?= $menu == 'skalausaha' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-chart-line"></i>
              <p>Skala Usaha</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?= base_url('umkm') ?>" class="nav-link <?= $menu == 'umkm' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-store"></i>
              <p>Umkm</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?= base_url('User') ?>" class="nav-link <?= $menu == 'user' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>User</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="<?= base_url('Admin/Setting') ?>" class="nav-link <?= $menu == 'setting' ? 'active' : '' ?>">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Setting</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2 align-items-center">
          <div class="col-sm-6">
            <h1 class="m-0"><?= esc($judul) ?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right mb-0">
              <li class="breadcrumb-item"><a href="<?= base_url('Admin') ?>">Home</a></li>
              <li class="breadcrumb-item active"><?= esc($judul) ?></li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content pb-4">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <?php
            if ($page) {
                echo view($page);
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">
      Sistem Informasi Geografis UMKM
    </div>
    <strong>Copyright &copy; <?= date('Y') ?> <a href="<?= base_url('Admin') ?>">GIS Sebaran UMKM</a>.</strong> All rights reserved.
  </footer>
</div>
</body>
</html>
