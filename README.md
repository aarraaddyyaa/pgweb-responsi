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

### 1. Landing Page (Beranda)
![Landing Page](screenshot/beranda.jpg)

### 2. Peta Interaktif & Legenda
![Peta Interaktif](screenshot/peta.jpg)

### 3. Fitur Cek Titik & Analisis Jarak
![Fitur Cek Titik](screenshot/cek_titik.png)

### 4. Tabel Data Pemantauan (MySQL)
![Tabel Data](screenshot/tabel.jpg)
