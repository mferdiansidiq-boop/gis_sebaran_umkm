<?php
/** @var array $wilayah */
/** @var array $web */
/** @var array $umkm */

$wilayahList = is_array($wilayah ?? null) ? $wilayah : [];
$umkmList    = is_array($umkm ?? null) ? $umkm : [];
$webData     = is_array($web ?? null) ? $web : [];

$rawCoord = trim((string) ($webData['coordinat_wilayah'] ?? '-7.25, 109.05'));
$parts    = explode(',', $rawCoord);
$latCenter = isset($parts[0]) && is_numeric(trim($parts[0])) ? (float) trim($parts[0]) : -7.25;
$lngCenter = isset($parts[1]) && is_numeric(trim($parts[1])) ? (float) trim($parts[1]) : 109.05;
$zoomView  = (int) ($webData['zoom_view'] ?? 11);
if ($zoomView < 1 || $zoomView > 19) {
    $zoomView = 11;
}
?>

<style>
  .gis-map-shell {
    position: relative;
    width: 100%;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #cbd5e1;
    box-shadow: 0 14px 34px rgba(15, 23, 42, 0.14);
    background: #1e293b;
  }

  #map {
    width: 100%;
    height: calc(100vh - 150px);
    min-height: 540px;
    max-height: 760px;
    z-index: 1;
  }

  .leaflet-marker-pane img.leaflet-marker-icon,
  .leaflet-shadow-pane img.leaflet-marker-shadow {
    max-width: none !important;
    max-height: none !important;
    object-fit: contain;
    transition: filter 0.18s ease;
  }

  .leaflet-marker-pane img.leaflet-marker-icon:hover {
    filter: drop-shadow(0 8px 14px rgba(15, 23, 42, 0.55)) brightness(1.06);
    cursor: pointer;
  }

  .leaflet-interactive { cursor: pointer; }

  .gis-map-hud {
    position: absolute;
    top: 14px;
    left: 56px;
    z-index: 500;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    pointer-events: none;
  }

  .gis-hud-pill {
    pointer-events: auto;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 13px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.82);
    backdrop-filter: blur(10px);
    color: #f8fafc;
    font-size: 0.82rem;
    font-weight: 600;
    border: 1px solid rgba(255, 255, 255, 0.16);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.24);
  }

  .gis-hud-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 0 4px rgba(52, 211, 153, 0.25);
  }

  .gis-info-drawer {
    position: absolute;
    top: 14px;
    right: 64px;
    z-index: 520;
    width: 300px;
    max-width: calc(100% - 84px);
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(12px);
    border: 1px solid #cbd5e1;
    border-radius: 14px;
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.22);
    padding: 13px 15px;
    display: none;
    color: #0f172a;
  }

  .gis-info-drawer.is-open { display: block; }

  .gis-drawer-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 6px;
  }

  .gis-drawer-close {
    border: 0;
    background: #f1f5f9;
    color: #334155;
    width: 26px;
    height: 26px;
    border-radius: 8px;
    cursor: pointer;
  }

  .gis-legend-box {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 12px 14px;
    min-width: 175px;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.16);
    color: #0f172a;
    font-size: 0.82rem;
  }

  .gis-legend-title {
    font-weight: 700;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin-bottom: 8px;
  }

  .gis-legend-item {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 4px 0;
    font-weight: 600;
    color: #1e293b;
  }

  .gis-legend-item img {
    width: 22px;
    height: 28px;
    object-fit: contain;
  }

  .gis-popup-btn {
    display: inline-block;
    margin-top: 8px;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 600;
    text-decoration: none !important;
    background: #0284c7;
    color: #ffffff !important;
  }
</style>

