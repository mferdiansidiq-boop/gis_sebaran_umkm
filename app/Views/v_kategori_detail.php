<?php
/** @var array $kategoriDetail */
/** @var array $umkm */
/** @var array $web */

$katInfo     = is_array($kategoriDetail ?? null) ? $kategoriDetail : [];
$umkmList    = is_array($umkm ?? null) ? $umkm : [];
$webData     = is_array($web ?? null) ? $web : [];
$namaKat     = (string) ($katInfo['nama_kategori_umkm'] ?? $katInfo['kategori'] ?? 'Kategori UMKM');
$rawCoord    = trim((string) ($webData['coordinat_wilayah'] ?? '-7.25, 109.05'));
$parts       = explode(',', $rawCoord);
$latCenter   = isset($parts[0]) && is_numeric(trim($parts[0])) ? (float) trim($parts[0]) : -7.25;
$lngCenter   = isset($parts[1]) && is_numeric(trim($parts[1])) ? (float) trim($parts[1]) : 109.05;
$zoomView    = (int) ($webData['zoom_view'] ?? 11);
?>

<style>
  .gis-kat-header {
    background: linear-gradient(90deg, #ffffff 0%, #f0f9ff 60%, #ecfdf5 100%);
    border: 1px solid #dbeafe;
    border-radius: 16px;
    padding: 1.15rem 1.35rem;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
    margin-bottom: 1rem;
  }

  .gis-kat-map {
    width: 100%;
    height: 430px;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    overflow: hidden;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
  }

  .leaflet-marker-pane img.leaflet-marker-icon,
  .leaflet-shadow-pane img.leaflet-marker-shadow {
    max-width: none !important;
    max-height: none !important;
    object-fit: contain;
  }

  .gis-kat-card {
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    overflow: hidden;
  }
</style>

<div class="gis-kat-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
  <div>
    <span class="badge badge-info mb-1">Kategori UMKM</span>
    <h3 class="mb-0 font-weight-bold text-dark"><?= esc($namaKat) ?></h3>
    <small class="text-muted">Menampilkan <?= count($umkmList) ?> usaha terdaftar pada kategori ini</small>
  </div>
  <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-primary px-3">
    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Peta Utama
  </a>
</div>

<div id="mapKategori" class="gis-kat-map mb-4"></div>

<div class="gis-kat-card">
  <div class="card-header bg-white border-bottom">
    <h5 class="mb-0 font-weight-bold"><i class="fas fa-store text-info mr-2"></i>Daftar UMKM</h5>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="bg-light">
        <tr>
          <th style="width: 56px;">#</th>
          <th>Nama Usaha</th>
          <th>Skala</th>
          <th>Status</th>
          <th>Koordinat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($umkmList)): ?>
          <?php foreach ($umkmList as $i => $u): ?>
            <?php
              $row     = is_array($u) ? $u : [];
              $coord   = trim((string) ($row['coordinat'] ?? ''));
              $gmaps   = $coord !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($coord) : '';
            ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="font-weight-bold text-dark"><?= esc((string) ($row['nama_umkm'] ?? '-')) ?></td>
              <td><span class="badge badge-secondary"><?= esc((string) ($row['nama_skala'] ?? $row['skala_usaha'] ?? '-')) ?></span></td>
              <td class="text-muted"><?= esc((string) ($row['status'] ?? '-')) ?></td>
              <td><code><?= esc($coord !== '' ? $coord : '-') ?></code></td>
              <td>
                <?php if ($gmaps !== ''): ?>
                  <a href="<?= esc($gmaps) ?>" target="_blank" rel="noopener" class="btn btn-xs btn-outline-primary">
                    Maps
                  </a>
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-4">Belum ada data UMKM untuk kategori ini.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  if (typeof L === 'undefined') return;

  function escHtml(v) {
    return String(v ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  var map = L.map('mapKategori').setView([<?= json_encode($latCenter) ?>, <?= json_encode($lngCenter) ?>], <?= json_encode($zoomView) ?>);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  var markerBaseUrl = <?= json_encode(rtrim(base_url('marker'), '/') . '/') ?>;
  var fallbackBySkala = { '1': 'Mikro.png', '2': 'Kecil.png', '3': 'Menengah.png' };
  var dataUmkm = <?= json_encode(array_values($umkmList), JSON_UNESCAPED_UNICODE) ?>;
  var bounds = [];

  dataUmkm.forEach(function (u) {
    if (!u || !u.coordinat) return;
    var parts = String(u.coordinat).split(',');
    if (parts.length !== 2) return;
    var lat = parseFloat(parts[0].trim());
    var lng = parseFloat(parts[1].trim());
    if (Number.isNaN(lat) || Number.isNaN(lng)) return;

    var skala = String(u.id_skala_usaha || u.skala_usaha || '').trim();
    var file  = fallbackBySkala[skala] || 'Mikro.png';
    var icon  = L.icon({
      iconUrl: markerBaseUrl + encodeURIComponent(file),
      iconSize: [32, 42],
      iconAnchor: [16, 42],
      popupAnchor: [0, -38]
    });

    L.marker([lat, lng], { icon: icon })
      .bindPopup('<strong>' + escHtml(u.nama_umkm || 'UMKM') + '</strong><br><small>' + escHtml(u.status || '') + '</small>')
      .addTo(map);

    bounds.push([lat, lng]);
  });

  if (bounds.length > 0) {
    map.fitBounds(bounds, { padding: [32, 32], maxZoom: 14 });
  }
})();
</script>
