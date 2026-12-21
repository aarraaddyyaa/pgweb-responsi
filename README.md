# SIAGA LUMPUR LAPINDO, SIDOARJO

## Deskripsi
**Siaga Lusi** adalah WebGIS kebencanaan yang dirancang untuk memantau dan memitigasi risiko semburan lumpur panas di Kecamatan Porong, Sidoarjo. WebGIS ini menyediakan informasi spasial berupa zona jarak indikatif dari pusat semburan (*Multiple Ring Buffer* 0-1 km, 1-2 km, dan 2-3 km) serta status operasional titik fasilitas di sekitar tanggul penahan lumpur.

Fitur utama:
- **Landing Page (`index.html`)**: Halaman beranda berisi latar belakang dan navigasi utama.
- **Peta Interaktif (`peta.php`)**: Peta berbasis Leaflet.js dengan filter status, pencarian lokasi, *zoom* otomatis dari sidebar, lacak lokasi GPS, legenda terpisah (*Zona Jarak Indikatif* dan *Status Operasional Titik*), serta fitur **Cek Titik** untuk menghitung jarak ke pusat semburan dan mencari fasilitas terdekat.
- **Data Tabular (`tabel.php`)**: Daftar seluruh lokasi pemantauan yang terhubung langsung dengan database MySQL.

## Teknologi Pembangun
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Web Mapping**: Leaflet.js & plugin `leaflet.locatecontrol`
- **Backend**: PHP
- **Database**: MySQL (`lokasi_pemantauan`)
- **Map Server**: GeoServer (WMS - layer `lusi:zona_lumpur`)
- **Basemap**: Esri World Imagery (Citra Satelit) & OpenStreetMap

## Sumber Data
- **Titik Lokasi Pemantauan**: Data koordinat dan atribut status operasional di sekitar kawasan lumpur Sidoarjo hasil survey digital (disimpan dalam `lokasi_pemantauan.sql`).
- **Layer Zona Lumpur & Buffer**: Hasil pengolahan *Multiple Ring Buffer* (1 km, 2 km, 3 km) dari titik pusat semburan yang disajikan melalui GeoServer WMS.
- **Citra Satelit & Peta Dasar**: Esri World Imagery dan OpenStreetMap.

## _Screenshoot_

<img width="1600" height="802" alt="beranda" src="https://github.com/user-attachments/assets/5e3b2c3b-f42c-4527-8b99-27c9679165b5" />
<img width="777" height="632" alt="cek_titik" src="https://github.com/user-attachments/assets/58e418f7-5124-4cf2-8765-ef6d97bf6ca6" />
<img width="1600" height="760" alt="tabel" src="https://github.com/user-attachments/assets/022834b6-6a13-40de-9189-67f5a8dd8d06" />
<img width="1600" height="760" alt="peta" src="https://github.com/user-attachments/assets/eeb8e9d1-45fa-4d4e-bacd-55c101cae23f" />
