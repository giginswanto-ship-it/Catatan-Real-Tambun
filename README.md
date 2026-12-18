# 🏪 SISTEM PENCATATAN KEUANGAN & SISA BUDGET BUKA TOKO TAMBUN

Sistem pencatatan lengkap ini dirancang khusus untuk memonitor **Uang Masuk (Modal)**, **Uang Keluar (berdasarkan Kategori & Item detail)**, serta **Sisa Budget (Plafon vs Realisasi)** untuk persiapan pembukaan toko di Tambun.

---

## 📂 Berkas yang Tersedia di Folder Ini

1. **`index.html`** *(Sistem Aplikasi Web Interaktif)*
   - Dapat langsung dibuka dengan **klik 2x (double-click)** di Windows tanpa perlu koneksi internet atau instalasi tambahan.
   - Menggunakan browser favorit Anda (Google Chrome, Microsoft Edge, dll).
   - Data otomatis tersimpan di memori browser (*LocalStorage*), sehingga data tidak akan hilang saat aplikasi ditutup.

2. **`Pencatatan_Biaya_Buka_Toko_Tambun.xlsx`** *(File Spreadsheet Microsoft Excel)*
   - File Excel terstruktur yang siap dibuka langsung dengan Microsoft Excel atau WPS Office.
   - Terdiri dari 5 sheet:
     - **`Ringkasan_Budget`**: Dashboard total modal masuk, alokasi budget, realisasi pengeluaran, sisa budget, ringkasan komitmen pelunasan, kesiapan kas bersih, dan status per kategori.
     - **`Rencana_Pelunasan`**: Daftar kontrak bertahap, vendor/rekanan, total tagihan, uang muka (DP), sisa pelunasan, jatuh tempo, dan syarat pelunasan.
     - **`Uang_Keluar`**: Rincian transaksi pengeluaran (Tanggal, Kategori, Item, Qty, Satuan, Harga Satuan, Total Biaya, Metode Bayar, Bukti Nota).
     - **`Uang_Masuk`**: Catatan modal awal pemilik, setoran mitra/investor, dan kas operasional.
     - **`Panduan_Kategori`**: Panduan cara mengedit budget, menambah kategori, dan petunjuk penggunaan lembar rencana pelunasan vendor.

---

## 💾 Tombol Simpan Perubahan Data

Aplikasi dilengkapi dengan tombol khusus **`💾 Simpan Perubahan Data`** berwarna oranye/kuning di bilah atas (*Header*), di atas tabel Monitoring Budget (Tab 1), dan di tab Kelola Kategori (Tab 5):
- **Menyimpan Permanen**: Sekali klik, seluruh perubahan data (Kategori baru, perubahan nominal budget, transaksi uang keluar, dan uang masuk) langsung dikomit dan diverifikasi tersimpan di memori browser (*LocalStorage*).
- **Indikator Waktu Real-Time**: Terdapat penanda status di samping judul toko (misal: `🟢 Tersimpan: 07:45:00 WIB`) yang mencatat persis jam dan detik data terakhir disimpan.
- **Notifikasi Popup (Toast)**: Menampilkan konfirmasi visual bahwa data berhasil disimpan lengkap dengan tombol pintas untuk langsung mengunduh cadangan file JSON atau file Excel terbaru.

---

## 🏷️ Pengelolaan Kategori Budget (Tambah, Edit, Hapus)

Sistem telah dilengkapi dengan kontrol penuh atas kategori:
- **➕ Tambah Kategori Baru**: Klik tombol **"Tambah Kategori"** pada bilah atas atau tab **"Kelola Kategori Budget"**. Isi nama kategori, nominal plafon budget, dan keterangan.
- **✏️ Edit Kategori & Plafon**: Klik tombol **"✏️ Edit"** di samping kategori manapun untuk mengubah nama kategori maupun nominal anggarannya. Jika nama kategori diubah, sistem secara cerdas akan **memperbarui seluruh riwayat pengeluaran yang terkait** (*cascade update*) agar data Anda tetap sinkron.
- **🗑️ Hapus Kategori**: Klik tombol **"🗑️ Hapus"** pada kategori yang ingin ditiadakan. Jika kategori tersebut memiliki transaksi pengeluaran, sistem akan memberikan opsi pengalihan otomatis ke kategori cadangan agar catatan transaksi Anda tidak hilang.

---

## 🗂️ 8 Kategori Standar Pembukaan Toko

