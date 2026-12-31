<?php
/**
 * @var int|string|array|null $total_umkm
 * @var int|string|array|null $total_wilayah
 * @var int|string|array|null $total_kategori
 * @var int|string|array|null $total_user
 * @var array|null $umkm_terbaru
 */

$total_umkm     = (int) (is_scalar($total_umkm ?? 0) ? $total_umkm : 0);
$total_wilayah  = (int) (is_scalar($total_wilayah ?? 0) ? $total_wilayah : 0);
$total_kategori = (int) (is_scalar($total_kategori ?? 0) ? $total_kategori : 0);
$total_user     = (int) (is_scalar($total_user ?? 0) ? $total_user : 0);
$umkm_terbaru   = is_array($umkm_terbaru ?? null) ? $umkm_terbaru : [];

$labelSkala = static function ($skala): array {
    $key = trim((string) $skala);
    return match ($key) {
        '1'     => ['label' => 'Mikro', 'class' => 'badge-info'],
        '2'     => ['label' => 'Kecil', 'class' => 'badge-success'],
        '3'     => ['label' => 'Menengah', 'class' => 'badge-warning'],
        default => ['label' => $key !== '' ? $key : '-', 'class' => 'badge-secondary'],
    };
};
?>

<style>
  .gis-kpi {
    position: relative;
    border-radius: 16px;
    padding: 1.2rem 1.3rem 0;
    color: #ffffff;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 12px 26px rgba(15, 23, 42, 0.14);
    animation: gisCardPop 0.52s cubic-bezier(0.22, 1, 0.36, 1) both;
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
  }

  .gis-kpi:hover {
    transform: translateY(-6px) scale(1.015);
    box-shadow: 0 20px 36px rgba(15, 23, 42, 0.22);
  }

  /* Efek cahaya sapuan (shimmer) saat hover */
  .gis-kpi::before {
    content: "";
    position: absolute;
    top: -30%;
    left: -90%;
    width: 55%;
    height: 170%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.34), transparent);
    transform: rotate(18deg);
    transition: left 0.65s ease;
    pointer-events: none;
  }

  .gis-kpi:hover::before {
    left: 145%;
  }

  .gis-kpi--info    { background: linear-gradient(135deg, #0369a1 0%, #0ea5e9 55%, #22d3ee 100%); animation-delay: 0.04s; }
  .gis-kpi--success { background: linear-gradient(135deg, #047857 0%, #10b981 55%, #34d399 100%); animation-delay: 0.11s; }
  .gis-kpi--warning { background: linear-gradient(135deg, #b45309 0%, #f59e0b 58%, #fbbf24 100%); animation-delay: 0.18s; }
  .gis-kpi--slate   { background: linear-gradient(135deg, #4338ca 0%, #6366f1 55%, #8b5cf6 100%); animation-delay: 0.25s; }

  @keyframes gisCardPop {
    from {
      opacity: 0;
      transform: translateY(18px) scale(0.96);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .gis-kpi-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
    padding-bottom: 1.05rem;
    position: relative;
    z-index: 1;
  }

  .gis-kpi-num {
    font-size: 2.15rem;
    font-weight: 800;
    line-height: 1.05;
    font-variant-numeric: tabular-nums;
    margin: 0;
    text-shadow: 0 2px 10px rgba(15, 23, 42, 0.2);
  }

  .gis-kpi-label {
    font-size: 0.9rem;
    font-weight: 500;
    opacity: 0.95;
    margin: 0.3rem 0 0;
  }

  .gis-kpi-icon {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
    transition: transform 0.28s ease;
  }

  .gis-kpi:hover .gis-kpi-icon {
    transform: rotate(-8deg) scale(1.1);
  }

  .gis-kpi-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 0 -1.3rem;
    padding: 0.6rem 1.3rem;
    font-size: 0.82rem;
    font-weight: 600;
    color: #ffffff !important;
    background: rgba(15, 23, 42, 0.18);
    text-decoration: none !important;
    position: relative;
    z-index: 1;
    transition: background-color 0.2s ease;
  }

  .gis-kpi-footer:hover {
    background: rgba(15, 23, 42, 0.3);
  }

  .gis-kpi-footer i {
    transition: transform 0.2s ease;
  }

  .gis-kpi-footer:hover i {
    transform: translateX(4px);
  }

  .gis-panel {
    border: 1px solid #dbeafe;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 10px 26px rgba(2, 132, 199, 0.06);
    overflow: hidden;
  }

  .gis-panel-header {
    padding: 1rem 1.35rem;
    background: linear-gradient(90deg, #f8fafc 0%, #f0f9ff 65%, #ecfdf5 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
  }

  .gis-pulse-dot {
    width: 9px;
    height: 9px;
    border-radius: 999px;
    background: #10b981;
    display: inline-block;
    margin-right: 6px;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: gisPulse 2s infinite;
  }

  @keyframes gisPulse {
    0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
  }

  .gis-table thead th {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #475569;
    background: #f8fafc;
    border-top: 0;
    padding: 0.8rem 1.35rem;
  }

  .gis-table tbody tr {
    transition: transform 0.16s ease, background-color 0.16s ease;
  }

  .gis-table tbody tr:hover {
    background-color: #f0f9ff !important;
    transform: translateX(3px);
  }

  .gis-table tbody td {
    padding: 0.85rem 1.35rem;
    vertical-align: middle;
    border-color: #f1f5f9;
  }

  @media (prefers-reduced-motion: reduce) {
    .gis-kpi,
    .gis-kpi::before,
    .gis-pulse-dot,
    .gis-table tbody tr {
      animation: none !important;
      transition: none !important;
    }
  }
</style>

<div class="row">
  <div class="col-lg-3 col-6 mb-3">
    <div class="gis-kpi gis-kpi--info">
      <div class="gis-kpi-top">
        <div>
          <h3 class="gis-kpi-num"><?= esc((string) $total_umkm) ?></h3>
          <p class="gis-kpi-label">Total UMKM</p>
        </div>
        <div class="gis-kpi-icon"><i class="fas fa-store"></i></div>
      </div>
      <a href="<?= base_url('umkm') ?>" class="gis-kpi-footer">
        <span>Kelola data</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6 mb-3">
    <div class="gis-kpi gis-kpi--success">
      <div class="gis-kpi-top">
        <div>
          <h3 class="gis-kpi-num"><?= esc((string) $total_wilayah) ?></h3>
          <p class="gis-kpi-label">Wilayah / Poligon</p>
        </div>
        <div class="gis-kpi-icon"><i class="fas fa-draw-polygon"></i></div>
      </div>
      <a href="<?= base_url('Wilayah') ?>" class="gis-kpi-footer">
        <span>Lihat wilayah</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6 mb-3">
    <div class="gis-kpi gis-kpi--warning">
      <div class="gis-kpi-top">
        <div>
          <h3 class="gis-kpi-num"><?= esc((string) $total_kategori) ?></h3>
          <p class="gis-kpi-label">Skala Usaha</p>
        </div>
        <div class="gis-kpi-icon"><i class="fas fa-chart-line"></i></div>
      </div>
      <a href="<?= base_url('skala-usaha') ?>" class="gis-kpi-footer">
        <span>Atur skala</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>

  <div class="col-lg-3 col-6 mb-3">
    <div class="gis-kpi gis-kpi--slate">
      <div class="gis-kpi-top">
        <div>
          <h3 class="gis-kpi-num"><?= esc((string) $total_user) ?></h3>
          <p class="gis-kpi-label">Pengguna Admin</p>
        </div>
        <div class="gis-kpi-icon"><i class="fas fa-users-cog"></i></div>
      </div>
      <a href="<?= base_url('User') ?>" class="gis-kpi-footer">
        <span>Kelola user</span>
        <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<div class="gis-panel mb-4">
  <div class="gis-panel-header">
    <div>
      <h3 class="card-title mb-0 font-weight-bold text-dark">
        <i class="fas fa-map-marked-alt text-info mr-2"></i>Ringkasan Sebaran UMKM
      </h3>
      <small class="text-muted">
        <span class="gis-pulse-dot"></span>Sistem GIS aktif &amp; siap dipantau
      </small>
    </div>
    <a href="<?= base_url() ?>" target="_blank" class="btn btn-sm btn-info px-3 shadow-sm">
      <i class="fas fa-external-link-alt mr-1"></i> Buka Peta Publik
    </a>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">
      Kelola titik lokasi UMKM, batas poligon wilayah, skala usaha, serta konfigurasi peta dari satu panel.
    </p>
    <div class="d-flex flex-wrap">
      <a href="<?= base_url('umkm/input') ?>" class="btn btn-success btn-sm mr-2 mb-2 px-3 shadow-sm">
        <i class="fas fa-plus mr-1"></i> Tambah UMKM
      </a>
      <a href="<?= base_url('Wilayah') ?>" class="btn btn-outline-info btn-sm mr-2 mb-2 px-3">
        <i class="fas fa-layer-group mr-1"></i> Cek Wilayah
      </a>
      <a href="<?= base_url('Admin/Setting') ?>" class="btn btn-outline-secondary btn-sm mb-2 px-3">
        <i class="fas fa-sliders-h mr-1"></i> Pengaturan Web
      </a>
    </div>
  </div>
</div>

<?php if (!empty($umkm_terbaru)): ?>
<div class="gis-panel">
  <div class="gis-panel-header">
    <h3 class="card-title mb-0 font-weight-bold text-dark">
      <i class="fas fa-clock text-warning mr-2"></i>Data UMKM Terbaru
    </h3>
    <a href="<?= base_url('umkm') ?>" class="btn btn-sm btn-outline-primary">Lihat semua</a>
  </div>
  <div class="table-responsive">
    <table class="table gis-table text-nowrap mb-0">
      <thead>
        <tr>
          <th>Nama Usaha</th>
          <th>Kategori</th>
          <th>Skala</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($umkm_terbaru as $row): ?>
        <?php
          $rowArr = is_array($row) ? $row : [];
          $skala  = $labelSkala($rowArr['skala_usaha'] ?? '');
        ?>
        <tr>
          <td class="font-weight-bold text-dark"><?= esc((string) ($rowArr['nama_umkm'] ?? '-')) ?></td>
          <td><span class="badge badge-light border px-2 py-1"><?= esc((string) ($rowArr['kategori'] ?? '-')) ?></span></td>
          <td><span class="badge <?= esc($skala['class']) ?> px-2 py-1"><?= esc($skala['label']) ?></span></td>
          <td class="text-muted"><?= esc((string) ($rowArr['status'] ?? '-')) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<script>
  (function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }

    const counters = document.querySelectorAll('.gis-kpi-num');
    counters.forEach(function (el) {
      const target = parseInt(el.textContent.replace(/\D/g, ''), 10);
      if (Number.isNaN(target) || target === 0) return;

      const duration = 720;
      const start = performance.now();

      function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(target * eased);
        if (progress < 1) {
          requestAnimationFrame(tick);
        }
      }

      el.textContent = '0';
      requestAnimationFrame(tick);
    });
  })();
</script>
