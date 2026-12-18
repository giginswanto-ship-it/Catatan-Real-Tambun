const XLSX = require('xlsx');
const path = require('path');

// 1. Data Ringkasan Budget Kategori (Dapat diubah, ditambah, atau dikurangi)
const categories = [
  { no: 1, name: 'Sewa & Tempat', budget: 40000000, desc: 'Sewa ruko/kios tahunan & deposit' },
  { no: 2, name: 'Renovasi & Konstruksi', budget: 25000000, desc: 'Pengecatan, partisi, listrik & neon box' },
  { no: 3, name: 'Peralatan & Mesin Toko', budget: 20000000, desc: 'Rak gondola, POS kasir, AC & CCTV' },
  { no: 4, name: 'Perizinan & Legalitas', budget: 3500000, desc: 'NIB OSS & perizinan lingkungan' },
  { no: 5, name: 'Stok Barang Dagangan Awal', budget: 35000000, desc: 'Pembelian barang stok awal & ekspedisi' },
  { no: 6, name: 'Pemasaran & Grand Opening', budget: 5000000, desc: 'Spanduk, brosur, seragam & syukuran' },
  { no: 7, name: 'Operasional Awal & Kas Kecil', budget: 6500000, desc: 'WiFi, kantong sablon, ATK & petty cash' },
  { no: 8, name: 'Biaya Tak Terduga (Cadangan)', budget: 5000000, desc: 'Dana darurat kontinjensi lapangan' },
];

// 2. Data Uang Masuk (Modal Awal)
const uangMasukData = [
  { no: 1, tanggal: '2026-09-25', sumber: 'Modal Pribadi Pemilik', kategori: 'Modal Awal', jumlah: 100000000, metode: 'Transfer Bank BCA', ref: 'TRF-BCA-001', ket: 'Setoran Modal Awal Rekening Toko' },
  { no: 2, tanggal: '2026-10-10', sumber: 'Mitra Usaha / Partner', kategori: 'Tambahan Modal', jumlah: 35000000, metode: 'Transfer Mandiri', ref: 'TRF-MND-044', ket: 'Penyertaan Modal Mitra Kerja Tambun' },
  { no: 3, tanggal: '2026-11-05', sumber: 'Kas Operasional Cadangan', kategori: 'Dana Talangan', jumlah: 5000000, metode: 'Tunai / Kasir', ref: 'KAS-IN-01', ket: 'Dana Cadangan Tunai Kas Toko' }
];

// 3. Data Uang Keluar (KOSONG - Data dummy telah dibersihkan, siap diisi transaksi riil)
const uangKeluarData = [];

// 4. Data Rencana Pelunasan & Komitmen Vendor (Siap diisi komitmen riil)
const rencanaPelunasanData = [];

// Buat Workbook baru
const wb = XLSX.utils.book_new();

// --- 1. SHEET DASHBOARD & RINGKASAN BUDGET ---
const totalBudget = categories.reduce((sum, c) => sum + c.budget, 0);
const totalMasuk = uangMasukData.reduce((sum, m) => sum + m.jumlah, 0);

// Hitung realisasi per kategori
const catExpenses = {};
categories.forEach(c => { catExpenses[c.name] = 0; });
uangKeluarData.forEach(k => {
  const tot = k.qty * k.harga;
  if (catExpenses[k.kategori] !== undefined) {
    catExpenses[k.kategori] += tot;
  }
});

const totalKeluar = Object.values(catExpenses).reduce((a, b) => a + b, 0);
const sisaBudgetTotal = totalBudget - totalKeluar;
const sisaSaldoKas = totalMasuk - totalKeluar;

// Hitung komitmen pelunasan vendor
const totalKomitmenPelunasan = rencanaPelunasanData.reduce((sum, p) => sum + (p.total || 0), 0);
const totalSudahPelunasan = rencanaPelunasanData.reduce((sum, p) => sum + (p.sudahBayar || 0), 0);
const sisaKewajibanPelunasan = Math.max(0, totalKomitmenPelunasan - totalSudahPelunasan);
const kesiapanKasBersih = sisaSaldoKas - sisaKewajibanPelunasan;