Sistem telah dilengkapi dengan kategori dan item yang relevan untuk pembukaan toko di Tambun:

| No | Kategori | Alokasi Budget Standar | Contoh Rincian Item |
|:--:|:---|:---:|:---|
| 1 | **Sewa & Tempat** | Rp 40.000.000 | Sewa ruko/kios tahunan, deposit jaminan sewa & listrik |
| 2 | **Renovasi & Konstruksi** | Rp 25.000.000 | Cat dinding, partisi ruangan, instalasi listrik LED, meja kasir custom HPL, neon box toko |
| 3 | **Peralatan & Mesin Toko** | Rp 20.000.000 | Rak gondola dinding & tengah, mesin kasir POS touchscreen, printer struk thermal, scanner barcode, laci kasir, AC split, paket CCTV online |
| 4 | **Perizinan & Legalitas** | Rp 3.500.000 | Pendaftaran NIB OSS, izin lingkungan RT/RW, keamanan sekitar |
| 5 | **Stok Barang Dagangan Awal** | Rp 35.000.000 | Pembelian stok supplier utama, stok pelengkap, ongkos kirim ekspedisi awal |
| 6 | **Pemasaran & Grand Opening** | Rp 5.000.000 | Spanduk opening, banner promo, cetak brosur, seragam polo staff, konsumsi syukuran |
| 7 | **Operasional Awal & Kas Kecil** | Rp 6.500.000 | Pasang WiFi toko, plastik sablon toko, ATK kasir, uang kembalian kasir (*petty cash*) |
| 8 | **Biaya Tak Terduga (Cadangan)**| Rp 5.000.000 | Dana kontinjensi darurat di lapangan |

> **Catatan:** Anda dapat mengubah nilai plafon budget masing-masing kategori atau menambahkan kategori baru secara bebas melalui tab **"Atur Plafon Kategori & Data"** pada aplikasi web.

---

## ⏳ Halaman Rencana & Sisa Pembayaran / Pelunasan Vendor

Halaman khusus ini dirancang untuk memantau pengadaan bertahap dengan vendor, tukang/kontraktor, percetakan, dan supplier:
- **Tujuan Utama**: Menghindari kelalaian jatuh tempo pelunasan serta memastikan kas riil toko selalu cukup untuk melunasi tagihan yang masih tertunda.
- **4 Kartu Metrik Ringkasan (KPI)**:
  1. **Total Komitmen Tagihan**: Nilai bruto seluruh kontrak vendor yang dicatat.
  2. **Sudah Dibayar (DP / Termin)**: Total akumulasi uang muka atau angsuran yang telah dibayarkan.
  3. **Sisa Hutang / Harus Dilunasi**: Total kewajiban yang masih harus diselesaikan kepada rekanan/vendor.
  4. **Kesiapan Kas Bersih**: `Sisa Kas Riil - Total Sisa Kewajiban Pelunasan`. Memberi kepastian apakah uang tunai saat ini cukup menutupi semua hutang vendor tanpa defisit.
- **Pencatatan Rencana Baru (➕ Tambah Rencana / Tagihan)**:
  - Input: Nama Vendor, Uraian Item/Pekerjaan, Kategori Budget, Total Tagihan, Uang Muka (DP yang sudah dibayar saat kontrak), Tanggal Jatuh Tempo, dan Syarat Pelunasan (misal: "Dilunasi saat neon box menyala sempurna").
  - Opsi Otomatis: Opsi centang *"Catat otomatis uang muka (DP) ke Daftar Uang Keluar"* mempermudah pencatatan tanpa perlu input dua kali.
- **Pencatatan Pembayaran & Pelunasan (💳 Bayar)**:
  - Cukup klik tombol **"💳 Bayar"** pada baris vendor yang bersangkutan.
  - Tersedia tombol cepat **"⚡ Lunas Penuh (Bayar Semua Sisa)"** untuk mengisi sisa tagihan secara otomatis.
  - Opsi centang *"Catat otomatis pembayaran ini ke Daftar Uang Keluar"* akan langsung memasukkan bukti bayar ke tab pengeluaran.
  - Jika tagihan lunas, status otomatis berubah menjadi **LUNAS** dengan badge hijau cerah.
- **Filter & Indikator Jatuh Tempo**:
  - Filter berdasarkan status tagihan: *Semua*, *Belum Lunas*, *Lunas*, *Sebagian (DP)*, atau *Belum Bayar*.
  - Indikator peringatan visual otomatis jika tagihan telah melewati tanggal jatuh tempo (`⚠️ Lewat Tempo`) atau jatuh tempo hari ini.

