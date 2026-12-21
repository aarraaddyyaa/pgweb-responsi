<?php
include 'koneksi.php';
/** @var mysqli $conn */
$query = mysqli_query($conn, "SELECT * FROM lokasi_pemantauan ORDER BY FIELD(status, 'Bahaya', 'Waspada', 'Aman'), nama_lokasi ASC");
$data_lokasi = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_lokasi[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siaga Lusi - Peta Pemantauan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.css" />
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            overflow: hidden;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #222;
            background: #fff;
        }

        /* Header datar */
        .topbar {
            height: 44px;
            background: #2b2b2b;
            border-bottom: 1px solid #1a1a1a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
            color: #fff;
        }

        .topbar a.brand {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .topbar nav a {
            color: #d9d9d9;
            text-decoration: none;
            font-size: 12.5px;
            margin-left: 16px;
        }

        .topbar nav a:hover,
        .topbar nav a.active {
            color: #fff;
            text-decoration: underline;
        }

        /* Layout utama */
        .workspace {
            display: flex;
            height: calc(100vh - 44px);
            width: 100%;
        }

        #sidebar {
            width: 290px;
            background: #f5f5f5;
            border-right: 1px solid #ccc;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-controls {
            padding: 10px;
            background: #eaeaea;
            border-bottom: 1px solid #ccc;
        }

        .sidebar-controls input,
        .sidebar-controls select {
            width: 100%;
            padding: 5px 7px;
            font-size: 12px;
            border: 1px solid #aaa;
            border-radius: 0;
            background: #fff;
            color: #222;
        }

        .sidebar-controls input {
            margin-bottom: 6px;
        }

        .summary-line {
            padding: 6px 10px;
            font-size: 11.5px;
            color: #444;
            background: #fff;
            border-bottom: 1px solid #ddd;
        }

        #list-lokasi {
            overflow-y: auto;
            flex: 1;
            background: #fff;
        }

        .lokasi-row {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e5e5;
            cursor: pointer;
        }

        .lokasi-row:hover {
            background: #f0f4f8;
        }

        .lokasi-row .nama {
            font-weight: bold;
            font-size: 12.5px;
            color: #111;
            margin-bottom: 2px;
        }

        .lokasi-row .meta {
            font-size: 11.5px;
            color: #555;
            display: flex;
            justify-content: space-between;
        }

        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 5px;
            vertical-align: middle;
        }

        .sidebar-note {
            padding: 7px 10px;
            font-size: 11px;
            color: #555;
            background: #f5f5f5;
            border-top: 1px solid #ccc;
        }

        /* Peta */
        #map-wrap {
            flex: 1;
            position: relative;
            height: 100%;
        }

        #map {
            width: 100%;
            height: 100%;
        }

        .coord-box {
            position: absolute;
            bottom: 8px;
            left: 8px;
            z-index: 800;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #888;
            padding: 2px 6px;
            font-size: 11px;
            font-family: Consolas, Monaco, monospace;
            color: #111;
            pointer-events: none;
        }

        /* Legenda klasik */
        .legend {
            background: #fff;
            padding: 7px 10px;
            border: 1px solid #888;
            font-size: 11.5px;
            line-height: 1.5;
            color: #222;
        }

        .legend b {
            display: block;
            margin-bottom: 3px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 2px;
        }

        .legend i {
            display: inline-block;
            width: 12px;
            height: 12px;
            margin-right: 6px;
            vertical-align: middle;
            border: 1px solid #555;
        }

        .legend i.dot {
            border-radius: 50%;
            width: 9px;
            height: 9px;
            border: 1px solid #333;
        }

        /* Popup sederhana */
        .leaflet-popup-content-wrapper {
            border-radius: 0;
            border: 1px solid #888;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .leaflet-popup-content {
            margin: 8px 10px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }

        .pop-table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 4px;
        }

        .pop-table td {
            padding: 2px 4px 2px 0;
            vertical-align: top;
            font-size: 11.5px;
        }

        .pop-table td:first-child {
            color: #555;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            #sidebar {
                display: none;
            }
        }
    </style>
</head>