const sheetDashboardRows = [
  ['SISTEM PENCATATAN KAS & BUDGET BUKA TOKO TAMBUN', '', '', '', '', '', ''],
  ['Laporan Anggaran, Realisasi Pengeluaran, Sisa Budget & Rencana Pelunasan', '', '', '', '', '', ''],
  ['', '', '', '', '', '', ''],
  ['RINGKASAN EKSEKUTIF KEUANGAN', '', '', '', '', '', ''],
  ['Total Modal Masuk (Inflow)', totalMasuk, '', 'Status Budget:', totalKeluar <= totalBudget ? 'DALAM BUDGET (AMAN)' : 'OVER BUDGET', '', ''],
  ['Total Alokasi Budget', totalBudget, '', 'Persentase Terpakai:', totalBudget > 0 ? (totalKeluar / totalBudget * 100).toFixed(1) + '%' : '0%', '', ''],
  ['Total Realisasi Uang Keluar', totalKeluar, '', 'Total Transaksi Keluar:', uangKeluarData.length + ' Item', '', ''],
  ['Sisa Budget Toko', sisaBudgetTotal, '', 'Sisa Saldo Kas Riil (Inflow - Keluar):', sisaSaldoKas, '', ''],
  ['Total Komitmen Tagihan Pelunasan', totalKomitmenPelunasan, '', 'Sudah Dibayar (DP / Termin):', totalSudahPelunasan, '', ''],
  ['Sisa Kewajiban Tagihan Pelunasan', sisaKewajibanPelunasan, '', 'Kesiapan Kas Bersih (Kas - Hutang):', kesiapanKasBersih, '', ''],
  ['', '', '', '', '', '', ''],
  ['TABEL MONITORING SISA BUDGET PER KATEGORI', '', '', '', '', '', ''],
  ['No', 'Kategori Pengeluaran', 'Alokasi Budget (Rp)', 'Realisasi Pengeluaran (Rp)', 'Sisa Budget (Rp)', '% Terpakai', 'Status']
];

categories.forEach(c => {
  const keluar = catExpenses[c.name] || 0;
  const sisa = c.budget - keluar;
  const pct = c.budget > 0 ? (keluar / c.budget) * 100 : 0;
  let status = 'AMAN';
  if (keluar > c.budget) status = 'OVER BUDGET';
  else if (pct >= 85) status = 'HATI-HATI';

  sheetDashboardRows.push([
    c.no,
    c.name,
    c.budget,
    keluar,
    sisa,
    pct.toFixed(1) + '%',
    status
  ]);
});

sheetDashboardRows.push([
  'TOTAL',
  'SEMUA KATEGORI (' + categories.length + ' Kategori)',
  totalBudget,
  totalKeluar,
  sisaBudgetTotal,
  totalBudget > 0 ? (totalKeluar / totalBudget * 100).toFixed(1) + '%' : '0%',
  totalKeluar <= totalBudget ? 'AMAN' : 'OVER BUDGET'
]);

const wsDashboard = XLSX.utils.aoa_to_sheet(sheetDashboardRows);

// Atur lebar kolom Dashboard
wsDashboard['!cols'] = [
  { wch: 6 },
  { wch: 32 },
  { wch: 22 },
  { wch: 26 },
  { wch: 22 },
  { wch: 14 },
  { wch: 18 }
];

// --- 2. SHEET UANG KELUAR ---
const sheetKeluarRows = [
  ['DAFTAR PENCATATAN UANG KELUAR (EXPENSES) - BUKA TOKO TAMBUN', '', '', '', '', '', '', '', '', '', ''],
  ['Catatan detail setiap pengeluaran per kategori & item (Siap diisi transaksi)', '', '', '', '', '', '', '', '', '', ''],
  ['', '', '', '', '', '', '', '', '', '', ''],
  ['No', 'Tanggal', 'Kategori', 'Nama Item / Uraian Pengeluaran', 'Qty', 'Satuan', 'Harga Satuan (Rp)', 'Total Biaya (Rp)', 'Metode Pembayaran', 'No. Nota / Kwitansi', 'Keterangan / Vendor']
];