---

## 🚀 Fitur Unggulan Sistem Aplikasi Web (`index.html`)

1. **Dashboard KPI Otomatis**:
   - Total Uang Masuk (Modal Disetor)
   - Total Plafon Budget Pembukaan Toko
   - Total Realisasi Uang Keluar
   - **Sisa Budget Toko** (Plafon dikurangi Realisasi)
   - **Sisa Saldo Kas Riil** (Uang Masuk dikurangi Uang Keluar)
2. **Indikator Status Anggaran**:
   - 🟢 **AMAN**: Pengeluaran masih di bawah 85% plafon.
   - 🟡 **WASPADA**: Pengeluaran telah mencapai 85% - 99% plafon.
   - 🔴 **OVER BUDGET**: Pengeluaran melebihi plafon budget yang ditentukan.
3. **Pencatatan Transaksi Cepat**:
   - Tombol **"Catat Uang Keluar"**: Input kategori, nama item, Qty, harga satuan (total dihitung otomatis), metode pembayaran, dan no. nota.
   - Tombol **"Catat Uang Masuk"**: Input sumber dana, kategori, nominal, dan rekening tujuan.
4. **Pencarian & Filter Instan**:
   - Filter pengeluaran berdasarkan kategori tertentu.
   - Cari item berdasarkan nama barang, nomor nota/vendor, atau keterangan.
   - Urutkan berdasarkan tanggal terbaru atau nominal terbesar.
5. **Visual Grafik**:
   - Grafik batang interaktif perbandingan Budget vs Realisasi.
   - Proporsi porsi pengeluaran per kategori.
   - Daftar 5 Item Pengeluaran Terbesar untuk prioritas efisiensi.
6. **Ekspor & Cetak Laporan**:
   - **📄 Tombol Ekspor PDF di Setiap Halaman**: Dilengkapi tombol khusus `📄 Ekspor PDF` pada setiap halaman (Monitoring Budget, Uang Keluar, Uang Masuk, Rencana Pelunasan, Visual Grafik, dan Kelola Kategori) untuk mencetak atau menyimpan dokumen PDF per halaman lengkap dengan kop surat resmi Toko Tambun, tanggal & jam cetak, serta tata letak tabel yang rapi.
   - **Unduh Excel / CSV**: Ekspor seluruh laporan ke format CSV yang kompatibel dengan Microsoft Excel dan WPS Office.
   - **Backup & Restore JSON**: Simpan berkas cadangan data untuk dipindahkan atau dipulihkan ke komputer lain.
7. **Warna Khusus & Pembeda Judul Setiap Halaman**:
   - Setiap halaman memiliki identitas warna tematik yang khas (Biru untuk Monitoring Budget, Merah untuk Uang Keluar, Hijau untuk Uang Masuk, Oranye/Amber untuk Rencana Pelunasan, Ungu untuk Analisis Grafik, dan Teal untuk Kelola Kategori).
   - Dilengkapi badge ikon tematik, tag nama halaman, dan aksen visual untuk mempermudah navigasi.

---

## 💡 Cara Menjalankan

### 1. Versi Laravel 12 + Database SQL (MariaDB / MySQL)
- Pastikan service **MySQL / MariaDB** aktif dan konfigurasi database di `.env` sudah sesuai (default database: `catatan_real_tambun`).
- Jalankan migrasi & seed tabel SQL:
  ```bash
  php artisan migrate --seed
  ```
  *(Alternatif: impor langsung skema & data awal dari [`database/catatan_real_tambun.sql`](database/catatan_real_tambun.sql)).*
- Jalankan server Laravel:
  ```bash
  php artisan serve
  ```
  atau klik dua kali **`start-laravel.bat`**, lalu buka `http://127.0.0.1:8000`.

### 2. Versi Statis & Excel
- **Untuk Aplikasi Web Statis**: Klik dua kali file [index.html](file:///c:/Users/Swanto/OneDrive/Desktop/BIAYA%20BUKA%20TOKO%20TAMBUN/index.html) pada Windows Explorer.
- **Untuk File Excel**: Buka file [Pencatatan_Biaya_Buka_Toko_Tambun.xlsx](file:///c:/Users/Swanto/OneDrive/Desktop/BIAYA%20BUKA%20TOKO%20TAMBUN/Pencatatan_Biaya_Buka_Toko_Tambun.xlsx) dengan Microsoft Excel.
