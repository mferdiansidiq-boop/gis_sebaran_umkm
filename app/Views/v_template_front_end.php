<!DOCTYPE html>
<?php
/** @var string $judul */
/** @var string $page */
/** @var string $menu */
/** @var array $wilayah */
/** @var array $kategori */

$judul    = $judul ?? 'Peta Sebaran UMKM';
$page     = $page ?? '';
$wilayah  = is_array($wilayah ?? null) ? $wilayah : [];
$kategori = is_array($kategori ?? null) ? $kategori : [];
?>

<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GIS Sebaran_UMKM | <?= esc($judul) ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('AdminLTE') ?>/dist/css/adminlte.min.css">

  <!-- Leaflet -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <style>
    .main-header.navbar {
      background: linear-gradient(90deg, #ffffff 0%, #f0f9ff 60%, #ecfdf5 100%);
      border-bottom: 1px solid #dbeafe;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    }

    .navbar-brand img {
      object-fit: cover;
      border-radius: 10px;
    }

    .content-wrapper {
      background:
        radial-gradient(circle at 90% 10%, rgba(16, 185, 129, 0.08), transparent 36%),
        radial-gradient(circle at 10% 15%, rgba(14, 165, 233, 0.09), transparent 40%),
        #eef4f8 !important;
    }

    .main-footer {
      background-color: #ffffff;
      border-top: 1px solid #e2e8f0;
      font-size: 0.85rem;
      color: #64748b;
    }
  </style>
</head>

<body class="hold-transition sidebar-collapse layout-top-nav">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container-fluid px-3 px-md-4">
      <a href="<?= base_url('/') ?>" class="navbar-brand d-flex align-items-center">
        <img src="<?= base_url('AdminLTE/dist/img/user1.png') ?>" class="mr-2" height="40" width="48" alt="Logo">
        <span class="font-weight-bold text-dark">GIS Sebaran UMKM</span>
      </a>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a href="<?= base_url('/') ?>" class="nav-link font-weight-semibold">Home</a>
          </li>

          <!-- Dropdown Wilayah -->
          <li class="nav-item dropdown">
            <a id="dropdownWilayah" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle">Wilayah</a>
            <ul aria-labelledby="dropdownWilayah" class="dropdown-menu border-0 shadow">
              <?php foreach ($wilayah as $w) : ?>
                <li><a href="<?= base_url('wilayah/' . esc((string) ($w['id_wilayah'] ?? ''))) ?>" class="dropdown-item"><?= esc((string) ($w['nama_wilayah'] ?? '')) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>

          <!-- Dropdown UMKM -->
          <li class="nav-item dropdown">
            <a id="dropdownUmkm" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle">UMKM</a>
            <ul aria-labelledby="dropdownUmkm" class="dropdown-menu border-0 shadow">
              <?php foreach ($kategori as $k) : ?>
                <li><a href="<?= base_url('home/kategori/' . esc((string) ($k['id_kategori_umkm'] ?? ''))) ?>" class="dropdown-item"><?= esc((string) ($k['nama_kategori_umkm'] ?? '')) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
        </ul>
      </div>

      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <li class="nav-item">
          <a class="btn btn-sm btn-primary px-3" href="<?= base_url('login') ?>">
            <i class="fas fa-sign-in-alt mr-1"></i> Login
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content pt-3 pb-3">
      <div class="container-fluid">
        <?php if ($page) { echo view($page); } ?>
      </div>
    </div>
  </div>

  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">Sistem Informasi Geografis UMKM</div>
    <strong>Copyright &copy; <?= date('Y') ?> <a href="<?= base_url('/') ?>">GIS Sebaran UMKM</a>.</strong> All rights reserved.
  </footer>
</div>

<!-- Scripts -->
<script src="<?= base_url('AdminLTE') ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url('AdminLTE') ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('AdminLTE') ?>/dist/js/adminlte.min.js"></script>
</body>
</html>