if (uangKeluarData.length === 0) {
  // Sediakan 20 baris kosong berformat siap ketik
  for (let i = 1; i <= 20; i++) {
    sheetKeluarRows.push([i, '', '', '', '', '', '', '', '', '', '']);
  }
} else {
  uangKeluarData.forEach(k => {
    const total = k.qty * k.harga;
    sheetKeluarRows.push([
      k.no,
      k.tanggal,
      k.kategori,
      k.item,
      k.qty,
      k.satuan,
      k.harga,
      total,
      k.metode,
      k.nota,
      k.ket
    ]);
  });
}

sheetKeluarRows.push([
  '', '', '', 'TOTAL PENGELUARAN', '', '', '', totalKeluar, '', '', ''
]);

const wsKeluar = XLSX.utils.aoa_to_sheet(sheetKeluarRows);
wsKeluar['!cols'] = [
  { wch: 5 },
  { wch: 13 },
  { wch: 28 },
  { wch: 42 },
  { wch: 6 },
  { wch: 10 },
  { wch: 18 },
  { wch: 20 },
  { wch: 20 },
  { wch: 22 },
  { wch: 32 }
];

// --- 3. SHEET UANG MASUK ---
const sheetMasukRows = [
  ['DAFTAR PENCATATAN UANG MASUK (MODAL / INFLOW) - TOKO TAMBUN', '', '', '', '', '', '', ''],
  ['Catatan modal awal, tambahan investor, pinjaman dan kas masuk', '', '', '', '', '', '', ''],
  ['', '', '', '', '', '', '', ''],
  ['No', 'Tanggal', 'Sumber Dana / Pihak', 'Kategori Masuk', 'Jumlah (Rp)', 'Metode Pembayaran', 'No. Bukti / Referensi', 'Keterangan']
];

uangMasukData.forEach(m => {
  sheetMasukRows.push([
    m.no,
    m.tanggal,
    m.sumber,
    m.kategori,
    m.jumlah,
    m.metode,
    m.ref,
    m.ket
  ]);
});

sheetMasukRows.push([
  '', '', '', 'TOTAL UANG MASUK', totalMasuk, '', '', ''
]);

const wsMasuk = XLSX.utils.aoa_to_sheet(sheetMasukRows);
wsMasuk['!cols'] = [
  { wch: 5 },
  { wch: 13 },
  { wch: 28 },
  { wch: 20 },
  { wch: 22 },
  { wch: 20 },
  { wch: 22 },
  { wch: 35 }
];

// --- 4. SHEET RENCANA & SISA PELUNASAN VENDOR ---
const sheetPelunasanRows = [
  ['DAFTAR RENCANA & SISA PEMBAYARAN / PELUNASAN VENDOR - TOKO TAMBUN', '', '', '', '', '', '', '', '', ''],
  ['Catatan komitmen kontrak, uang muka (DP), sisa hutang & jatuh tempo vendor', '', '', '', '', '', '', '', '', ''],
  ['', '', '', '', '', '', '', '', '', ''],
  ['No', 'Nama Vendor / Rekanan', 'Uraian Item / Pekerjaan', 'Kategori Budget', 'Total Tagihan (Rp)', 'Sudah Dibayar / DP (Rp)', 'Sisa Pelunasan (Rp)', 'Jatuh Tempo', 'Status Pelunasan', 'Catatan / Syarat Pelunasan']
];

if (rencanaPelunasanData.length === 0) {
  // Sediakan 20 baris kosong berformat siap ketik
  for (let i = 1; i <= 20; i++) {
    sheetPelunasanRows.push([i, '', '', '', '', '', '', '', '', '']);
  }
} else {
  rencanaPelunasanData.forEach((p, idx) => {
    const total = p.total || 0;
    const sudah = p.sudahBayar || 0;
    const sisa = Math.max(0, total - sudah);
    const status = sisa <= 0 ? 'LUNAS' : (sudah > 0 ? 'SEBAGIAN (DP)' : 'BELUM BAYAR');
    sheetPelunasanRows.push([
      idx + 1,
      p.vendor,
      p.item,
      p.kategori,
      total,
      sudah,
      sisa,
      p.jatuhTempo || '',
      status,
      p.syarat || ''
    ]);
  });
}