<body>
    <header class="topbar">
        <a href="index.html" class="brand">Siaga Lusi Sidoarjo</a>
        <nav>
            <a href="index.html">Beranda</a>
            <a href="peta.php" class="active">Peta Interaktif</a>
            <a href="tabel.php">Data Pemantauan</a>
        </nav>
    </header>

    <div class="workspace">
        <aside id="sidebar">
            <div class="sidebar-controls">
                <input type="text" id="cariLokasi" placeholder="Cari lokasi atau kecamatan...">
                <select id="filterStatus">
                    <option value="Semua">Semua status</option>
                    <option value="Bahaya">Bahaya</option>
                    <option value="Waspada">Waspada</option>
                    <option value="Aman">Aman</option>
                </select>
            </div>
            <div class="summary-line" id="summaryLine">Memuat data...</div>
            <div id="list-lokasi"></div>
            <div class="sidebar-note">
                Klik lokasi di daftar untuk zoom, atau klik sembarang titik di peta untuk cek jarak ke pusat semburan.
            </div>
        </aside>

        <div id="map-wrap">
            <div id="map"></div>
            <div class="coord-box" id="coordBox">-7.52678, 112.71221</div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.js"></script>
    <script>
        var pusatSemburan = L.latLng(-7.526777, 112.712206);
        var map = L.map('map').setView(pusatSemburan, 13);

        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        });

        var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri'
        }).addTo(map);

        var wmsZona = L.tileLayer.wms('http://localhost:8080/geoserver/wms', {
            layers: 'lusi:zona_lumpur',
            format: 'image/png',
            transparent: true,
            attribution: 'GeoServer WMS'
        }).addTo(map);

        var lokasi = <?php echo json_encode($data_lokasi); ?>;
        var markerGroup = L.layerGroup().addTo(map);
        var analysisGroup = L.layerGroup().addTo(map);

        var listContainer = document.getElementById('list-lokasi');
        var inputCari = document.getElementById('cariLokasi');
        var selectStatus = document.getElementById('filterStatus');
        var summaryLine = document.getElementById('summaryLine');
        var coordBox = document.getElementById('coordBox');

        function getWarna(status) {
            if (status === 'Bahaya') return '#c92a2a';
            if (status === 'Waspada') return '#e67700';
            return '#2b8a3e';
        }

        function getZonaLabel(jarakKm) {
            if (jarakKm <= 1) return 'Radius 1 km (Bahaya)';
            if (jarakKm <= 2) return 'Radius 2 km (Waspada)';
            if (jarakKm <= 3) return 'Radius 3 km (Penyangga)';
            return 'Di luar radius 3 km';
        }

        function renderData() {
            var keyword = inputCari.value.toLowerCase();
            var statusFilter = selectStatus.value;

            markerGroup.clearLayers();
            listContainer.innerHTML = '';

            var filtered = lokasi.filter(function(item) {
                var cocokCari = item.nama_lokasi.toLowerCase().includes(keyword) ||
                    item.kecamatan.toLowerCase().includes(keyword) ||
                    item.kategori.toLowerCase().includes(keyword);
                var cocokStatus = (statusFilter === 'Semua') || (item.status === statusFilter);
                return cocokCari && cocokStatus;
            });

            var countB = 0,
                countW = 0,
                countA = 0;

            filtered.forEach(function(item) {
                if (item.status === 'Bahaya') countB++;
                else if (item.status === 'Waspada') countW++;
                else countA++;

                var latlng = L.latLng(parseFloat(item.latitude), parseFloat(item.longitude));
                var jarakKm = (map.distance(pusatSemburan, latlng) / 1000).toFixed(2);
                var warna = getWarna(item.status);

                var marker = L.circleMarker(latlng, {
                    radius: 7,
                    fillColor: warna,
                    color: '#222',
                    weight: 1,
                    opacity: 1,
                    fillOpacity: 0.9
                }).bindPopup(
                    '<b>' + item.nama_lokasi + '</b>' +
                    '<table class="pop-table">' +
                    '<tr><td>Kategori</td><td>: ' + item.kategori + '</td></tr>' +
                    '<tr><td>Kecamatan</td><td>: ' + item.kecamatan + '</td></tr>' +
                    '<tr><td>Status</td><td>: <b style="color:' + warna + ';">' + item.status + '</b></td></tr>' +
                    '<tr><td>Jarak pusat</td><td>: ' + jarakKm + ' km</td></tr>' +
                    '<tr><td>Koordinat</td><td>: ' + parseFloat(item.latitude).toFixed(5) + ', ' + parseFloat(item.longitude).toFixed(5) + '</td></tr>' +
                    '</table>' +
                    '<div style="margin-top:4px;font-size:11px;color:#444;">' + item.keterangan + '</div>'
                ).addTo(markerGroup);

                var row = document.createElement('div');
                row.className = 'lokasi-row';
                row.innerHTML =
                    '<div class="nama"><span class="status-dot" style="background:' + warna + ';"></span>' + item.nama_lokasi + '</div>' +
                    '<div class="meta"><span>' + item.kategori + '</span><span>' + jarakKm + ' km</span></div>';

                row.addEventListener('click', function() {
                    map.flyTo(latlng, 15, {
                        duration: 0.6
                    });
                    marker.openPopup();
                });

                listContainer.appendChild(row);
            });

            summaryLine.textContent = filtered.length + ' titik (Bahaya: ' + countB + ', Waspada: ' + countW + ', Aman: ' + countA + ')';

            if (filtered.length === 0) {
                listContainer.innerHTML = '<div style="padding:14px 10px;color:#666;font-size:12px;">Lokasi tidak ditemukan.</div>';
            }
        }

        // Klik peta untuk cek jarak & lokasi terdekat
        map.on('click', function(e) {
            analysisGroup.clearLayers();
            var pt = e.latlng;
            var jarakPusat = map.distance(pusatSemburan, pt) / 1000;
            var zona = getZonaLabel(jarakPusat);

            var terdekat = null;
            var jarakTerdekat = Infinity;

            lokasi.forEach(function(item) {
                var tPt = L.latLng(parseFloat(item.latitude), parseFloat(item.longitude));
                var d = map.distance(pt, tPt) / 1000;
                if (d < jarakTerdekat) {
                    jarakTerdekat = d;
                    terdekat = item;
                }
            });

            L.circleMarker(pt, {
                radius: 4,
                fillColor: '#000',
                color: '#fff',
                weight: 1,
                fillOpacity: 1
            }).addTo(analysisGroup);

            L.polyline([pt, pusatSemburan], {
                color: '#222',
                weight: 1.2,
                dashArray: '4, 4'
            }).addTo(analysisGroup);

            var html =
                '<b>Hasil Cek Titik</b>' +
                '<table class="pop-table">' +
                '<tr><td>Koordinat</td><td>: ' + pt.lat.toFixed(5) + ', ' + pt.lng.toFixed(5) + '</td></tr>' +
                '<tr><td>Jarak pusat</td><td>: ' + jarakPusat.toFixed(2) + ' km</td></tr>' +
                '<tr><td>Zonasi</td><td>: ' + zona + '</td></tr>' +
                (terdekat ? '<tr><td>Terdekat</td><td>: ' + terdekat.nama_lokasi + ' (' + jarakTerdekat.toFixed(2) + ' km)</td></tr>' : '') +
                '</table>';

            L.popup().setLatLng(pt).setContent(html).openOn(map);
        });

        // Reset titik hitam & garis putus-putus saat popup ditutup
        map.on('popupclose', function() {
            analysisGroup.clearLayers();
        });

        // Koordinat kursor real-time
        map.on('mousemove', function(e) {
            coordBox.textContent = e.latlng.lat.toFixed(5) + ', ' + e.latlng.lng.toFixed(5);
        });

        inputCari.addEventListener('input', renderData);
        selectStatus.addEventListener('change', renderData);

        renderData();

        L.control.scale({
            metric: true,
            imperial: false,
            position: 'bottomright'
        }).addTo(map);

        L.control.layers({
            "Citra Satelit": satellite,
            "OpenStreetMap": osm
        }, {
            "Zona Lumpur & Buffer (WMS)": wmsZona,
            "Titik Pemantauan (MySQL)": markerGroup
        }, {
            position: 'topright'
        }).addTo(map);

        L.control.locate({
            position: 'topleft',
            strings: {
                title: "Lacak posisi saya"
            }
        }).addTo(map);

        var legend = L.control({
            position: 'bottomright'
        });
        legend.onAdd = function() {
            var div = L.DomUtil.create('div', 'legend');
            div.innerHTML =
                '<b>Zona Jarak Indikatif (Buffer)</b>' +
                '<div><i style="background:rgba(201,42,42,0.45);"></i>0–1 km : Bahaya</div>' +
                '<div><i style="background:rgba(230,119,0,0.45);"></i>1–2 km : Waspada</div>' +
                '<div><i style="background:rgba(43,138,62,0.4);"></i>2–3 km : Penyangga</div>' +
                '<div style="margin-top:6px;"><b>Status Operasional Titik</b></div>' +
                '<div><i class="dot" style="background:#c92a2a;"></i>Bahaya</div>' +
                '<div><i class="dot" style="background:#e67700;"></i>Waspada</div>' +
                '<div><i class="dot" style="background:#2b8a3e;"></i>Aman / Aktif</div>';
            return div;
        };
        legend.addTo(map);
    </script>
</body>

</html>