<div class="gis-map-shell">
  <div class="gis-map-hud">
    <div class="gis-hud-pill"><span class="gis-hud-dot"></span><span>Peta Sebaran UMKM</span></div>
    <div class="gis-hud-pill"><i class="fas fa-store text-info"></i><span><?= count($umkmList) ?> Titik</span></div>
    <div class="gis-hud-pill"><i class="fas fa-draw-polygon text-success"></i><span><?= count($wilayahList) ?> Wilayah</span></div>
  </div>

  <div id="gisInfoDrawer" class="gis-info-drawer" aria-live="polite">
    <div class="gis-drawer-head">
      <div>
        <span id="gisDrawerBadge" class="badge badge-info mb-1">Detail</span>
        <h6 id="gisDrawerTitle" class="mb-0 font-weight-bold">-</h6>
      </div>
      <button type="button" id="gisDrawerClose" class="gis-drawer-close" title="Tutup">&times;</button>
    </div>
    <div id="gisDrawerBody" class="small text-muted mb-2"></div>
    <div id="gisDrawerActions" class="d-flex flex-wrap" style="gap: 6px;"></div>
  </div>

  <div id="map"></div>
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

  try {
    var peta1 = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    });

    var peta2 = L.tileLayer(
      'https://services.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
      { maxZoom: 19, attribution: '&copy; Esri World Imagery' }
    );

    var peta4 = L.tileLayer('https://basemaps.cartocdn.com/dark_all/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; CartoDB'
    });

    var centerLat = <?= json_encode($latCenter) ?>;
    var centerLng = <?= json_encode($lngCenter) ?>;
    var zoomInit  = <?= json_encode($zoomView) ?>;

    var map = L.map('map').setView([centerLat, centerLng], zoomInit);
    peta2.addTo(map);
    peta2.on('tileerror', function () {
      if (!map.hasLayer(peta1)) {
        peta1.addTo(map);
      }
    });

    if (map.getPane('markerPane')) {
      map.getPane('markerPane').style.zIndex = 650;
    }

    var wilayahLayerGroup = L.layerGroup().addTo(map);
    var umkmLayerGroup    = L.layerGroup().addTo(map);

    L.control.layers(
      { "Satellite": peta2, "OpenStreetMap": peta1, "Night": peta4 },
      { "Wilayah / Poligon": wilayahLayerGroup, "Titik UMKM": umkmLayerGroup },
      { position: 'topright' }
    ).addTo(map);

    var markerBaseUrl  = <?= json_encode(rtrim(base_url('marker'), '/') . '/') ?>;
    var wilayahBaseUrl = <?= json_encode(rtrim(base_url('wilayah'), '/') . '/') ?>;

    var legendControl = L.control({ position: 'bottomleft' });
    legendControl.onAdd = function () {
      var div = L.DomUtil.create('div', 'gis-legend-box');
      div.innerHTML =
        '<div class="gis-legend-title"><i class="fas fa-map-pin text-primary"></i> Skala Usaha</div>' +
        '<div class="gis-legend-item"><img src="' + markerBaseUrl + 'Mikro.png" alt="Mikro"><span>Mikro</span></div>' +
        '<div class="gis-legend-item"><img src="' + markerBaseUrl + 'Kecil.png" alt="Kecil"><span>Kecil</span></div>' +
        '<div class="gis-legend-item"><img src="' + markerBaseUrl + 'Menengah.png" alt="Menengah"><span>Menengah</span></div>';
      return div;
    };
    legendControl.addTo(map);

    var drawerEl      = document.getElementById('gisInfoDrawer');
    var drawerBadge   = document.getElementById('gisDrawerBadge');
    var drawerTitle   = document.getElementById('gisDrawerTitle');
    var drawerBody    = document.getElementById('gisDrawerBody');
    var drawerActions = document.getElementById('gisDrawerActions');

    if (drawerEl && document.getElementById('gisDrawerClose')) {
      document.getElementById('gisDrawerClose').addEventListener('click', function () {
        drawerEl.classList.remove('is-open');
      });
    }

    function openDrawer(opts) {
      if (!drawerEl) return;
      drawerBadge.className = 'badge mb-1 ' + (opts.badgeClass || 'badge-info');
      drawerBadge.textContent = opts.badge || 'Detail';
      drawerTitle.textContent = opts.title || '-';
      drawerBody.innerHTML = opts.bodyHtml || '';
      drawerActions.innerHTML = opts.actionsHtml || '';
      drawerEl.classList.add('is-open');
    }

    var activePolygonLayer = null;
    var dataWilayah = <?= json_encode(array_values($wilayahList), JSON_UNESCAPED_UNICODE) ?>;

    dataWilayah.forEach(function (w) {
      if (!w || !w.geojson) return;
      try {
        var geo = typeof w.geojson === 'string' ? JSON.parse(w.geojson) : w.geojson;
        var baseColor = w.warna || '#2563eb';
        var namaWilayah = String(w.nama_wilayah || 'Wilayah');
        var idWilayah = w.id_wilayah ? String(w.id_wilayah) : '';

        var defaultStyle = { color: '#ffffff', weight: 1.8, opacity: 0.92, fillColor: baseColor, fillOpacity: 0.42 };
        var hoverStyle   = { color: '#fde047', weight: 3, fillOpacity: 0.68 };

        var layer = L.geoJSON(geo, {
          style: function () { return defaultStyle; },
          onEachFeature: function (feature, subLayer) {
            subLayer.on('mouseover', function () {
              if (activePolygonLayer !== subLayer) subLayer.setStyle(hoverStyle);
            });
            subLayer.on('mouseout', function () {
              if (activePolygonLayer !== subLayer) subLayer.setStyle(defaultStyle);
            });
            subLayer.on('click', function (e) {
              if (activePolygonLayer && activePolygonLayer !== subLayer) {
                activePolygonLayer.setStyle(defaultStyle);
              }
              activePolygonLayer = subLayer;
              subLayer.setStyle(hoverStyle);

              if (subLayer.getBounds) {
                map.fitBounds(subLayer.getBounds(), { padding: [36, 36], maxZoom: 13 });
              }

              var detailUrl = idWilayah ? wilayahBaseUrl + '/' + encodeURIComponent(idWilayah) : '';
              var popupHtml =
                '<div class="py-1">' +
                  '<strong>' + escHtml(namaWilayah) + '</strong><br>' +
                  '<small class="text-muted">Batas Wilayah Administratif</small>' +
                  (detailUrl ? '<br><a href="' + detailUrl + '" class="gis-popup-btn">Lihat Detail Wilayah</a>' : '') +
                '</div>';

              subLayer.bindPopup(popupHtml).openPopup(e.latlng);
              openDrawer({
                badge: 'Wilayah',
                badgeClass: 'badge-success',
                title: namaWilayah,
                bodyHtml: 'Klik tombol di bawah untuk membuka detail wilayah.',
                actionsHtml:
                  (detailUrl ? '<a href="' + detailUrl + '" class="btn btn-sm btn-primary">Detail Wilayah</a>' : '') +
                  '<button type="button" class="btn btn-sm btn-outline-secondary" id="gisResetZoomBtn">Reset Peta</button>'
              });

              var resetBtn = document.getElementById('gisResetZoomBtn');
              if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                  map.setView([centerLat, centerLng], zoomInit);
                });
              }
            });
          }
        });

        layer.addTo(wilayahLayerGroup);
      } catch (err) {}
    });

    var fallbackBySkala = { '1': 'Mikro.png', '2': 'Kecil.png', '3': 'Menengah.png' };
    var labelBySkala    = { '1': 'Mikro', '2': 'Kecil', '3': 'Menengah' };
    var aliasFile = {
      'mikro': 'Mikro.png', 'kecil': 'Kecil.png', 'menengah': 'Menengah.png',
      'mikro.png': 'Mikro.png', 'kecil.png': 'Kecil.png', 'menengah.png': 'Menengah.png'
    };

    function resolveMarkerFile(u) {
      var raw = (u.marker || u.icon || u.file_marker || u.nama_skala || '').toString().trim();
      if (raw) {
        var clean = raw.replace(/^marker\//i, '');
        var lower = clean.toLowerCase();
        return aliasFile[lower] || clean;
      }
      var skala = (u.id_skala_usaha || u.skala_usaha || u.id_skala || '').toString().trim();
      return fallbackBySkala[skala] || 'Mikro.png';
    }

    var iconCache = {};
    function getMarkerIcon(fileName) {
      if (iconCache[fileName]) return iconCache[fileName];
      var icon = L.icon({
        iconUrl: markerBaseUrl + encodeURIComponent(fileName),
        iconSize: [32, 42],
        iconAnchor: [16, 42],
        popupAnchor: [0, -38]
      });
      iconCache[fileName] = icon;
      return icon;
    }

    var dataUmkm = <?= json_encode(array_values($umkmList), JSON_UNESCAPED_UNICODE) ?>;
    dataUmkm.forEach(function (u) {
      try {
        if (!u || !u.coordinat) return;
        var parts = String(u.coordinat).split(',');
        if (parts.length !== 2) return;
        var lat = parseFloat(parts[0].trim());
        var lng = parseFloat(parts[1].trim());
        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        var fileName   = resolveMarkerFile(u);
        var nama       = String(u.nama_umkm || 'UMKM');
        var skalaKey   = String(u.id_skala_usaha || u.skala_usaha || '').trim();
        var skalaLabel = u.nama_skala || labelBySkala[skalaKey] || 'UMKM';
        var kategori   = u.nama_kategori_umkm || u.kategori || '-';
        var status     = u.status || '-';
        var alamat     = u.alamat || '';
        var gmapsUrl   = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(lat + ',' + lng);

        var popupHtml =
          '<div class="py-1">' +
            '<strong>' + escHtml(nama) + '</strong><br>' +
            '<small class="text-muted">Skala: ' + escHtml(skalaLabel) + ' &bull; ' + escHtml(status) + '</small>' +
            '<br><a href="' + gmapsUrl + '" target="_blank" rel="noopener" class="gis-popup-btn">Buka di Maps</a>' +
          '</div>';

        var marker = L.marker([lat, lng], { icon: getMarkerIcon(fileName), riseOnHover: true }).bindPopup(popupHtml);
        marker.on('click', function () {
          map.panTo([lat, lng], { animate: true });
          openDrawer({
            badge: 'UMKM • ' + skalaLabel,
            badgeClass: 'badge-info',
            title: nama,
            bodyHtml:
              '<div><strong>Kategori:</strong> ' + escHtml(kategori) + '</div>' +
              '<div><strong>Status:</strong> ' + escHtml(status) + '</div>' +
              (alamat ? '<div><strong>Alamat:</strong> ' + escHtml(alamat) + '</div>' : '') +
              '<div class="mt-1"><code>' + lat.toFixed(5) + ', ' + lng.toFixed(5) + '</code></div>',
            actionsHtml: '<a href="' + gmapsUrl + '" target="_blank" rel="noopener" class="btn btn-sm btn-primary">Google Maps</a>'
          });
        });
        marker.addTo(umkmLayerGroup);
      } catch (err) {}
    });

    setTimeout(function () { map.invalidateSize(); }, 150);
  } catch (e) {}
})();
</script>