sheetPelunasanRows.push([
  '', '', '', 'TOTAL KOMITMEN PELUNASAN', totalKomitmenPelunasan, totalSudahPelunasan, sisaKewajibanPelunasan, '', '', ''
]);

const wsPelunasan = XLSX.utils.aoa_to_sheet(sheetPelunasanRows);
wsPelunasan['!cols'] = [
  { wch: 5 },
  { wch: 25 },
  { wch: 35 },
  { wch: 25 },
  { wch: 20 },
  { wch: 22 },
  { wch: 20 },
  { wch: 15 },
  { wch: 18 },
  { wch: 40 }
];

// --- 5. SHEET MASTER KATEGORI & PETUNJUK ---
const sheetMasterRows = [
  ['PANDUAN LENGKAP PENGELOLAAN KATEGORI & BUDGET - TOKO TAMBUN', '', ''],
  ['', '', ''],
  ['A. CARA MENGUBAH / EDIT KATEGORI DI EXCEL:', '', ''],
  ['1. Mengubah Nama Kategori', 'Ganti nama kategori di Sheet "Ringkasan_Budget" kolom B. Pastikan nama yang sama digunakan pada kolom Kategori di Sheet "Uang_Keluar" dan "Rencana_Pelunasan".', ''],
  ['2. Mengubah Nominal Plafon Budget', 'Ganti angka pada Sheet "Ringkasan_Budget" kolom C (Alokasi Budget). Sisa Budget dan % Terpakai otomatis terhitung ulang.', ''],
  ['3. Menambah Kategori Baru', 'Sisipkan baris baru (Insert Row) di tabel Sheet "Ringkasan_Budget", isi nama kategori dan nominal plafon budget-nya.', ''],
  ['4. Menghapus Kategori', 'Hapus baris kategori yang tidak digunakan dari tabel Sheet "Ringkasan_Budget", dan sesuaikan transaksi di Sheet "Uang_Keluar".', ''],
  ['', '', ''],
  ['B. CARA MENGGUNAKAN SHEET RENCANA PELUNASAN:', '', ''],
  ['1. Catat Komitmen Awal', 'Masukkan nama vendor (kontraktor/supplier), item pekerjaan, kategori budget, dan total nilai kontrak di kolom E.', ''],
  ['2. Catat Uang Muka (DP)', 'Isi nominal DP yang telah dibayarkan di kolom F. Sisa pelunasan dihitung dari Total Tagihan - Sudah Dibayar.', ''],
  ['3. Pembayaran Pelunasan', 'Setiap ada angsuran atau pelunasan, perbarui nominal di kolom F (Sudah Dibayar). Jika sisa menjadi 0, status menjadi LUNAS.', ''],
  ['', '', ''],
  ['C. DAFTAR MASTER KATEGORI, PLAFON & CAKUPAN ITEM:', '', ''],
  ['No', 'Nama Kategori', 'Alokasi Budget (Rp)', 'Deskripsi Cakupan Item'],
];

categories.forEach(c => {
  sheetMasterRows.push([
    c.no,
    c.name,
    c.budget,
    c.desc
  ]);
});

const wsMaster = XLSX.utils.aoa_to_sheet(sheetMasterRows);
wsMaster['!cols'] = [
  { wch: 6 },
  { wch: 32 },
  { wch: 22 },
  { wch: 75 }
];

// Masukkan semua sheet ke dalam Workbook
XLSX.utils.book_append_sheet(wb, wsDashboard, 'Ringkasan_Budget');
XLSX.utils.book_append_sheet(wb, wsPelunasan, 'Rencana_Pelunasan');
XLSX.utils.book_append_sheet(wb, wsKeluar, 'Uang_Keluar');
XLSX.utils.book_append_sheet(wb, wsMasuk, 'Uang_Masuk');
XLSX.utils.book_append_sheet(wb, wsMaster, 'Panduan_Kategori');

const outPath = path.join(__dirname, 'Pencatatan_Biaya_Buka_Toko_Tambun.xlsx');
XLSX.writeFile(wb, outPath);
console.log('File Excel berhasil diperbarui dengan Sheet Rencana_Pelunasan di:', outPath);
