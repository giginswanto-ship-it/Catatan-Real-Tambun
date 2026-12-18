<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sistem Kas & Budget Buka Toko Tambun</title>
  <style>
    :root {
      --primary: #1e3a8a;
      --primary-hover: #1e40af;
      --primary-light: #eff6ff;
      --success: #059669;
      --success-light: #ecfdf5;
      --warning: #d97706;
      --warning-light: #fffbeb;
      --danger: #dc2626;
      --danger-light: #fef2f2;
      --gray-50: #f8fafc;
      --gray-100: #f1f5f9;
      --gray-200: #e2e8f0;
      --gray-300: #cbd5e1;
      --gray-600: #475569;
      --gray-700: #334155;
      --gray-800: #1e293b;
      --gray-900: #0f172a;
      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 14px;
      --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
      --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -2px rgba(0,0,0,0.05);
      --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.08);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    body {
      background-color: #f8fafc;
      color: var(--gray-800);
      line-height: 1.5;
      padding-bottom: 60px;
    }

    /* Top Navigation / Header */
    header {
      background: linear-gradient(135deg, #1e3a8a 0%, #1e293b 100%);
      color: white;
      padding: 22px 32px;
      box-shadow: var(--shadow-md);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .header-container {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }

    .brand-title {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-badge {
      background: #3b82f6;
      color: white;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 3px 8px;
      border-radius: var(--radius-sm);
    }

    .header-actions {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
    }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 15px;
      border-radius: var(--radius-md);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      border: 1px solid transparent;
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .btn-primary {
      background-color: #2563eb;
      color: white;
    }
    .btn-primary:hover { background-color: #1d4ed8; }

    .btn-success {
      background-color: var(--success);
      color: white;
    }
    .btn-success:hover { background-color: #047857; }

    .btn-danger {
      background-color: var(--danger);
      color: white;
    }
    .btn-danger:hover { background-color: #b91c1c; }

    .btn-outline {
      background: rgba(255, 255, 255, 0.12);
      color: white;
      border-color: rgba(255, 255, 255, 0.25);
    }
    .btn-outline:hover {
      background: rgba(255, 255, 255, 0.22);
    }

    .btn-light {
      background: white;
      color: var(--gray-700);
      border-color: var(--gray-200);
    }
    .btn-light:hover {
      background: var(--gray-100);
    }

    .btn-pdf {
      background-color: #ffffff;
      color: #dc2626;
      border: 1px solid #fca5a5;
      box-shadow: 0 1px 2px rgba(220, 38, 38, 0.08);
      font-weight: 700;
    }
    .btn-pdf:hover {
      background-color: #fef2f2;
      border-color: #ef4444;
      color: #b91c1c;
      transform: translateY(-1px);
      box-shadow: 0 2px 5px rgba(220, 38, 38, 0.18);
    }

    .btn-sm {
      padding: 5px 10px;
      font-size: 12px;
      border-radius: var(--radius-sm);
    }

    /* Container */
    .main-container {
      max-width: 1400px;
      margin: 24px auto;
      padding: 0 20px;
    }

    /* Summary KPI Cards */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }

    .kpi-card {
      background: white;
      border-radius: var(--radius-lg);
      padding: 20px;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--gray-200);
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
    }

    .kpi-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 4px;
      height: 100%;
    }

    .kpi-card.blue::before { background-color: #2563eb; }
    .kpi-card.indigo::before { background-color: #4f46e5; }
    .kpi-card.emerald::before { background-color: #10b981; }
    .kpi-card.amber::before { background-color: #f59e0b; }
    .kpi-card.rose::before { background-color: #f43f5e; }

    .kpi-label {
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--gray-600);
      margin-bottom: 6px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .kpi-value {
      font-size: 24px;
      font-weight: 700;
      color: var(--gray-900);
      margin-bottom: 6px;
    }

    .kpi-sub {
      font-size: 12px;
      color: var(--gray-600);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    /* Alert Banner for Budget Status */
    .budget-status-banner {
      background: white;
      border-radius: var(--radius-lg);
      padding: 16px 20px;
      margin-bottom: 24px;
      border: 1px solid var(--gray-200);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      box-shadow: var(--shadow-sm);
    }

    .progress-bar-container {
      flex: 1;
      min-width: 250px;
    }

    .progress-label {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 6px;
    }

    .progress-track {
      background: var(--gray-200);
      height: 10px;
      border-radius: 999px;
      overflow: hidden;
      display: flex;
    }

    .progress-fill {
      height: 100%;
      border-radius: 999px;
      transition: width 0.4s ease;
    }

    /* Tabs Navigation Bar */
    .tabs-nav {
      display: flex;
      gap: 10px;
      background: #f1f5f9;
      padding: 10px;
      border-radius: var(--radius-lg);
      margin-bottom: 24px;
      overflow-x: auto;
      border: 1px solid #e2e8f0;
      scrollbar-width: thin;
    }
    .tabs-nav::-webkit-scrollbar {
      height: 6px;
    }
    .tabs-nav::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 99px;
    }
    .tabs-nav::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 99px;
    }
    .tabs-nav::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .tab-btn {
      padding: 10px 18px;
      border-radius: var(--radius-md);
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      white-space: nowrap;
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1.5px solid transparent;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }
    .tab-btn:hover {
      transform: translateY(-1px);
    }

    /* Content Panes */
    .tab-pane {
      display: none;
    }
    .tab-pane.active {
      display: block;
    }

    /* Cards */
    .card {
      background: white;
      border-radius: var(--radius-lg);
      border: 1px solid var(--gray-200);
      box-shadow: var(--shadow-sm);
      margin-bottom: 24px;
      overflow: hidden;
    }

    .card-header {
      padding: 18px 24px;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      background: #fafafa;
    }

    .card-title {
      font-size: 16px;
      font-weight: 700;
      color: var(--gray-900);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    /* Distinct Page Title Styling */
    .title-content {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .title-main {
      font-size: 16px;
      font-weight: 700;
      letter-spacing: -0.01em;
      line-height: 1.3;
    }
    .title-sub {
      font-size: 12px;
      font-weight: 500;
      color: var(--gray-600);
      margin-top: 1px;
    }
    .title-icon-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: var(--radius-md);
      font-size: 20px;
      flex-shrink: 0;
      box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .page-tag {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 2px 8px;
      border-radius: 999px;
      display: inline-block;
      margin-bottom: 3px;
      width: fit-content;
    }

    /* 1. Halaman 1: Biru (Monitoring & Ringkasan Budget) */
    .page-header-blue {
      background: linear-gradient(to right, #eff6ff 0%, #f8fafc 100%) !important;
      border-left: 5px solid #2563eb !important;
    }
    .title-blue .title-main {
      color: #1e40af !important;
    }
    .icon-blue {
      background: #dbeafe;
      border: 1px solid #bfdbfe;
    }
    .tag-blue {
      background: #dbeafe;
      color: #1e40af;
      border: 1px solid #93c5fd;
    }
    .tab-btn.tab-btn-blue {
      background-color: #dbeafe !important;
      color: #1e40af !important;
      border-color: #93c5fd !important;
    }
    .tab-btn.tab-btn-blue:hover {
      background-color: #bfdbfe !important;
      color: #172554 !important;
      border-color: #60a5fa !important;
    }
    .tab-btn.tab-btn-blue.active {
      background-color: #2563eb !important;
      color: #ffffff !important;
      border-color: #1d4ed8 !important;
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4) !important;
    }

    /* 2. Halaman 2: Merah (Daftar Uang Keluar) */
    .page-header-red {
      background: linear-gradient(to right, #fff1f2 0%, #f8fafc 100%) !important;
      border-left: 5px solid #e11d48 !important;
    }
    .title-red .title-main {
      color: #be123c !important;
    }
    .icon-red {
      background: #ffe4e6;
      border: 1px solid #fecdd3;
    }
    .tag-red {
      background: #ffe4e6;
      color: #be123c;
      border: 1px solid #fda4af;
    }
    .tab-btn.tab-btn-red {
      background-color: #ffe4e6 !important;
      color: #be123c !important;
      border-color: #fda4af !important;
    }
    .tab-btn.tab-btn-red:hover {
      background-color: #fecdd3 !important;
      color: #881337 !important;
      border-color: #fb7185 !important;
    }
    .tab-btn.tab-btn-red.active {
      background-color: #e11d48 !important;
      color: #ffffff !important;
      border-color: #be123c !important;
      box-shadow: 0 4px 12px rgba(225, 29, 72, 0.4) !important;
    }

    /* 3. Halaman 3: Hijau (Catatan Uang Masuk) */
    .page-header-green {
      background: linear-gradient(to right, #ecfdf5 0%, #f8fafc 100%) !important;
      border-left: 5px solid #10b981 !important;
    }
    .title-green .title-main {
      color: #047857 !important;
    }
    .icon-green {
      background: #d1fae5;
      border: 1px solid #a7f3d0;
    }
    .tag-green {
      background: #d1fae5;
      color: #047857;
      border: 1px solid #6ee7b7;
    }
    .tab-btn.tab-btn-green {
      background-color: #d1fae5 !important;
      color: #047857 !important;
      border-color: #6ee7b7 !important;
    }
    .tab-btn.tab-btn-green:hover {
      background-color: #a7f3d0 !important;
      color: #064e3b !important;
      border-color: #34d399 !important;
    }
    .tab-btn.tab-btn-green.active {
      background-color: #059669 !important;
      color: #ffffff !important;
      border-color: #047857 !important;
      box-shadow: 0 4px 12px rgba(5, 150, 105, 0.4) !important;
    }

    /* 4. Halaman 4: Amber / Oranye (Rencana Pelunasan) */
    .page-header-amber {
      background: linear-gradient(to right, #fffbeb 0%, #f8fafc 100%) !important;
      border-left: 5px solid #f59e0b !important;
    }
    .title-amber .title-main {
      color: #b45309 !important;
    }
    .icon-amber {
      background: #fef3c7;
      border: 1px solid #fde68a;
    }
    .tag-amber {
      background: #fef3c7;
      color: #b45309;
      border: 1px solid #fcd34d;
    }
    .tab-btn.tab-btn-amber {
      background-color: #fef3c7 !important;
      color: #b45309 !important;
      border-color: #fcd34d !important;
    }
    .tab-btn.tab-btn-amber:hover {
      background-color: #fde68a !important;
      color: #78350f !important;
      border-color: #fbbf24 !important;
    }
    .tab-btn.tab-btn-amber.active {
      background-color: #d97706 !important;
      color: #ffffff !important;
      border-color: #b45309 !important;
      box-shadow: 0 4px 12px rgba(217, 119, 6, 0.4) !important;
    }

    /* 5. Halaman 5: Ungu / Violet (Analisis Grafik) */
    .page-header-purple {
      background: linear-gradient(to right, #f5f3ff 0%, #f8fafc 100%) !important;
      border-left: 5px solid #8b5cf6 !important;
    }
    .title-purple .title-main {
      color: #6d28d9 !important;
    }
    .icon-purple {
      background: #ede9fe;
      border: 1px solid #ddd6fe;
    }
    .tag-purple {
      background: #ede9fe;
      color: #6d28d9;
      border: 1px solid #c4b5fd;
    }
    .tab-btn.tab-btn-purple {
      background-color: #ede9fe !important;
      color: #6d28d9 !important;
      border-color: #c4b5fd !important;
    }
    .tab-btn.tab-btn-purple:hover {
      background-color: #ddd6fe !important;
      color: #4c1d95 !important;
      border-color: #a78bfa !important;
    }
    .tab-btn.tab-btn-purple.active {
      background-color: #7c3aed !important;
      color: #ffffff !important;
      border-color: #6d28d9 !important;
      box-shadow: 0 4px 12px rgba(124, 58, 237, 0.4) !important;
    }

    /* 6. Halaman 6: Teal / Cyan (Kelola Kategori) */
    .page-header-teal {
      background: linear-gradient(to right, #f0fdfa 0%, #f8fafc 100%) !important;
      border-left: 5px solid #14b8a6 !important;
    }
    .title-teal .title-main {
      color: #0f766e !important;
    }
    .icon-teal {
      background: #ccfbf1;
      border: 1px solid #99f6e4;
    }
    .tag-teal {
      background: #ccfbf1;
      color: #0f766e;
      border: 1px solid #5eead4;
    }
    .tab-btn.tab-btn-teal {
      background-color: #ccfbf1 !important;
      color: #0f766e !important;
      border-color: #5eead4 !important;
    }
    .tab-btn.tab-btn-teal:hover {
      background-color: #99f6e4 !important;
      color: #134e4a !important;
      border-color: #2dd4bf !important;
    }
    .tab-btn.tab-btn-teal.active {
      background-color: #0d9488 !important;
      color: #ffffff !important;
      border-color: #0f766e !important;
      box-shadow: 0 4px 12px rgba(13, 148, 136, 0.4) !important;
    }

    .card-body {
      padding: 24px;
    }

    /* Tables */
    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 13px;
    }

    th {
      background: var(--gray-100);
      color: var(--gray-700);
      font-weight: 600;
      padding: 10px 12px;
      border-bottom: 2px solid var(--gray-200);
      white-space: nowrap;
    }

    td {
      padding: 10px 12px;
      border-bottom: 1px solid var(--gray-200);
      vertical-align: middle;
    }

    tr:hover td {
      background-color: #f8fafc;
    }

    .text-right { text-align: right; }
    .text-center { text-align: center; }

    /* Badges */
    .badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.3px;
    }

    .badge-success { background: var(--success-light); color: var(--success); }
    .badge-warning { background: var(--warning-light); color: var(--warning); }
    .badge-danger { background: var(--danger-light); color: var(--danger); }
    .badge-blue { background: #dbeafe; color: #1d4ed8; }
    .badge-gray { background: var(--gray-200); color: var(--gray-700); }

    /* Warna Background & Tulisan Khusus Setiap Kategori Pengeluaran */
    .badge-cat-sewa { background-color: #dbeafe !important; color: #1e40af !important; border: 1px solid #bfdbfe !important; }
    .badge-cat-renov { background-color: #ffedd5 !important; color: #c2410c !important; border: 1px solid #fed7aa !important; }
    .badge-cat-mesin { background-color: #e0e7ff !important; color: #4338ca !important; border: 1px solid #c7d2fe !important; }
    .badge-cat-legal { background-color: #f3e8ff !important; color: #7e22ce !important; border: 1px solid #e9d5ff !important; }
    .badge-cat-stok { background-color: #dcfce7 !important; color: #15803d !important; border: 1px solid #bbf7d0 !important; }
    .badge-cat-promo { background-color: #ffe4e6 !important; color: #be123c !important; border: 1px solid #fecdd3 !important; }
    .badge-cat-ops { background-color: #ccfbf1 !important; color: #0f766e !important; border: 1px solid #99f6e4 !important; }
    .badge-cat-duga { background-color: #fef3c7 !important; color: #b45309 !important; border: 1px solid #fde68a !important; }

    /* Forms & Modal */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(15, 23, 42, 0.6);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      padding: 20px;
    }

    .modal-overlay.active {
      display: flex;
    }

    .modal {
      background: white;
      border-radius: var(--radius-lg);
      width: 100%;
      max-width: 600px;
      box-shadow: var(--shadow-lg);
      max-height: 90vh;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
    }

    .modal-header {
      padding: 18px 24px;
      border-bottom: 1px solid var(--gray-200);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-title {
      font-size: 17px;
      font-weight: 700;
      color: var(--gray-900);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .modal-close {
      background: transparent;
      border: none;
      font-size: 20px;
      cursor: pointer;
      color: var(--gray-600);
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }
    .modal-close:hover {
      background: var(--gray-100);
      color: var(--gray-900);
    }

    .modal-body {
      padding: 24px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group.full {
      grid-column: span 2;
    }

    label {
      font-size: 12px;
      font-weight: 600;
      color: var(--gray-700);
    }

    input, select, textarea {
      padding: 9px 12px;
      border: 1px solid var(--gray-300);
      border-radius: var(--radius-md);
      font-size: 13px;
      color: var(--gray-800);
      transition: border-color 0.2s;
    }

    input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .modal-footer {
      padding: 16px 24px;
      border-top: 1px solid var(--gray-200);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background: #fafafa;
    }

    /* Filters bar */
    .filter-bar {
      display: flex;
      gap: 12px;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 16px;
    }

    .search-input {
      flex: 1;
      min-width: 220px;
    }

    /* Charts container */
    .charts-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 20px;
      margin-bottom: 24px;
    }

    .chart-box {
      background: white;
      border-radius: var(--radius-lg);
      padding: 20px;
      border: 1px solid var(--gray-200);
      box-shadow: var(--shadow-sm);
    }

    .chart-title {
      font-size: 14px;
      font-weight: 700;
      margin-bottom: 16px;
      color: var(--gray-800);
    }

    /* Action buttons in table */
    .action-btn-group {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    /* Toast Notification Popup */
    .toast-popup {
      position: fixed;
      top: 24px;
      right: 24px;
      background: white;
      border-left: 5px solid #059669;
      border-radius: var(--radius-md);
      box-shadow: 0 10px 25px rgba(0,0,0,0.18);
      padding: 16px 18px;
      z-index: 2000;
      display: flex;
      align-items: flex-start;
      gap: 12px;
      max-width: 440px;
      transform: translateY(-40px);
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .toast-popup.show {
      transform: translateY(0);
      opacity: 1;
      visibility: visible;
    }

    #printPageHeaderInfo {
      display: none;
    }

    /* Print & PDF Export Styles */
    @media print {
      header, .header-actions, .tabs-nav, .btn, .filter-bar, .modal-overlay, #btnActions, .action-btn-group, .toast-popup {
        display: none !important;
      }
      body {
        background: white !important;
        padding: 0 !important;
        color: #0f172a !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .main-container {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .card {
        border: 1px solid #cbd5e1 !important;
        box-shadow: none !important;
        margin-bottom: 20px !important;
        page-break-inside: avoid;
      }
      .card-header {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }

      /* Tampilkan banner kop surat dokumen resmi saat dicetak / PDF */
      #printPageHeaderInfo {
        display: block !important;
        margin-bottom: 18px !important;
      }

      /* Mode cetak satu halaman spesifik (Single Page PDF) */
      body.print-single-page .tab-pane {
        display: none !important;
      }
      body.print-single-page .tab-pane.active {
        display: block !important;
        page-break-after: auto !important;
      }

      /* Sembunyikan summary global jika mencetak selain tab ringkasan */
      body.print-single-page:not(.print-tab-ringkasan) .kpi-grid,
      body.print-single-page:not(.print-tab-ringkasan) .budget-status-banner {
        display: none !important;
      }

      /* Hindari pemotongan baris di tengah tabel */
      tr {
        page-break-inside: avoid !important;
      }
      thead {
        display: table-header-group !important;
      }
      tfoot {
        display: table-footer-group !important;
      }
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <div class="header-container">
      <div class="brand-title">
        <span style="font-size: 28px;">🏪</span>
        <div>
          <div style="display: flex; align-items: center; gap: 8px;">
            <h1 style="font-size: 20px; font-weight: 800; letter-spacing: -0.5px;">BIAYA BUKA TOKO TAMBUN</h1>
            <span class="brand-badge">Sistem Keuangan</span>
          </div>
          <p style="font-size: 12px; color: #93c5fd; margin-top: 2px;">
            Pencatatan Uang Masuk, Pengeluaran per Kategori/Item & Monitoring Sisa Budget
          </p>
          <div id="saveStatusIndicator" style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #86efac; background: rgba(255,255,255,0.12); padding: 3px 10px; border-radius: 99px; margin-top: 5px; width: fit-content;">
            <span id="saveStatusDot" style="font-size: 8px;">🟢</span>
            <span id="saveStatusText">Data tersimpan aman</span>
          </div>
        </div>
      </div>
      <div class="header-actions" id="btnActions">
        <button class="btn" onclick="manualSaveData()" id="btnSimpanPerubahan" style="background-color: #f59e0b; color: #0f172a; font-weight: 700; border: 1px solid #d97706; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
          <span id="btnSimpanIcon">💾</span> <span id="btnSimpanText">Simpan Perubahan Data</span>
        </button>
        <button class="btn btn-outline" onclick="openModalTambahKategori()">
          <span>🏷️</span> Tambah Kategori
        </button>
        <button class="btn btn-success" onclick="openModal('modalMasuk')">
          <span>➕</span> Catat Uang Masuk
        </button>
        <button class="btn btn-danger" onclick="openModal('modalKeluar')">
          <span>➖</span> Catat Uang Keluar
        </button>
        <button class="btn btn-outline" onclick="exportToExcel()">
          <span>📊</span> Unduh Excel
        </button>
        <button class="btn btn-outline" onclick="exportPagePDF()" title="Ekspor atau cetak halaman aktif saat ini ke format PDF">
          <span>📄</span> Ekspor PDF
        </button>
      </div>
    </div>
  </header>

  <!-- Main Container -->
  <main class="main-container">

    <!-- Banner Kop Dokumen Resmi untuk Cetak / PDF -->
    <div id="printPageHeaderInfo"></div>

    <!-- KPI Summary Grid -->
    <div class="kpi-grid">
      <!-- Total Modal Masuk -->
      <div class="kpi-card emerald">
        <div class="kpi-label">
          <span>Total Uang Masuk (Modal)</span>
          <span>💰</span>
        </div>
        <div class="kpi-value" id="kpiTotalMasuk">Rp 0</div>
        <div class="kpi-sub">
          <span id="kpiCountMasuk">0 transaksi</span> masuk
        </div>
      </div>

      <!-- Total Plafon Budget -->
      <div class="kpi-card blue">
        <div class="kpi-label">
          <span>Total Alokasi Budget</span>
          <span>🎯</span>
        </div>
        <div class="kpi-value" id="kpiTotalBudget">Rp 0</div>
        <div class="kpi-sub">
          Target pagu pembukaan toko
        </div>
      </div>

      <!-- Total Uang Keluar (Realisasi) -->
      <div class="kpi-card rose">
        <div class="kpi-label">
          <span>Realisasi Uang Keluar</span>
          <span>💸</span>
        </div>
        <div class="kpi-value" id="kpiTotalKeluar">Rp 0</div>
        <div class="kpi-sub">
          <span id="kpiCountKeluar">0 item</span> pengeluaran tercatat
        </div>
      </div>

      <!-- Sisa Budget -->
      <div class="kpi-card amber" id="cardSisaBudget">
        <div class="kpi-label">
          <span>Sisa Budget Toko</span>
          <span>⚖️</span>
        </div>
        <div class="kpi-value" id="kpiSisaBudget">Rp 0</div>
        <div class="kpi-sub" id="kpiSisaBudgetSub">
          Budget tersisa: 100%
        </div>
      </div>

      <!-- Sisa Saldo Kas Riil -->
      <div class="kpi-card indigo">
        <div class="kpi-label">
          <span>Sisa Saldo Kas Riil</span>
          <span>🏦</span>
        </div>
        <div class="kpi-value" id="kpiSisaKas">Rp 0</div>
        <div class="kpi-sub">
          (Total Masuk - Total Keluar)
        </div>
      </div>
    </div>

    <!-- Status Banner & Progress -->
    <div class="budget-status-banner">
      <div class="progress-bar-container">
        <div class="progress-label">
          <span id="budgetStatusText">Status Penggunaan Anggaran</span>
          <span id="budgetPercentText">0% Terpakai</span>
        </div>
        <div class="progress-track">
          <div class="progress-fill" id="budgetProgressFill" style="width: 0%; background: #10b981;"></div>
        </div>
      </div>
      <div id="budgetBadgeContainer">
        <span class="badge badge-success" id="budgetStatusBadge">STATUS AMAN</span>
      </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="tabs-nav">
      <button class="tab-btn tab-btn-blue active" onclick="switchTab('tab-ringkasan', this)">
        <span>📊</span> Ringkasan & Monitoring Budget
      </button>
      <button class="tab-btn tab-btn-red" onclick="switchTab('tab-keluar', this)">
        <span>💸</span> Daftar Uang Keluar (Item & Kategori)
      </button>
      <button class="tab-btn tab-btn-green" onclick="switchTab('tab-masuk', this)">
        <span>💰</span> Catatan Uang Masuk (Modal)
      </button>
      <button class="tab-btn tab-btn-amber" onclick="switchTab('tab-pelunasan', this)">
        <span>⏳</span> Rencana / Sisa Pelunasan
      </button>
      <button class="tab-btn tab-btn-purple" onclick="switchTab('tab-grafik', this)">
        <span>📈</span> Visual & Analisis Grafik
      </button>
      <button class="tab-btn tab-btn-teal" onclick="switchTab('tab-kategori', this)">
        <span>⚙️</span> Kelola Kategori Budget
      </button>
    </div>

    <!-- TAB 1: RINGKASAN & MONITORING BUDGET -->
    <div id="tab-ringkasan" class="tab-pane active">
      <div class="card">
        <div class="card-header page-header-blue">
          <div class="card-title title-blue">
            <span class="title-icon-badge icon-blue">📋</span>
            <div class="title-content">
              <span class="page-tag tag-blue">Halaman 1 • Monitoring Budget</span>
              <span class="title-main">Tabel Alokasi Budget vs Realisasi Pengeluaran per Kategori</span>
              <span class="title-sub">Pantau alokasi plafon belanja, realisasi kas, dan sisa budget masing-masing kategori toko</span>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-pdf btn-sm" onclick="exportPagePDF('tab-ringkasan', 'Tabel Alokasi Budget vs Realisasi per Kategori')" title="Ekspor atau cetak halaman ini ke format PDF">
              📄 Ekspor PDF
            </button>
            <button class="btn btn-warning btn-sm" onclick="manualSaveData()" style="background-color: #f59e0b; color: #0f172a; font-weight: 700; border: 1px solid #d97706;">
              💾 Simpan Perubahan Data
            </button>
            <button class="btn btn-primary btn-sm" onclick="openModalTambahKategori()">
              ➕ Tambah Kategori Baru
            </button>
            <button class="btn btn-light btn-sm" onclick="switchTabByName('tab-kategori')">
              ⚙️ Atur Semua Kategori
            </button>
          </div>
        </div>
        <div class="card-body" style="padding: 0;">
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width: 40px;" class="text-center">No</th>
                  <th>Kategori Pengeluaran</th>
                  <th class="text-right">Alokasi Budget (Plafon)</th>
                  <th class="text-right">Realisasi Pengeluaran</th>
                  <th class="text-right">Sisa Budget</th>
                  <th style="width: 140px;">Progres & % Terpakai</th>
                  <th class="text-center" style="width: 110px;">Status</th>
                  <th class="text-center" style="width: 120px;">Aksi Kategori</th>
                </tr>
              </thead>
              <tbody id="tbodyBudgetCategory">
                <!-- Diisi via JavaScript -->
              </tbody>
              <tfoot id="tfootBudgetCategory" style="font-weight: 700; background: #f1f5f9;">
                <!-- Total baris -->
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: DAFTAR UANG KELUAR -->
    <div id="tab-keluar" class="tab-pane">
      <div class="card">
        <div class="card-header page-header-red">
          <div class="card-title title-red">
            <span class="title-icon-badge icon-red">💸</span>
            <div class="title-content">
              <span class="page-tag tag-red">Halaman 2 • Uang Keluar</span>
              <span class="title-main">Catatan Rincian Pengeluaran Buka Toko Tambun</span>
              <span class="title-sub">Catat setiap kwitansi, nota belanja, pembelian barang, dan biaya operasional</span>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-pdf btn-sm" onclick="exportPagePDF('tab-keluar', 'Catatan Rincian Pengeluaran Toko Tambun')" title="Ekspor atau cetak halaman ini ke format PDF">
              📄 Ekspor PDF
            </button>
            <button class="btn btn-light btn-sm" onclick="clearPemakaianDana()" title="Hapus seluruh data pemakaian dana (uang keluar) di semua kategori" style="color: #dc2626; border-color: #fecaca;">
              🧹 Kosongkan Pemakaian Dana
            </button>
            <button class="btn btn-danger btn-sm" onclick="openModal('modalKeluar')">
              ➕ Tambah Pengeluaran Baru
            </button>
          </div>
        </div>
        <div class="card-body">
          <!-- Filter Controls -->
          <div class="filter-bar">
            <input type="text" id="searchKeluar" class="search-input" placeholder="🔍 Cari nama item, nota, vendor..." oninput="renderKeluarTable()">
            <select id="filterKategoriKeluar" onchange="renderKeluarTable()">
              <option value="">Semua Kategori</option>
              <!-- Diisi via JS -->
            </select>
            <select id="sortKeluar" onchange="renderKeluarTable()">
              <option value="date-desc">Tanggal Terbaru</option>
              <option value="date-asc">Tanggal Terlama</option>
              <option value="amount-desc">Nominal Terbesar</option>
              <option value="amount-asc">Nominal Terkecil</option>
            </select>
          </div>

          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width: 40px;" class="text-center">No</th>
                  <th style="width: 95px;">Tanggal</th>
                  <th>Kategori</th>
                  <th>Nama Item / Uraian Pengeluaran</th>
                  <th class="text-center">Qty</th>
                  <th>Satuan</th>
                  <th class="text-right">Harga Satuan</th>
                  <th class="text-right">Total Biaya</th>
                  <th>Metode Bayar</th>
                  <th>No. Nota/Vendor</th>
                  <th class="text-center" style="width: 80px;">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbodyKeluar">
                <!-- Diisi via JavaScript -->
              </tbody>
              <tfoot id="tfootKeluar" style="font-weight: 700; background: #f8fafc;">
                <!-- Total -->
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 3: CATATAN UANG MASUK -->
    <div id="tab-masuk" class="tab-pane">
      <div class="card">
        <div class="card-header page-header-green">
          <div class="card-title title-green">
            <span class="title-icon-badge icon-green">💰</span>
            <div class="title-content">
              <span class="page-tag tag-green">Halaman 3 • Uang Masuk</span>
              <span class="title-main">Riwayat Uang Masuk / Suntikan Modal Usaha</span>
              <span class="title-sub">Catatan setoran modal awal pemilik, penanaman dana mitra, dan kas cadangan</span>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-pdf btn-sm" onclick="exportPagePDF('tab-masuk', 'Riwayat Uang Masuk & Modal Usaha Toko Tambun')" title="Ekspor atau cetak halaman ini ke format PDF">
              📄 Ekspor PDF
            </button>
            <button class="btn btn-success btn-sm" onclick="openModal('modalMasuk')">
              ➕ Tambah Uang Masuk
            </button>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width: 40px;" class="text-center">No</th>
                  <th style="width: 100px;">Tanggal</th>
                  <th>Sumber Dana / Pihak</th>
                  <th>Kategori Masuk</th>
                  <th class="text-right">Jumlah (Rp)</th>
                  <th>Metode / Rekening</th>
                  <th>No. Referensi / Bukti</th>
                  <th>Keterangan</th>
                  <th class="text-center" style="width: 80px;">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbodyMasuk">
                <!-- Diisi via JavaScript -->
              </tbody>
              <tfoot id="tfootMasuk" style="font-weight: 700; background: #f8fafc;">
                <!-- Total -->
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 4: RENCANA / SISA PEMBAYARAN / PELUNASAN -->
    <div id="tab-pelunasan" class="tab-pane">
      <!-- Mini KPI Cards untuk Pelunasan -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; margin-bottom: 20px;">
        <div class="kpi-card blue" style="padding: 16px;">
          <div class="kpi-label">
            <span>Total Komitmen Tagihan</span>
            <span>📑</span>
          </div>
          <div class="kpi-value" id="kpiPelunasanTotalTagihan">Rp 0</div>
          <div class="kpi-sub" id="kpiPelunasanCount">0 vendor/kontrak tercatat</div>
        </div>

        <div class="kpi-card emerald" style="padding: 16px;">
          <div class="kpi-label">
            <span>Sudah Dibayar (DP/Termin)</span>
            <span>💳</span>
          </div>
          <div class="kpi-value" id="kpiPelunasanSudahBayar" style="color: #059669;">Rp 0</div>
          <div class="kpi-sub" id="kpiPelunasanPct">0% telah dibayarkan</div>
        </div>

        <div class="kpi-card rose" style="padding: 16px;">
          <div class="kpi-label">
            <span>Sisa Hutang / Harus Dilunasi</span>
            <span>⏳</span>
          </div>
          <div class="kpi-value" id="kpiPelunasanSisa" style="color: #dc2626;">Rp 0</div>
          <div class="kpi-sub" id="kpiPelunasanSisaSub">Kewajiban pelunasan mendatang</div>
        </div>

        <div class="kpi-card indigo" style="padding: 16px;">
          <div class="kpi-label">
            <span>Kesiapan Kas Bersih</span>
            <span>🏦</span>
          </div>
          <div class="kpi-value" id="kpiPelunasanKesiapanKas">Rp 0</div>
          <div class="kpi-sub" id="kpiPelunasanKesiapanSub">Sisa Kas Riil - Sisa Tagihan</div>
        </div>
      </div>

      <div class="card">
        <div class="card-header page-header-amber">
          <div class="card-title title-amber">
            <span class="title-icon-badge icon-amber">⏳</span>
            <div class="title-content">
              <span class="page-tag tag-amber">Halaman 4 • Rencana Pelunasan</span>
              <span class="title-main">Rencana & Sisa Pembayaran / Pelunasan Tagihan Vendor</span>
              <span class="title-sub">Monitoring komitmen kontrak bertahap, uang muka (DP), sisa hutang & jatuh tempo rekanan</span>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-pdf btn-sm" onclick="exportPagePDF('tab-pelunasan', 'Rencana & Sisa Pelunasan Tagihan Vendor')" title="Ekspor atau cetak halaman ini ke format PDF">
              📄 Ekspor PDF
            </button>
            <button class="btn btn-warning btn-sm" onclick="manualSaveData()" style="background-color: #f59e0b; color: #0f172a; font-weight: 700; border: 1px solid #d97706;">
              💾 Simpan Perubahan Data
            </button>
            <button class="btn btn-primary btn-sm" onclick="openModalTambahPelunasan()">
              ➕ Tambah Rencana / Tagihan Pelunasan
            </button>
          </div>
        </div>
        <div class="card-body">
          <!-- Filter Controls -->
          <div class="filter-bar">
            <input type="text" id="searchPelunasan" class="search-input" placeholder="🔍 Cari vendor, uraian pekerjaan, syarat pelunasan..." oninput="renderPelunasanTable()">
            <select id="filterStatusPelunasan" onchange="renderPelunasanTable()">
              <option value="">Semua Status Tagihan</option>
              <option value="Belum Lunas">Belum Lunas (Belum Bayar + Sebagian)</option>
              <option value="Belum Bayar">Belum Dibayar Sama Sekali</option>
              <option value="Sebagian">Sebagian / DP Terbayar</option>
              <option value="Lunas">Sudah Lunas</option>
            </select>
            <select id="filterKategoriPelunasan" onchange="renderPelunasanTable()">
              <option value="">Semua Kategori</option>
              <!-- Diisi via JS -->
            </select>
            <select id="sortPelunasan" onchange="renderPelunasanTable()">
              <option value="tempo-asc">Jatuh Tempo Terdekat</option>
              <option value="tempo-desc">Jatuh Tempo Terjauh</option>
              <option value="sisa-desc">Sisa Tagihan Terbesar</option>
              <option value="total-desc">Total Tagihan Terbesar</option>
            </select>
          </div>

          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width: 35px;" class="text-center">No</th>
                  <th>Nama Vendor / Pihak</th>
                  <th>Uraian Pekerjaan / Pengadaan</th>
                  <th>Kategori</th>
                  <th class="text-right">Total Tagihan (Rp)</th>
                  <th class="text-right">Sudah Dibayar (Rp)</th>
                  <th class="text-right">Sisa Pelunasan (Rp)</th>
                  <th style="width: 105px;">Jatuh Tempo</th>
                  <th class="text-center" style="width: 110px;">Status</th>
                  <th>Catatan / Syarat Pelunasan</th>
                  <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbodyPelunasan">
                <!-- Diisi via JavaScript -->
              </tbody>
              <tfoot id="tfootPelunasan" style="font-weight: 700; background: #f8fafc;">
                <!-- Total baris -->
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 5: VISUAL & ANALISIS GRAFIK -->
    <div id="tab-grafik" class="tab-pane">
      <div class="card" style="margin-bottom: 20px;">
        <div class="card-header page-header-purple">
          <div class="card-title title-purple">
            <span class="title-icon-badge icon-purple">📈</span>
            <div class="title-content">
              <span class="page-tag tag-purple">Halaman 5 • Analisis Grafik</span>
              <span class="title-main">Visualisasi Anggaran & Analisis Grafik Keuangan</span>
              <span class="title-sub">Diagram perbandingan budget vs realisasi, komposisi biaya, dan item pengeluaran prioritas</span>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-pdf btn-sm" onclick="exportPagePDF('tab-grafik', 'Visualisasi Anggaran & Analisis Grafik')" title="Ekspor atau cetak grafik ini ke format PDF">
              📄 Ekspor PDF
            </button>
          </div>
        </div>
      </div>

      <div class="charts-row">
        <!-- Chart: Pengeluaran per Kategori (Bar) -->
        <div class="chart-box" style="border-top: 3px solid #8b5cf6;">
          <div class="chart-title" style="color: #6d28d9;">📊 Perbandingan Budget vs Realisasi per Kategori</div>
          <div id="chartBudgetVsActual" style="min-height: 280px; display: flex; flex-direction: column; gap: 14px;">
            <!-- Render via JS -->
          </div>
        </div>

        <!-- Chart: Breakdown Porsi Pengeluaran -->
        <div class="chart-box" style="border-top: 3px solid #a855f7;">
          <div class="chart-title" style="color: #7e22ce;">🥧 Proporsi Pengeluaran per Kategori</div>
          <div id="chartDonutContainer" style="min-height: 280px; display: flex; flex-direction: column; gap: 8px;">
            <!-- Render via JS -->
          </div>
        </div>
      </div>

      <!-- Top 5 Pengeluaran Terbesar -->
      <div class="card">
        <div class="card-header page-header-purple" style="border-left-color: #a855f7 !important;">
          <div class="card-title title-purple">
            <span class="title-icon-badge icon-purple" style="font-size: 16px; width: 34px; height: 34px;">🏆</span>
            <div class="title-content">
              <span class="title-main" style="font-size: 15px;">5 Item Pengeluaran Terbesar (Prioritas Pengawasan)</span>
            </div>
          </div>
        </div>
        <div class="card-body" style="padding: 0;">
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width: 40px;" class="text-center">Peringkat</th>
                  <th>Nama Item Pengeluaran</th>
                  <th>Kategori</th>
                  <th class="text-right">Total Biaya</th>
                  <th class="text-right">% Terhadap Total Keluar</th>
                </tr>
              </thead>
              <tbody id="tbodyTopExpenses">
                <!-- Diisi via JS -->
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 6: KELOLA KATEGORI BUDGET -->
    <div id="tab-kategori" class="tab-pane">
      <div class="card">
        <div class="card-header page-header-teal">
          <div class="card-title title-teal">
            <span class="title-icon-badge icon-teal">⚙️</span>
            <div class="title-content">
              <span class="page-tag tag-teal">Halaman 6 • Kelola Kategori</span>
              <span class="title-main">Manajemen Kategori & Plafon Budget Toko</span>
              <span class="title-sub">Tambah kategori baru, edit nama & nominal plafon anggaran, serta penyesuaian otomatis</span>
            </div>
          </div>
          <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button class="btn btn-pdf btn-sm" onclick="exportPagePDF('tab-kategori', 'Manajemen Kategori & Plafon Budget Toko')" title="Ekspor atau cetak master kategori ini ke format PDF">
              📄 Ekspor PDF
            </button>
            <button class="btn btn-warning btn-sm" onclick="manualSaveData()" style="background-color: #f59e0b; color: #0f172a; font-weight: 700; border: 1px solid #d97706;">
              💾 Simpan Perubahan Data
            </button>
            <button class="btn btn-primary btn-sm" onclick="openModalTambahKategori()">
              ➕ Tambah Kategori Baru
            </button>
          </div>
        </div>
        <div class="card-body">
          <p style="font-size: 13px; color: var(--gray-600); margin-bottom: 16px;">
            Anda dapat <strong>menambah kategori baru</strong>, <strong>mengubah nama atau nominal plafon budget</strong>, serta <strong>menghapus kategori</strong>. Setiap perubahan nama kategori akan secara otomatis memperbarui transaksi pengeluaran terkait.
          </p>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width: 40px;" class="text-center">No</th>
                  <th>Nama Kategori</th>
                  <th class="text-right">Plafon Budget (Rp)</th>
                  <th class="text-right">Realisasi Pengeluaran</th>
                  <th class="text-right">Sisa Budget</th>
                  <th class="text-center" style="width: 100px;">Status</th>
                  <th class="text-center" style="width: 160px;">Aksi</th>
                </tr>
              </thead>
              <tbody id="tbodyManageCategories">
                <!-- Diisi via JS -->
              </tbody>
              <tfoot id="tfootManageCategories" style="font-weight: 700; background: #f8fafc;">
                <!-- Total -->
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <!-- Cadangan & Pemulihan Data -->
      <div class="card">
        <div class="card-header page-header-teal" style="border-left-color: #0d9488 !important; background: linear-gradient(to right, #f0fdfa, #ffffff) !important;">
          <div class="card-title title-teal">
            <span class="title-icon-badge icon-teal" style="font-size: 16px; width: 34px; height: 34px;">💾</span>
            <div class="title-content">
              <span class="title-main" style="font-size: 15px; color: #0f766e;">Cadangan (Backup) & Pemulihan Data</span>
            </div>
          </div>
        </div>
        <div class="card-body" style="display: flex; gap: 12px; flex-wrap: wrap;">
          <button class="btn btn-light" onclick="backupDataJSON()">
            📥 Download Backup JSON
          </button>
          <label class="btn btn-light" style="cursor: pointer;">
            📤 Restore dari JSON <input type="file" id="fileRestore" accept=".json" style="display:none;" onchange="restoreDataJSON(event)">
          </label>
          <button class="btn btn-light" onclick="resetToDefaultData()">
            🔄 Reset ke Data Standar Tambun
          </button>
          <button class="btn btn-light" onclick="clearPemakaianDana()" style="color: #dc2626; border-color: #fecaca;">
            🧹 Hapus Pemakaian Dana Saja
          </button>
          <button class="btn btn-danger" onclick="clearAllData()">
            🗑️ Kosongkan Semua Data
          </button>
        </div>
      </div>
    </div>

    <!-- TOAST NOTIFIKASI SIMPAN PERUBAHAN -->
    <div id="toastNotification" class="toast-popup">
      <span style="font-size: 26px;">✅</span>
      <div style="flex: 1;">
        <div style="font-weight: 700; font-size: 14px; color: #0f172a; margin-bottom: 2px;" id="toastTitle">Perubahan Berhasil Disimpan!</div>
        <div style="font-size: 12px; color: #475569; margin-bottom: 8px;" id="toastDesc">Semua data (Kategori, Uang Masuk & Uang Keluar) telah tersimpan aman di database SQL.</div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
          <button class="btn btn-light btn-sm" onclick="backupDataJSON()" style="font-size: 11px; padding: 4px 8px;">📥 Unduh Cadangan JSON</button>
          <button class="btn btn-light btn-sm" onclick="exportToExcel()" style="font-size: 11px; padding: 4px 8px;">📊 Unduh Excel</button>
        </div>
      </div>
      <button onclick="hideToast()" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #94a3b8; line-height: 1;">&times;</button>
    </div>

  </main>

  <!-- MODAL: KELOLA KATEGORI (TAMBAH / EDIT) -->
  <div class="modal-overlay" id="modalKategori">
    <div class="modal">
      <div class="modal-header">
        <h3 class="modal-title" id="titleModalKategori">
          <span>🏷️</span> Tambah Kategori Baru
        </h3>
        <button class="modal-close" onclick="closeModal('modalKategori')">&times;</button>
      </div>
      <form id="formKategori" onsubmit="saveKategori(event)">
        <input type="hidden" id="kategoriId">
        <input type="hidden" id="kategoriOldName">
        <div class="modal-body">
          <div class="form-grid">
            <div class="form-group full">
              <label for="kategoriNama">Nama Kategori *</label>
              <input type="text" id="kategoriNama" placeholder="Contoh: Sewa & Tempat, Renovasi & Interior, dll." required>
            </div>
            <div class="form-group full">
              <label for="kategoriBudget">Nominal Plafon Budget (Rp) *</label>
              <input type="number" id="kategoriBudget" min="0" placeholder="0" oninput="previewKategoriBudget()" required>
              <div id="previewKategoriBudgetTxt" style="font-size: 13px; font-weight: 700; color: #1e3a8a; margin-top: 4px;">Rp 0</div>
            </div>
            <div class="form-group full">
              <label for="kategoriCatatan">Catatan / Keterangan Kategori (Opsional)</label>
              <input type="text" id="kategoriCatatan" placeholder="Contoh: Pagu anggaran mencakup biaya material dan tukang.">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" onclick="closeModal('modalKategori')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitKategori">Simpan Kategori</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: CATAT UANG KELUAR -->
  <div class="modal-overlay" id="modalKeluar">
    <div class="modal">
      <div class="modal-header">
        <h3 class="modal-title" id="titleModalKeluar">Catat Pengeluaran Baru</h3>
        <button class="modal-close" onclick="closeModal('modalKeluar')">&times;</button>
      </div>
      <form id="formKeluar" onsubmit="saveKeluar(event)">
        <input type="hidden" id="keluarId">
        <div class="modal-body">
          <div class="form-grid">
            <div class="form-group">
              <label for="keluarTanggal">Tanggal Transaksi *</label>
              <input type="date" id="keluarTanggal" required>
            </div>
            <div class="form-group">
              <label for="keluarKategori">Kategori Pengeluaran *</label>
              <select id="keluarKategori" required>
                <!-- Opsi kategori -->
              </select>
            </div>
            <div class="form-group full">
              <label for="keluarItem">Nama Item / Uraian Barang / Jasa *</label>
              <input type="text" id="keluarItem" placeholder="Contoh: Rak Gondola Double Island Tengah" required>
            </div>
            <div class="form-group">
              <label for="keluarQty">Jumlah (Qty) *</label>
              <input type="number" id="keluarQty" min="1" step="any" value="1" oninput="calcKeluarTotal()" required>
            </div>
            <div class="form-group">
              <label for="keluarSatuan">Satuan</label>
              <input type="text" id="keluarSatuan" placeholder="Contoh: Unit, Pcs, Paket, HOK, Pail" value="Unit">
            </div>
            <div class="form-group">
              <label for="keluarHarga">Harga Satuan (Rp) *</label>
              <input type="number" id="keluarHarga" min="0" placeholder="0" oninput="calcKeluarTotal()" required>
            </div>
            <div class="form-group">
              <label for="keluarTotal">Total Biaya (Rp)</label>
              <input type="text" id="keluarTotal" readonly style="background: var(--gray-100); font-weight: 700;">
            </div>
            <div class="form-group">
              <label for="keluarMetode">Metode Pembayaran</label>
              <select id="keluarMetode">
                <option value="Transfer BCA">Transfer BCA</option>
                <option value="Transfer Mandiri">Transfer Mandiri</option>
                <option value="Transfer BRI / BNI">Transfer BRI / BNI</option>
                <option value="Tunai / Kas">Tunai / Kas</option>
                <option value="QRIS / Debit">QRIS / Debit</option>
              </select>
            </div>
            <div class="form-group">
              <label for="keluarNota">No. Nota / Kwitansi / Vendor</label>
              <input type="text" id="keluarNota" placeholder="Contoh: INV-8821 atau Toko Bangunan Maju">
            </div>
            <div class="form-group full">
              <label for="keluarKet">Keterangan / Catatan Tambahan</label>
              <textarea id="keluarKet" rows="2" placeholder="Catatan spesifikasi garansi, kontak teknisi, dll."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" onclick="closeModal('modalKeluar')">Batal</button>
          <button type="submit" class="btn btn-danger">Simpan Pengeluaran</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: CATAT UANG MASUK -->
  <div class="modal-overlay" id="modalMasuk">
    <div class="modal">
      <div class="modal-header">
        <h3 class="modal-title" id="titleModalMasuk">Catat Uang Masuk / Modal</h3>
        <button class="modal-close" onclick="closeModal('modalMasuk')">&times;</button>
      </div>
      <form id="formMasuk" onsubmit="saveMasuk(event)">
        <input type="hidden" id="masukId">
        <div class="modal-body">
          <div class="form-grid">
            <div class="form-group">
              <label for="masukTanggal">Tanggal Penerimaan *</label>
              <input type="date" id="masukTanggal" required>
            </div>
            <div class="form-group">
              <label for="masukKategori">Kategori Masuk *</label>
              <select id="masukKategori" required>
                <option value="Modal Awal">Modal Awal Pemilik</option>
                <option value="Tambahan Modal">Tambahan Modal Partner / Investor</option>
                <option value="Pinjaman Usaha">Pinjaman Usaha / Kredit</option>
                <option value="Dana Talangan">Dana Talangan / Kas Operasional</option>
                <option value="Penjualan Awal">Penjualan Awal (Pre-Opening)</option>
              </select>
            </div>
            <div class="form-group full">
              <label for="masukSumber">Sumber Dana / Pihak Penyetor *</label>
              <input type="text" id="masukSumber" placeholder="Contoh: Modal Pribadi Pemilik atau Mitra B" required>
            </div>
            <div class="form-group">
              <label for="masukJumlah">Jumlah Uang Masuk (Rp) *</label>
              <input type="number" id="masukJumlah" min="1" placeholder="0" required>
            </div>
            <div class="form-group">
              <label for="masukMetode">Metode Penerimaan / Masuk Rekening</label>
              <select id="masukMetode">
                <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                <option value="Transfer Mandiri">Transfer Mandiri</option>
                <option value="Transfer BRI / BNI">Transfer BRI / BNI</option>
                <option value="Tunai / Kasir">Tunai / Kasir</option>
              </select>
            </div>
            <div class="form-group">
              <label for="masukRef">No. Referensi / Bukti Setor</label>
              <input type="text" id="masukRef" placeholder="Contoh: TRF-BCA-001">
            </div>
            <div class="form-group">
              <label for="masukKet">Keterangan Tambahan</label>
              <input type="text" id="masukKet" placeholder="Contoh: Setoran modal tahap 1">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" onclick="closeModal('modalMasuk')">Batal</button>
          <button type="submit" class="btn btn-success">Simpan Uang Masuk</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: RENCANA / TAGIHAN PELUNASAN -->
  <div class="modal-overlay" id="modalPelunasan">
    <div class="modal">
      <div class="modal-header">
        <h3 class="modal-title" id="titleModalPelunasan">
          <span>⏳</span> Tambah Rencana / Tagihan Pelunasan
        </h3>
        <button class="modal-close" onclick="closeModal('modalPelunasan')">&times;</button>
      </div>
      <form id="formPelunasan" onsubmit="savePelunasan(event)">
        <input type="hidden" id="pelunasanId">
        <div class="modal-body">
          <div class="form-grid">
            <div class="form-group full">
              <label for="pelunasanVendor">Nama Vendor / Kontraktor / Pihak Penagih *</label>
              <input type="text" id="pelunasanVendor" placeholder="Contoh: Workshop Mebel Tambun, Pemilik Ruko, Mandor Budi" required>
            </div>
            <div class="form-group full">
              <label for="pelunasanItem">Rincian Pekerjaan / Pengadaan *</label>
              <input type="text" id="pelunasanItem" placeholder="Contoh: Pembuatan Meja Kasir Custom HPL Minimalis" required>
            </div>
            <div class="form-group">
              <label for="pelunasanKategori">Kategori Budget Terkait *</label>
              <select id="pelunasanKategori" required>
                <!-- Diisi via JS -->
              </select>
            </div>
            <div class="form-group">
              <label for="pelunasanJatuhTempo">Target / Tanggal Jatuh Tempo Pelunasan</label>
              <input type="date" id="pelunasanJatuhTempo">
            </div>
            <div class="form-group">
              <label for="pelunasanTotal">Total Nilai Tagihan / Kontrak (Rp) *</label>
              <input type="number" id="pelunasanTotal" min="1" placeholder="0" oninput="calcPelunasanPreview()" required>
              <div id="previewPelunasanTotalTxt" style="font-size: 12px; font-weight: 700; color: #1e3a8a; margin-top: 3px;">Rp 0</div>
            </div>
            <div class="form-group">
              <label for="pelunasanSudahBayar">Sudah Dibayar / Uang Muka (DP) (Rp)</label>
              <input type="number" id="pelunasanSudahBayar" min="0" placeholder="0" value="0" oninput="calcPelunasanPreview()">
              <div id="previewPelunasanSudahBayarTxt" style="font-size: 12px; font-weight: 700; color: #059669; margin-top: 3px;">Rp 0</div>
            </div>
            <div class="form-group full" style="background: var(--gray-100); padding: 12px; border-radius: var(--radius-md);">
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 13px; font-weight: 600; color: var(--gray-700);">Sisa Pembayaran yang Masih Harus Dilunasi:</span>
                <span id="previewPelunasanSisaTxt" style="font-size: 16px; font-weight: 800; color: #dc2626;">Rp 0</span>
              </div>
            </div>
            <div class="form-group full">
              <label for="pelunasanSyarat">Catatan / Syarat Pelunasan</label>
              <input type="text" id="pelunasanSyarat" placeholder="Contoh: Pelunasan setelah meja kasir diantar dan dicek fisik.">
            </div>
            <div class="form-group full" id="groupPelunasanCatatKeluar" style="display: flex; flex-direction: row; align-items: center; gap: 8px;">
              <input type="checkbox" id="pelunasanCatatKeluar" style="width: 16px; height: 16px; cursor: pointer;">
              <label for="pelunasanCatatKeluar" style="font-size: 12px; cursor: pointer; color: var(--gray-800);">
                Otomatis catat uang muka / DP ini ke <strong>Daftar Uang Keluar</strong> sekarang
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" onclick="closeModal('modalPelunasan')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitPelunasan">Simpan Rencana Pelunasan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: BAYAR / ANGSURAN PELUNASAN -->
  <div class="modal-overlay" id="modalBayarPelunasan">
    <div class="modal">
      <div class="modal-header">
        <h3 class="modal-title">
          <span>💳</span> Catat Pembayaran / Pelunasan Tagihan
        </h3>
        <button class="modal-close" onclick="closeModal('modalBayarPelunasan')">&times;</button>
      </div>
      <form id="formBayarPelunasan" onsubmit="saveBayarPelunasan(event)">
        <input type="hidden" id="bayarTargetId">
        <div class="modal-body">
          <div style="background: var(--primary-light); padding: 14px; border-radius: var(--radius-md); border-left: 4px solid var(--primary); margin-bottom: 16px;">
            <div style="font-size: 12px; color: var(--gray-600); margin-bottom: 2px;">Vendor / Kontraktor:</div>
            <div style="font-size: 15px; font-weight: 700; color: #1e3a8a;" id="bayarInfoVendor">-</div>
            <div style="font-size: 13px; color: var(--gray-700);" id="bayarInfoItem">-</div>
            <div style="display: flex; justify-content: space-between; margin-top: 8px; padding-top: 8px; border-top: 1px dashed #cbd5e1; font-size: 12px; flex-wrap: wrap; gap: 6px;">
              <span>Total Tagihan: <strong id="bayarInfoTotal">Rp 0</strong></span>
              <span>Sudah Bayar: <strong id="bayarInfoSudah" style="color: #059669;">Rp 0</strong></span>
              <span>Sisa Tagihan: <strong id="bayarInfoSisa" style="color: #dc2626; font-size: 14px;">Rp 0</strong></span>
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="bayarTanggal">Tanggal Pembayaran *</label>
              <input type="date" id="bayarTanggal" required>
            </div>
            <div class="form-group">
              <label for="bayarJumlah">Nominal Pembayaran Kali Ini (Rp) *</label>
              <div style="display: flex; gap: 6px;">
                <input type="number" id="bayarJumlah" min="1" placeholder="0" style="flex: 1;" required oninput="previewBayarJumlah()">
                <button type="button" class="btn btn-light btn-sm" onclick="setBayarLunasFull()" title="Isi dengan sisa penuh">Lunasi Penuh</button>
              </div>
              <div id="previewBayarJumlahTxt" style="font-size: 12px; font-weight: 700; color: #059669; margin-top: 3px;">Rp 0</div>
            </div>
            <div class="form-group">
              <label for="bayarMetode">Metode Pembayaran</label>
              <select id="bayarMetode">
                <option value="Transfer BCA">Transfer BCA</option>
                <option value="Transfer Mandiri">Transfer Mandiri</option>
                <option value="Transfer BRI / BNI">Transfer BRI / BNI</option>
                <option value="Tunai / Kas">Tunai / Kas</option>
                <option value="QRIS / Debit">QRIS / Debit</option>
              </select>
            </div>
            <div class="form-group">
              <label for="bayarNota">No. Nota / Kwitansi / Ref Transfer</label>
              <input type="text" id="bayarNota" placeholder="Contoh: KW-PELUNASAN-01">
            </div>
            <div class="form-group full">
              <label for="bayarCatatan">Catatan Pembayaran</label>
              <input type="text" id="bayarCatatan" placeholder="Contoh: Pembayaran termin 2 setelah barang sampai">
            </div>
            <div class="form-group full" style="display: flex; flex-direction: row; align-items: center; gap: 8px;">
              <input type="checkbox" id="bayarCatatKeluar" checked style="width: 16px; height: 16px; cursor: pointer;">
              <label for="bayarCatatKeluar" style="font-size: 12px; cursor: pointer; color: var(--gray-800);">
                Otomatis catat pembayaran ini ke <strong>Daftar Uang Keluar</strong>
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" onclick="closeModal('modalBayarPelunasan')">Batal</button>
          <button type="submit" class="btn btn-success">Simpan Pembayaran</button>
        </div>
      </form>
    </div>
  </div>

  <!-- JAVASCRIPT LOGIC (TERHUBUNG KE LARAVEL SQL DATABASE) -->
  <script>
    const INITIAL_STATE = @json($initialState);
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // STATE DARI DATABASE SQL LARAVEL
    let categories = Array.isArray(INITIAL_STATE.categories) ? INITIAL_STATE.categories : [];
    let uangMasuk = Array.isArray(INITIAL_STATE.uangMasuk) ? INITIAL_STATE.uangMasuk : [];
    let uangKeluar = Array.isArray(INITIAL_STATE.uangKeluar) ? INITIAL_STATE.uangKeluar : [];
    let rencanaPelunasan = Array.isArray(INITIAL_STATE.rencanaPelunasan) ? INITIAL_STATE.rencanaPelunasan : [];

    function applyServerState(data) {
      if (!data) return;
      categories = Array.isArray(data.categories) ? data.categories : [];
      uangMasuk = Array.isArray(data.uangMasuk) ? data.uangMasuk : [];
      uangKeluar = Array.isArray(data.uangKeluar) ? data.uangKeluar : [];
      rencanaPelunasan = Array.isArray(data.rencanaPelunasan) ? data.rencanaPelunasan : [];
      updateSavedTimestamp(data.savedAt);
      renderAll();
    }

    async function apiRequest(method, url, payload) {
      const options = {
        method: method,
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN
        }
      };
      if (payload !== undefined) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
      }

      const res = await fetch(url, options);
      const json = await res.json().catch(() => ({}));

      if (!res.ok || json.ok === false) {
        const msg = json.message || (json.errors ? Object.values(json.errors).flat().join('\n') : 'Terjadi kesalahan saat menyimpan ke database SQL.');
        throw new Error(msg);
      }

      if (json.data) {
        applyServerState(json.data);
      }
      return json;
    }

    function updateSavedTimestamp(serverTimeStr) {
      const now = new Date();
      const timeStr = serverTimeStr || (now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB');
      const dot = document.getElementById('saveStatusDot');
      const txt = document.getElementById('saveStatusText');
      if (dot && txt) {
        dot.textContent = '🟢';
        txt.textContent = 'Tersimpan SQL: ' + timeStr;
      }
    }

    async function manualSaveData() {
      const btn = document.getElementById('btnSimpanPerubahan');
      const btnIcon = document.getElementById('btnSimpanIcon');
      const btnText = document.getElementById('btnSimpanText');

      if (btnIcon && btnText) {
        btnIcon.textContent = '⏳';
        btnText.textContent = 'Menyimpan...';
      }

      try {
        await apiRequest('POST', '/api/sync', {});

        if (btnIcon && btnText) {
          btnIcon.textContent = '✅';
          btnText.textContent = 'Data Berhasil Disimpan!';
          if (btn) {
            btn.style.backgroundColor = '#10b981';
            btn.style.color = '#ffffff';
            btn.style.borderColor = '#059669';
          }
        }

        showToast('Perubahan Berhasil Disimpan!', 'Semua data (Kategori, Uang Masuk, Uang Keluar & Pelunasan) telah tersimpan aman di database SQL.');
      } catch (err) {
        alert('Gagal menyinkronkan ke database SQL: ' + err.message);
      } finally {
        setTimeout(() => {
          if (btnIcon && btnText) {
            btnIcon.textContent = '💾';
            btnText.textContent = 'Simpan Perubahan Data';
            if (btn) {
              btn.style.backgroundColor = '#f59e0b';
              btn.style.color = '#0f172a';
              btn.style.borderColor = '#d97706';
            }
          }
        }, 2200);
      }
    }

    let toastTimeout = null;
    function showToast(title, desc) {
      const toast = document.getElementById('toastNotification');
      if (!toast) return;
      if (title) document.getElementById('toastTitle').textContent = title;
      if (desc) document.getElementById('toastDesc').textContent = desc;

      toast.classList.add('show');
      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        hideToast();
      }, 4500);
    }

    function hideToast() {
      const toast = document.getElementById('toastNotification');
      if (toast) toast.classList.remove('show');
    }

    // FORMATTERS
    function formatIDR(num) {
      return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
      }).format(num || 0);
    }

    function formatDate(dateStr) {
      if (!dateStr) return '-';
      const parts = dateStr.split('-');
      if (parts.length === 3) {
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return `${parts[2]} ${months[parseInt(parts[1], 10) - 1]} ${parts[0]}`;
      }
      return dateStr;
    }

    // CALCULATIONS
    function calculateMetrics() {
      const totalMasuk = uangMasuk.reduce((sum, item) => sum + (Number(item.jumlah) || 0), 0);
      const totalBudget = categories.reduce((sum, item) => sum + (Number(item.budget) || 0), 0);

      // Category breakdown
      const catRealization = {};
      categories.forEach(c => { catRealization[c.name] = 0; });

      uangKeluar.forEach(item => {
        const total = (Number(item.qty) || 1) * (Number(item.harga) || 0);
        if (catRealization[item.kategori] !== undefined) {
          catRealization[item.kategori] += total;
        } else {
          catRealization[item.kategori] = total;
        }
      });

      const totalKeluar = uangKeluar.reduce((sum, item) => sum + ((Number(item.qty) || 1) * (Number(item.harga) || 0)), 0);
      const sisaBudget = totalBudget - totalKeluar;
      const sisaKas = totalMasuk - totalKeluar;
      const percentUsed = totalBudget > 0 ? (totalKeluar / totalBudget * 100) : 0;

      // Pelunasan metrics
      const totalPelunasanTagihan = rencanaPelunasan.reduce((sum, item) => sum + (Number(item.total) || 0), 0);
      const totalPelunasanSudahBayar = rencanaPelunasan.reduce((sum, item) => sum + (Number(item.sudahBayar) || 0), 0);
      const totalPelunasanSisa = Math.max(0, totalPelunasanTagihan - totalPelunasanSudahBayar);
      const kesiapanKasBersih = sisaKas - totalPelunasanSisa;

      return {
        totalMasuk,
        totalBudget,
        totalKeluar,
        sisaBudget,
        sisaKas,
        percentUsed,
        catRealization,
        totalPelunasanTagihan,
        totalPelunasanSudahBayar,
        totalPelunasanSisa,
        kesiapanKasBersih
      };
    }

    // FUNGSI WARNA BACKGROUND & TULISAN SETIAP KATEGORI
    function getCategoryBadge(catName) {
      if (!catName) return '-';
      const clean = catName.trim();
      let badgeClass = '';
      if (clean.includes('Sewa')) badgeClass = 'badge-cat-sewa';
      else if (clean.includes('Renovasi')) badgeClass = 'badge-cat-renov';
      else if (clean.includes('Peralatan') || clean.includes('Mesin')) badgeClass = 'badge-cat-mesin';
      else if (clean.includes('Perizinan') || clean.includes('Legal')) badgeClass = 'badge-cat-legal';
      else if (clean.includes('Stok')) badgeClass = 'badge-cat-stok';
      else if (clean.includes('Pemasaran') || clean.includes('Opening')) badgeClass = 'badge-cat-promo';
      else if (clean.includes('Operasional') || clean.includes('Kas Kecil')) badgeClass = 'badge-cat-ops';
      else if (clean.includes('Tak Terduga') || clean.includes('Cadangan')) badgeClass = 'badge-cat-duga';
      else {
        const palette = [
          'background-color: #e0f2fe !important; color: #0369a1 !important; border: 1px solid #bae6fd !important;',
          'background-color: #fce7f3 !important; color: #be185d !important; border: 1px solid #fbcfe8 !important;',
          'background-color: #fae8ff !important; color: #a21caf !important; border: 1px solid #f5d0fe !important;',
          'background-color: #fef9c3 !important; color: #a16207 !important; border: 1px solid #fef08a !important;',
          'background-color: #ecfeff !important; color: #0e7490 !important; border: 1px solid #a5f3fc !important;'
        ];
        let hash = 0;
        for (let i = 0; i < clean.length; i++) hash = clean.charCodeAt(i) + ((hash << 5) - hash);
        const style = palette[Math.abs(hash) % palette.length];
        return `<span class="badge" style="${style} font-weight: 700; font-size: 11px;">${clean}</span>`;
      }
      return `<span class="badge ${badgeClass}" style="font-weight: 700; font-size: 11px;">${clean}</span>`;
    }

    // RENDER FUNCTIONS
    function renderKPIs() {
      const m = calculateMetrics();

      document.getElementById('kpiTotalMasuk').textContent = formatIDR(m.totalMasuk);
      document.getElementById('kpiCountMasuk').textContent = `${uangMasuk.length} transaksi`;

      document.getElementById('kpiTotalBudget').textContent = formatIDR(m.totalBudget);

      document.getElementById('kpiTotalKeluar').textContent = formatIDR(m.totalKeluar);
      document.getElementById('kpiCountKeluar').textContent = `${uangKeluar.length} item`;

      document.getElementById('kpiSisaBudget').textContent = formatIDR(m.sisaBudget);
      const pctSisa = m.totalBudget > 0 ? ((m.sisaBudget / m.totalBudget) * 100).toFixed(1) : 0;
      document.getElementById('kpiSisaBudgetSub').textContent = `Sisa kuota: ${pctSisa}% (${formatIDR(m.sisaBudget)})`;

      document.getElementById('kpiSisaKas').textContent = formatIDR(m.sisaKas);

      if (document.getElementById('kpiPelunasanTotalTagihan')) {
        document.getElementById('kpiPelunasanTotalTagihan').textContent = formatIDR(m.totalPelunasanTagihan);
        document.getElementById('kpiPelunasanCount').textContent = `${rencanaPelunasan.length} vendor/kontrak tercatat`;
        document.getElementById('kpiPelunasanSudahBayar').textContent = formatIDR(m.totalPelunasanSudahBayar);
        const pctLunas = m.totalPelunasanTagihan > 0 ? (m.totalPelunasanSudahBayar / m.totalPelunasanTagihan * 100).toFixed(1) : 0;
        document.getElementById('kpiPelunasanPct').textContent = `${pctLunas}% telah dibayarkan`;
        document.getElementById('kpiPelunasanSisa').textContent = formatIDR(m.totalPelunasanSisa);
        document.getElementById('kpiPelunasanKesiapanKas').textContent = formatIDR(m.kesiapanKasBersih);
        document.getElementById('kpiPelunasanKesiapanSub').textContent = m.kesiapanKasBersih >= 0 ? '🟢 Kas aman menutup seluruh tagihan' : '🔴 Kas kurang ' + formatIDR(Math.abs(m.kesiapanKasBersih));
      }

      const pFill = document.getElementById('budgetProgressFill');
      const pLabel = document.getElementById('budgetPercentText');
      const badgeContainer = document.getElementById('budgetBadgeContainer');

      const clampedPercent = Math.min(Math.max(m.percentUsed, 0), 100);
      pFill.style.width = `${clampedPercent}%`;
      pLabel.textContent = `${m.percentUsed.toFixed(1)}% Terpakai`;

      if (m.totalKeluar > m.totalBudget) {
        pFill.style.background = '#dc2626';
        badgeContainer.innerHTML = `<span class="badge badge-danger">OVER BUDGET (${formatIDR(m.totalKeluar - m.totalBudget)})</span>`;
      } else if (m.percentUsed >= 85) {
        pFill.style.background = '#d97706';
        badgeContainer.innerHTML = `<span class="badge badge-warning">WASPADA (> 85% TERPAKAI)</span>`;
      } else {
        pFill.style.background = '#059669';
        badgeContainer.innerHTML = `<span class="badge badge-success">STATUS AMAN DALAM BUDGET</span>`;
      }
    }

    function renderBudgetSummaryTable() {
      const m = calculateMetrics();
      const tbody = document.getElementById('tbodyBudgetCategory');
      const tfoot = document.getElementById('tfootBudgetCategory');
      tbody.innerHTML = '';

      categories.forEach((cat, index) => {
        const keluar = m.catRealization[cat.name] || 0;
        const sisa = cat.budget - keluar;
        const pct = cat.budget > 0 ? (keluar / cat.budget * 100) : 0;

        let statusBadge = '<span class="badge badge-success">AMAN</span>';
        let barColor = '#10b981';

        if (keluar > cat.budget) {
          statusBadge = '<span class="badge badge-danger">OVER</span>';
          barColor = '#ef4444';
        } else if (pct >= 85) {
          statusBadge = '<span class="badge badge-warning">WASPADA</span>';
          barColor = '#f59e0b';
        }

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="text-center">${index + 1}</td>
          <td>
            <div style="margin-bottom: 2px;">${getCategoryBadge(cat.name)}</div>
            ${cat.desc ? `<div style="font-size: 11px; color: #64748b; margin-top: 2px;">${cat.desc}</div>` : ''}
          </td>
          <td class="text-right">${formatIDR(cat.budget)}</td>
          <td class="text-right" style="font-weight: 600; color: #dc2626;">${formatIDR(keluar)}</td>
          <td class="text-right" style="font-weight: 700; color: ${sisa < 0 ? '#dc2626' : '#059669'};">${formatIDR(sisa)}</td>
          <td>
            <div style="font-size: 11px; display: flex; justify-content: space-between; margin-bottom: 3px;">
              <span>${pct.toFixed(1)}%</span>
            </div>
            <div style="background: #e2e8f0; height: 6px; border-radius: 99px; overflow: hidden;">
              <div style="width: ${Math.min(pct, 100)}%; height: 100%; background: ${barColor};"></div>
            </div>
          </td>
          <td class="text-center">${statusBadge}</td>
          <td class="text-center">
            <div class="action-btn-group">
              <button class="btn btn-light btn-sm" onclick="editKategori('${cat.id}')" title="Edit Kategori & Plafon">✏️ Edit</button>
              <button class="btn btn-light btn-sm" onclick="hapusKategori('${cat.id}')" title="Hapus Kategori" style="color: #dc2626;">🗑️</button>
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });

      tfoot.innerHTML = `
        <tr>
          <td colspan="2" style="padding: 14px;">TOTAL SEMUA KATEGORI (${categories.length} Kategori)</td>
          <td class="text-right" style="padding: 14px;">${formatIDR(m.totalBudget)}</td>
          <td class="text-right" style="padding: 14px; color: #dc2626;">${formatIDR(m.totalKeluar)}</td>
          <td class="text-right" style="padding: 14px; color: ${m.sisaBudget < 0 ? '#dc2626' : '#059669'};">${formatIDR(m.sisaBudget)}</td>
          <td style="padding: 14px;"><strong>${m.percentUsed.toFixed(1)}%</strong></td>
          <td class="text-center" style="padding: 14px;">
            ${m.totalKeluar > m.totalBudget ? '<span class="badge badge-danger">OVER</span>' : '<span class="badge badge-success">AMAN</span>'}
          </td>
          <td class="text-center" style="padding: 14px;">
            <button class="btn btn-primary btn-sm" onclick="openModalTambahKategori()">➕ Tambah</button>
          </td>
        </tr>
      `;
    }

    function renderManageCategoriesTable() {
      const m = calculateMetrics();
      const tbody = document.getElementById('tbodyManageCategories');
      const tfoot = document.getElementById('tfootManageCategories');
      tbody.innerHTML = '';

      categories.forEach((c, idx) => {
        const keluar = m.catRealization[c.name] || 0;
        const sisa = c.budget - keluar;
        const pct = c.budget > 0 ? (keluar / c.budget * 100) : 0;
        const statusBadge = keluar > c.budget
          ? '<span class="badge badge-danger">OVER</span>'
          : (pct >= 85 ? '<span class="badge badge-warning">WASPADA</span>' : '<span class="badge badge-success">AMAN</span>');

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="text-center">${idx + 1}</td>
          <td>
            <div style="margin-bottom: 2px;">${getCategoryBadge(c.name)}</div>
            ${c.desc ? `<div style="font-size: 11px; color: #64748b; margin-top: 2px;">${c.desc}</div>` : ''}
          </td>
          <td class="text-right" style="font-weight: 600;">${formatIDR(c.budget)}</td>
          <td class="text-right" style="color: #dc2626;">${formatIDR(keluar)}</td>
          <td class="text-right" style="font-weight: 700; color: ${sisa < 0 ? '#dc2626' : '#059669'};">${formatIDR(sisa)}</td>
          <td class="text-center">${statusBadge}</td>
          <td class="text-center">
            <div class="action-btn-group">
              <button class="btn btn-light btn-sm" onclick="editKategori('${c.id}')" title="Edit Nama & Plafon">✏️ Edit</button>
              <button class="btn btn-light btn-sm" onclick="hapusKategori('${c.id}')" title="Hapus Kategori" style="color: #dc2626;">🗑️ Hapus</button>
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });

      tfoot.innerHTML = `
        <tr>
          <td colspan="2" class="text-right">TOTAL PLAFON BUDGET:</td>
          <td class="text-right" style="font-size: 14px; color: #1e3a8a;">${formatIDR(m.totalBudget)}</td>
          <td class="text-right" style="color: #dc2626;">${formatIDR(m.totalKeluar)}</td>
          <td class="text-right" style="color: ${m.sisaBudget < 0 ? '#dc2626' : '#059669'};">${formatIDR(m.sisaBudget)}</td>
          <td colspan="2"></td>
        </tr>
      `;

      updateCategoryDropdowns();
    }

    function renderKeluarTable() {
      const tbody = document.getElementById('tbodyKeluar');
      const tfoot = document.getElementById('tfootKeluar');
      const searchTerm = (document.getElementById('searchKeluar').value || '').toLowerCase();
      const catFilter = document.getElementById('filterKategoriKeluar').value;
      const sortBy = document.getElementById('sortKeluar').value;

      let filtered = [...uangKeluar];

      if (catFilter) {
        filtered = filtered.filter(item => item.kategori === catFilter);
      }

      if (searchTerm) {
        filtered = filtered.filter(item => {
          return (item.item && item.item.toLowerCase().includes(searchTerm)) ||
                 (item.nota && item.nota.toLowerCase().includes(searchTerm)) ||
                 (item.ket && item.ket.toLowerCase().includes(searchTerm)) ||
                 (item.kategori && item.kategori.toLowerCase().includes(searchTerm));
        });
      }

      if (sortBy === 'date-desc') {
        filtered.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));
      } else if (sortBy === 'date-asc') {
        filtered.sort((a, b) => new Date(a.tanggal) - new Date(b.tanggal));
      } else if (sortBy === 'amount-desc') {
        filtered.sort((a, b) => (b.qty * b.harga) - (a.qty * a.harga));
      } else if (sortBy === 'amount-asc') {
        filtered.sort((a, b) => (a.qty * a.harga) - (b.qty * b.harga));
      }

      tbody.innerHTML = '';
      let sumFiltered = 0;

      if (filtered.length === 0) {
        if (uangKeluar.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="11" class="text-center" style="padding: 40px 20px; color: #64748b;">
                <div style="font-size: 32px; margin-bottom: 8px;">📋</div>
                <strong style="font-size: 15px; color: #1e293b; display: block; margin-bottom: 6px;">Daftar Pengeluaran Masih Kosong</strong>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 14px;">Semua data dummy pengeluaran telah dibersihkan. Anda dapat mulai mencatat setiap transaksi nyata.</p>
                <button class="btn btn-danger btn-sm" onclick="openModal('modalKeluar')">
                  ➕ Tambah Pengeluaran Baru
                </button>
              </td>
            </tr>
          `;
        } else {
          tbody.innerHTML = `<tr><td colspan="11" class="text-center" style="padding: 30px; color: #94a3b8;">Tidak ada data pengeluaran yang cocok dengan pencarian/filter.</td></tr>`;
        }
      } else {
        filtered.forEach((k, idx) => {
          const total = (Number(k.qty) || 1) * (Number(k.harga) || 0);
          sumFiltered += total;

          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td class="text-center">${idx + 1}</td>
            <td>${formatDate(k.tanggal)}</td>
            <td>${getCategoryBadge(k.kategori)}</td>
            <td>
              <strong>${k.item}</strong>
              ${k.ket ? `<div style="font-size: 11px; color: #64748b;">${k.ket}</div>` : ''}
            </td>
            <td class="text-center">${k.qty}</td>
            <td>${k.satuan || 'Unit'}</td>
            <td class="text-right">${formatIDR(k.harga)}</td>
            <td class="text-right" style="font-weight: 700; color: #b91c1c;">${formatIDR(total)}</td>
            <td>${k.metode || '-'}</td>
            <td><small style="color: #475569;">${k.nota || '-'}</small></td>
            <td class="text-center">
              <div class="action-btn-group">
                <button class="btn btn-light btn-sm" onclick="editKeluar('${k.id}')" title="Edit">✏️</button>
                <button class="btn btn-light btn-sm" onclick="deleteKeluar('${k.id}')" title="Hapus" style="color: #dc2626;">🗑️</button>
              </div>
            </td>
          `;
          tbody.appendChild(tr);
        });
      }

      tfoot.innerHTML = `
        <tr>
          <td colspan="7" class="text-right">TOTAL PENGELUARAN (${filtered.length} item):</td>
          <td class="text-right" style="color: #dc2626; font-size: 15px;">${formatIDR(sumFiltered)}</td>
          <td colspan="3"></td>
        </tr>
      `;
    }

    function renderMasukTable() {
      const tbody = document.getElementById('tbodyMasuk');
      const tfoot = document.getElementById('tfootMasuk');
      tbody.innerHTML = '';
      let sum = 0;

      if (uangMasuk.length === 0) {
        tbody.innerHTML = `<tr><td colspan="9" class="text-center" style="padding: 30px; color: #94a3b8;">Belum ada catatan uang masuk. Silakan tambahkan modal awal.</td></tr>`;
      } else {
        uangMasuk.forEach((m, idx) => {
          sum += Number(m.jumlah) || 0;
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td class="text-center">${idx + 1}</td>
            <td>${formatDate(m.tanggal)}</td>
            <td><strong>${m.sumber}</strong></td>
            <td><span class="badge badge-success">${m.kategori}</span></td>
            <td class="text-right" style="font-weight: 700; color: #047857;">${formatIDR(m.jumlah)}</td>
            <td>${m.metode || '-'}</td>
            <td><small style="color: #475569;">${m.ref || '-'}</small></td>
            <td>${m.ket || '-'}</td>
            <td class="text-center">
              <div class="action-btn-group">
                <button class="btn btn-light btn-sm" onclick="editMasuk('${m.id}')" title="Edit">✏️</button>
                <button class="btn btn-light btn-sm" onclick="deleteMasuk('${m.id}')" title="Hapus" style="color: #dc2626;">🗑️</button>
              </div>
            </td>
          `;
          tbody.appendChild(tr);
        });
      }

      tfoot.innerHTML = `
        <tr>
          <td colspan="4" class="text-right">TOTAL UANG MASUK (MODAL):</td>
          <td class="text-right" style="color: #047857; font-size: 15px;">${formatIDR(sum)}</td>
          <td colspan="4"></td>
        </tr>
      `;
    }

    function renderCharts() {
      const m = calculateMetrics();
      const chartContainer = document.getElementById('chartBudgetVsActual');
      const donutContainer = document.getElementById('chartDonutContainer');

      chartContainer.innerHTML = '';
      categories.forEach(c => {
        const keluar = m.catRealization[c.name] || 0;
        const pct = c.budget > 0 ? (keluar / c.budget * 100) : 0;
        const barColor = keluar > c.budget ? '#dc2626' : (pct >= 85 ? '#d97706' : '#2563eb');

        const row = document.createElement('div');
        row.innerHTML = `
          <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px;">
            <span style="font-weight: 600;">${c.name}</span>
            <span>
              <strong style="color: ${barColor}">${formatIDR(keluar)}</strong> /
              <span style="color: #64748b;">${formatIDR(c.budget)}</span> (${pct.toFixed(0)}%)
            </span>
          </div>
          <div style="background: #e2e8f0; height: 10px; border-radius: 99px; overflow: hidden;">
            <div style="width: ${Math.min(pct, 100)}%; height: 100%; background: ${barColor}; transition: width 0.3s;"></div>
          </div>
        `;
        chartContainer.appendChild(row);
      });

      donutContainer.innerHTML = '';
      if (m.totalKeluar === 0) {
        donutContainer.innerHTML = '<div style="color: #94a3b8; text-align: center; padding: 40px;">Belum ada pengeluaran untuk ditampilkan.</div>';
      } else {
        const colors = ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#64748b', '#f97316', '#14b8a6', '#6366f1'];
        categories.forEach((c, idx) => {
          const keluar = m.catRealization[c.name] || 0;
          if (keluar > 0) {
            const p = (keluar / m.totalKeluar * 100);
            const color = colors[idx % colors.length];

            const item = document.createElement('div');
            item.style.marginBottom = '10px';
            item.innerHTML = `
              <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 2px;">
                <span style="display: flex; align-items: center; gap: 6px;">
                  <span style="width: 10px; height: 10px; background: ${color}; border-radius: 50%; display: inline-block;"></span>
                  ${c.name}
                </span>
                <span style="font-weight: 600;">${p.toFixed(1)}% (${formatIDR(keluar)})</span>
              </div>
              <div style="background: #f1f5f9; height: 7px; border-radius: 99px; overflow: hidden;">
                <div style="width: ${p}%; height: 100%; background: ${color};"></div>
              </div>
            `;
            donutContainer.appendChild(item);
          }
        });
      }

      const tbodyTop = document.getElementById('tbodyTopExpenses');
      tbodyTop.innerHTML = '';

      const sortedExpenses = [...uangKeluar].map(item => ({
        ...item,
        total: (Number(item.qty) || 1) * (Number(item.harga) || 0)
      })).sort((a, b) => b.total - a.total).slice(0, 5);

      if (sortedExpenses.length === 0) {
        tbodyTop.innerHTML = `<tr><td colspan="5" class="text-center" style="padding: 20px; color: #94a3b8;">Belum ada data pengeluaran.</td></tr>`;
      } else {
        sortedExpenses.forEach((exp, idx) => {
          const pct = m.totalKeluar > 0 ? (exp.total / m.totalKeluar * 100) : 0;
          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td class="text-center"><strong>#${idx + 1}</strong></td>
            <td><strong>${exp.item}</strong></td>
            <td>${getCategoryBadge(exp.kategori)}</td>
            <td class="text-right" style="font-weight: 700; color: #b91c1c;">${formatIDR(exp.total)}</td>
            <td class="text-right">${pct.toFixed(1)}%</td>
          `;
          tbodyTop.appendChild(tr);
        });
      }
    }

    function updateCategoryDropdowns() {
      const filterSelect = document.getElementById('filterKategoriKeluar');
      const formSelect = document.getElementById('keluarKategori');
      const filterPelunasan = document.getElementById('filterKategoriPelunasan');
      const formPelunasan = document.getElementById('pelunasanKategori');

      const currentFilter = filterSelect ? filterSelect.value : '';
      const currentFormVal = formSelect ? formSelect.value : '';
      const curFilterP = filterPelunasan ? filterPelunasan.value : '';
      const curFormP = formPelunasan ? formPelunasan.value : '';

      if (filterSelect) filterSelect.innerHTML = '<option value="">Semua Kategori</option>';
      if (formSelect) formSelect.innerHTML = '';
      if (filterPelunasan) filterPelunasan.innerHTML = '<option value="">Semua Kategori</option>';
      if (formPelunasan) formPelunasan.innerHTML = '';

      categories.forEach(c => {
        if (filterSelect) {
          const opt = document.createElement('option');
          opt.value = c.name;
          opt.textContent = c.name;
          filterSelect.appendChild(opt);
        }
        if (formSelect) {
          const opt = document.createElement('option');
          opt.value = c.name;
          opt.textContent = `${c.name} (Budget: ${formatIDR(c.budget)})`;
          formSelect.appendChild(opt);
        }
        if (filterPelunasan) {
          const opt = document.createElement('option');
          opt.value = c.name;
          opt.textContent = c.name;
          filterPelunasan.appendChild(opt);
        }
        if (formPelunasan) {
          const opt = document.createElement('option');
          opt.value = c.name;
          opt.textContent = c.name;
          formPelunasan.appendChild(opt);
        }
      });

      if (filterSelect && currentFilter) filterSelect.value = currentFilter;
      if (formSelect && currentFormVal) formSelect.value = currentFormVal;
      if (filterPelunasan && curFilterP) filterPelunasan.value = curFilterP;
      if (formPelunasan && curFormP) formPelunasan.value = curFormP;
    }

    function renderAll() {
      renderKPIs();
      renderBudgetSummaryTable();
      renderManageCategoriesTable();
      renderKeluarTable();
      renderMasukTable();
      renderPelunasanTable();
      renderCharts();
    }

    // TAB NAVIGATION
    function switchTab(tabId, btn) {
      document.querySelectorAll('.tab-pane').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
      const targetPane = document.getElementById(tabId);
      if (targetPane) targetPane.classList.add('active');
      if (btn) btn.classList.add('active');

      if (tabId === 'tab-grafik') {
        renderCharts();
      }
    }

    function switchTabByName(tabId) {
      const tabBtns = document.querySelectorAll('.tab-btn');
      tabBtns.forEach(b => {
        const onclickAttr = b.getAttribute('onclick') || '';
        if (onclickAttr.includes(`'${tabId}'`)) {
          switchTab(tabId, b);
        }
      });
    }

    // MODAL HANDLERS
    function openModal(modalId) {
      const modalEl = document.getElementById(modalId);
      if (!modalEl) return;
      modalEl.classList.add('active');

      if (modalId === 'modalKeluar' && !document.getElementById('keluarId').value) {
        document.getElementById('keluarTanggal').value = new Date().toISOString().split('T')[0];
        document.getElementById('keluarQty').value = 1;
        document.getElementById('keluarHarga').value = '';
        document.getElementById('keluarTotal').value = '';
        document.getElementById('titleModalKeluar').textContent = 'Catat Pengeluaran Baru';
      } else if (modalId === 'modalMasuk' && !document.getElementById('masukId').value) {
        document.getElementById('masukTanggal').value = new Date().toISOString().split('T')[0];
        document.getElementById('masukJumlah').value = '';
        document.getElementById('titleModalMasuk').textContent = 'Catat Uang Masuk / Modal';
      }
    }

    function closeModal(modalId) {
      const modalEl = document.getElementById(modalId);
      if (modalEl) modalEl.classList.remove('active');

      if (modalId === 'modalKeluar') {
        document.getElementById('formKeluar').reset();
        document.getElementById('keluarId').value = '';
      } else if (modalId === 'modalMasuk') {
        document.getElementById('formMasuk').reset();
        document.getElementById('masukId').value = '';
      } else if (modalId === 'modalKategori') {
        document.getElementById('formKategori').reset();
        document.getElementById('kategoriId').value = '';
        document.getElementById('kategoriOldName').value = '';
        document.getElementById('previewKategoriBudgetTxt').textContent = 'Rp 0';
      } else if (modalId === 'modalPelunasan') {
        document.getElementById('formPelunasan').reset();
        document.getElementById('pelunasanId').value = '';
        document.getElementById('previewPelunasanTotalTxt').textContent = 'Rp 0';
        document.getElementById('previewPelunasanSudahBayarTxt').textContent = 'Rp 0';
        document.getElementById('previewPelunasanSisaTxt').textContent = 'Rp 0';
      } else if (modalId === 'modalBayarPelunasan') {
        document.getElementById('formBayarPelunasan').reset();
        document.getElementById('bayarTargetId').value = '';
        document.getElementById('previewBayarJumlahTxt').textContent = 'Rp 0';
      }
    }

    // AUTO CALCULATION IN FORM
    function calcKeluarTotal() {
      const qty = Number(document.getElementById('keluarQty').value) || 0;
      const harga = Number(document.getElementById('keluarHarga').value) || 0;
      const total = qty * harga;
      document.getElementById('keluarTotal').value = formatIDR(total);
    }

    function previewKategoriBudget() {
      const val = Number(document.getElementById('kategoriBudget').value) || 0;
      document.getElementById('previewKategoriBudgetTxt').textContent = formatIDR(val);
    }

    // --- FITUR KELOLA KATEGORI (TAMBAH, EDIT, HAPUS -> SQL) ---
    function openModalTambahKategori() {
      document.getElementById('formKategori').reset();
      document.getElementById('kategoriId').value = '';
      document.getElementById('kategoriOldName').value = '';
      document.getElementById('titleModalKategori').innerHTML = '<span>🏷️</span> Tambah Kategori Budget Baru';
      document.getElementById('btnSubmitKategori').textContent = 'Tambah Kategori';
      document.getElementById('previewKategoriBudgetTxt').textContent = 'Rp 0';
      openModal('modalKategori');
      setTimeout(() => document.getElementById('kategoriNama').focus(), 100);
    }

    function editKategori(id) {
      const c = categories.find(x => x.id === id);
      if (!c) return;

      document.getElementById('kategoriId').value = c.id;
      document.getElementById('kategoriOldName').value = c.name;
      document.getElementById('kategoriNama').value = c.name;
      document.getElementById('kategoriBudget').value = c.budget;
      document.getElementById('kategoriCatatan').value = c.desc || '';
      document.getElementById('previewKategoriBudgetTxt').textContent = formatIDR(c.budget);

      document.getElementById('titleModalKategori').innerHTML = '<span>✏️</span> Edit Kategori Budget';
      document.getElementById('btnSubmitKategori').textContent = 'Simpan Perubahan';
      openModal('modalKategori');
    }

    async function saveKategori(e) {
      e.preventDefault();
      const id = document.getElementById('kategoriId').value;
      const nama = document.getElementById('kategoriNama').value.trim();
      const budget = Number(document.getElementById('kategoriBudget').value) || 0;
      const desc = document.getElementById('kategoriCatatan').value.trim();

      if (!nama) {
        alert('Nama kategori tidak boleh kosong!');
        return;
      }

      try {
        if (id) {
          await apiRequest('PUT', '/api/categories/' + encodeURIComponent(id), { name: nama, budget, desc });
        } else {
          await apiRequest('POST', '/api/categories', { name: nama, budget, desc });
        }
        closeModal('modalKategori');
        showToast('Kategori Tersimpan!', `Kategori "${nama}" berhasil disimpan ke database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    async function hapusKategori(id) {
      const c = categories.find(x => x.id === id);
      if (!c) return;

      if (categories.length <= 1) {
        alert('Minimal harus ada 1 kategori di dalam sistem.');
        return;
      }

      const relatedExpenses = uangKeluar.filter(x => x.kategori === c.name);
      const count = relatedExpenses.length;
      const totalExpense = relatedExpenses.reduce((sum, item) => sum + ((Number(item.qty) || 1) * (Number(item.harga) || 0)), 0);

      if (count > 0) {
        const fallbackCat = categories.find(cat => cat.id !== id && (cat.name.includes('Cadangan') || cat.name.includes('Tak Terduga'))) || categories.find(cat => cat.id !== id);
        const confirmMsg = `PERINGATAN: Kategori "${c.name}" saat ini memiliki ${count} item pengeluaran (Total ${formatIDR(totalExpense)}).\n\nJika kategori ini dihapus, ${count} item pengeluaran tersebut akan otomatis dialihkan ke kategori "${fallbackCat.name}" agar catatan uang keluar Anda tetap aman.\n\nLanjutkan penghapusan kategori "${c.name}"?`;
        if (!confirm(confirmMsg)) return;
      } else {
        if (!confirm(`Yakin ingin menghapus kategori "${c.name}" (Plafon: ${formatIDR(c.budget)})?`)) return;
      }

      try {
        await apiRequest('DELETE', '/api/categories/' + encodeURIComponent(id));
        showToast('Kategori Dihapus!', `Kategori "${c.name}" berhasil dihapus dari database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    // SAVE PENGELUARAN (-> SQL)
    async function saveKeluar(e) {
      e.preventDefault();
      const id = document.getElementById('keluarId').value;
      const payload = {
        tanggal: document.getElementById('keluarTanggal').value,
        kategori: document.getElementById('keluarKategori').value,
        item: document.getElementById('keluarItem').value,
        qty: Number(document.getElementById('keluarQty').value) || 1,
        satuan: document.getElementById('keluarSatuan').value || 'Unit',
        harga: Number(document.getElementById('keluarHarga').value) || 0,
        metode: document.getElementById('keluarMetode').value,
        nota: document.getElementById('keluarNota').value,
        ket: document.getElementById('keluarKet').value
      };

      try {
        if (id) {
          await apiRequest('PUT', '/api/expenses/' + encodeURIComponent(id), payload);
        } else {
          await apiRequest('POST', '/api/expenses', payload);
        }
        closeModal('modalKeluar');
        showToast('Pengeluaran Tersimpan!', `Transaksi "${payload.item}" berhasil disimpan ke database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    function editKeluar(id) {
      const item = uangKeluar.find(x => x.id === id);
      if (!item) return;

      document.getElementById('keluarId').value = item.id;
      document.getElementById('keluarTanggal').value = item.tanggal;
      document.getElementById('keluarKategori').value = item.kategori;
      document.getElementById('keluarItem').value = item.item;
      document.getElementById('keluarQty').value = item.qty;
      document.getElementById('keluarSatuan').value = item.satuan;
      document.getElementById('keluarHarga').value = item.harga;
      document.getElementById('keluarMetode').value = item.metode;
      document.getElementById('keluarNota').value = item.nota || '';
      document.getElementById('keluarKet').value = item.ket || '';
      calcKeluarTotal();

      document.getElementById('titleModalKeluar').textContent = 'Edit Data Pengeluaran';
      openModal('modalKeluar');
    }

    async function deleteKeluar(id) {
      const item = uangKeluar.find(x => x.id === id);
      if (!item) return;
      if (!confirm(`Yakin ingin menghapus pengeluaran "${item.item}" (${formatIDR(item.qty * item.harga)})?`)) return;

      try {
        await apiRequest('DELETE', '/api/expenses/' + encodeURIComponent(id));
        showToast('Pengeluaran Dihapus!', `Data "${item.item}" berhasil dihapus dari database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    // SAVE UANG MASUK (-> SQL)
    async function saveMasuk(e) {
      e.preventDefault();
      const id = document.getElementById('masukId').value;
      const payload = {
        tanggal: document.getElementById('masukTanggal').value,
        kategori: document.getElementById('masukKategori').value,
        sumber: document.getElementById('masukSumber').value,
        jumlah: Number(document.getElementById('masukJumlah').value) || 0,
        metode: document.getElementById('masukMetode').value,
        ref: document.getElementById('masukRef').value,
        ket: document.getElementById('masukKet').value
      };

      try {
        if (id) {
          await apiRequest('PUT', '/api/incomes/' + encodeURIComponent(id), payload);
        } else {
          await apiRequest('POST', '/api/incomes', payload);
        }
        closeModal('modalMasuk');
        showToast('Uang Masuk Tersimpan!', `Setoran dari "${payload.sumber}" berhasil disimpan ke database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    function editMasuk(id) {
      const item = uangMasuk.find(x => x.id === id);
      if (!item) return;

      document.getElementById('masukId').value = item.id;
      document.getElementById('masukTanggal').value = item.tanggal;
      document.getElementById('masukKategori').value = item.kategori;
      document.getElementById('masukSumber').value = item.sumber;
      document.getElementById('masukJumlah').value = item.jumlah;
      document.getElementById('masukMetode').value = item.metode;
      document.getElementById('masukRef').value = item.ref || '';
      document.getElementById('masukKet').value = item.ket || '';

      document.getElementById('titleModalMasuk').textContent = 'Edit Data Uang Masuk';
      openModal('modalMasuk');
    }

    async function deleteMasuk(id) {
      const item = uangMasuk.find(x => x.id === id);
      if (!item) return;
      if (!confirm(`Yakin ingin menghapus uang masuk dari "${item.sumber}" (${formatIDR(item.jumlah)})?`)) return;

      try {
        await apiRequest('DELETE', '/api/incomes/' + encodeURIComponent(id));
        showToast('Uang Masuk Dihapus!', `Data setoran dari "${item.sumber}" berhasil dihapus dari database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    // --- FITUR RENCANA & SISA PELUNASAN VENDOR (-> SQL) ---
    function renderPelunasanTable() {
      const tbody = document.getElementById('tbodyPelunasan');
      const tfoot = document.getElementById('tfootPelunasan');
      if (!tbody) return;

      const searchTerm = (document.getElementById('searchPelunasan')?.value || '').toLowerCase();
      const statusFilter = document.getElementById('filterStatusPelunasan')?.value || '';
      const catFilter = document.getElementById('filterKategoriPelunasan')?.value || '';
      const sortBy = document.getElementById('sortPelunasan')?.value || 'tempo-asc';

      let filtered = [...rencanaPelunasan];

      if (catFilter) {
        filtered = filtered.filter(item => item.kategori === catFilter);
      }

      if (statusFilter) {
        if (statusFilter === 'Belum Lunas') {
          filtered = filtered.filter(item => (Number(item.total) - Number(item.sudahBayar)) > 0);
        } else if (statusFilter === 'Lunas') {
          filtered = filtered.filter(item => (Number(item.total) - Number(item.sudahBayar)) <= 0);
        } else if (statusFilter === 'Sebagian') {
          filtered = filtered.filter(item => Number(item.sudahBayar) > 0 && (Number(item.total) - Number(item.sudahBayar)) > 0);
        } else if (statusFilter === 'Belum Bayar') {
          filtered = filtered.filter(item => Number(item.sudahBayar) === 0);
        }
      }

      if (searchTerm) {
        filtered = filtered.filter(item => {
          return (item.vendor && item.vendor.toLowerCase().includes(searchTerm)) ||
                 (item.item && item.item.toLowerCase().includes(searchTerm)) ||
                 (item.syarat && item.syarat.toLowerCase().includes(searchTerm)) ||
                 (item.kategori && item.kategori.toLowerCase().includes(searchTerm));
        });
      }

      if (sortBy === 'tempo-asc') {
        filtered.sort((a, b) => {
          if (!a.jatuhTempo) return 1;
          if (!b.jatuhTempo) return -1;
          return new Date(a.jatuhTempo) - new Date(b.jatuhTempo);
        });
      } else if (sortBy === 'tempo-desc') {
        filtered.sort((a, b) => {
          if (!a.jatuhTempo) return 1;
          if (!b.jatuhTempo) return -1;
          return new Date(b.jatuhTempo) - new Date(a.jatuhTempo);
        });
      } else if (sortBy === 'sisa-desc') {
        filtered.sort((a, b) => ((Number(b.total) || 0) - (Number(b.sudahBayar) || 0)) - ((Number(a.total) || 0) - (Number(a.sudahBayar) || 0)));
      } else if (sortBy === 'total-desc') {
        filtered.sort((a, b) => (Number(b.total) || 0) - (Number(a.total) || 0));
      }

      tbody.innerHTML = '';
      let sumTotal = 0;
      let sumSudah = 0;
      let sumSisa = 0;

      if (filtered.length === 0) {
        if (rencanaPelunasan.length === 0) {
          tbody.innerHTML = `
            <tr>
              <td colspan="11" class="text-center" style="padding: 40px 20px; color: #64748b;">
                <div style="font-size: 32px; margin-bottom: 8px;">⏳</div>
                <strong style="font-size: 15px; color: #1e293b; display: block; margin-bottom: 6px;">Belum Ada Rencana / Sisa Pelunasan</strong>
                <p style="font-size: 13px; color: #64748b; margin-bottom: 14px;">Catat kontrak bertahap, uang muka (DP), dan sisa kewajiban pelunasan vendor di sini.</p>
                <button class="btn btn-primary btn-sm" onclick="openModalTambahPelunasan()">
                  ➕ Tambah Rencana / Tagihan Pelunasan
                </button>
              </td>
            </tr>
          `;
        } else {
          tbody.innerHTML = `<tr><td colspan="11" class="text-center" style="padding: 30px; color: #94a3b8;">Tidak ada data pelunasan yang cocok dengan filter pencarian.</td></tr>`;
        }
      } else {
        const today = new Date().toISOString().split('T')[0];

        filtered.forEach((p, idx) => {
          const total = Number(p.total) || 0;
          const sudah = Number(p.sudahBayar) || 0;
          const sisa = Math.max(0, total - sudah);

          sumTotal += total;
          sumSudah += sudah;
          sumSisa += sisa;

          let statusBadge = '';
          if (sisa <= 0) {
            statusBadge = '<span class="badge badge-success">LUNAS</span>';
          } else if (sudah > 0) {
            statusBadge = '<span class="badge badge-warning">SEBAGIAN (DP)</span>';
          } else {
            statusBadge = '<span class="badge badge-danger">BELUM BAYAR</span>';
          }

          let tempoHtml = formatDate(p.jatuhTempo);
          if (sisa > 0 && p.jatuhTempo) {
            if (p.jatuhTempo < today) {
              tempoHtml += `<div style="font-size: 10px; color: #dc2626; font-weight: 700;">⚠️ Lewat Tempo</div>`;
            } else if (p.jatuhTempo === today) {
              tempoHtml += `<div style="font-size: 10px; color: #d97706; font-weight: 700;">⚠️ Jatuh Tempo Hari Ini</div>`;
            }
          }

          const tr = document.createElement('tr');
          tr.innerHTML = `
            <td class="text-center">${idx + 1}</td>
            <td><strong>${p.vendor}</strong></td>
            <td>${p.item}</td>
            <td>${getCategoryBadge(p.kategori)}</td>
            <td class="text-right">${formatIDR(total)}</td>
            <td class="text-right" style="color: #059669; font-weight: 600;">${formatIDR(sudah)}</td>
            <td class="text-right" style="font-weight: 700; color: ${sisa > 0 ? '#dc2626' : '#059669'};">${formatIDR(sisa)}</td>
            <td>${tempoHtml}</td>
            <td class="text-center">${statusBadge}</td>
            <td><small style="color: #475569;">${p.syarat || '-'}</small></td>
            <td class="text-center">
              <div class="action-btn-group">
                ${sisa > 0 ? `<button class="btn btn-success btn-sm" onclick="openModalBayarPelunasan('${p.id}')" title="Catat Pembayaran / Pelunasan">💳 Bayar</button>` : ''}
                <button class="btn btn-light btn-sm" onclick="editPelunasan('${p.id}')" title="Edit">✏️</button>
                <button class="btn btn-light btn-sm" onclick="deletePelunasan('${p.id}')" title="Hapus" style="color: #dc2626;">🗑️</button>
              </div>
            </td>
          `;
          tbody.appendChild(tr);
        });
      }

      if (tfoot) {
        tfoot.innerHTML = `
          <tr>
            <td colspan="4" class="text-right">TOTAL RENCANA PELUNASAN (${filtered.length} Kontrak/Vendor):</td>
            <td class="text-right" style="font-size: 14px;">${formatIDR(sumTotal)}</td>
            <td class="text-right" style="color: #059669; font-size: 14px;">${formatIDR(sumSudah)}</td>
            <td class="text-right" style="color: #dc2626; font-size: 14px;">${formatIDR(sumSisa)}</td>
            <td colspan="4"></td>
          </tr>
        `;
      }
    }

    function openModalTambahPelunasan() {
      document.getElementById('formPelunasan').reset();
      document.getElementById('pelunasanId').value = '';
      document.getElementById('titleModalPelunasan').innerHTML = '<span>⏳</span> Tambah Rencana / Tagihan Pelunasan';
      document.getElementById('btnSubmitPelunasan').textContent = 'Simpan Rencana Pelunasan';
      document.getElementById('groupPelunasanCatatKeluar').style.display = 'flex';
      document.getElementById('pelunasanCatatKeluar').checked = true;
      calcPelunasanPreview();
      openModal('modalPelunasan');
      setTimeout(() => document.getElementById('pelunasanVendor').focus(), 100);
    }

    function editPelunasan(id) {
      const p = rencanaPelunasan.find(x => x.id === id);
      if (!p) return;

      document.getElementById('pelunasanId').value = p.id;
      document.getElementById('pelunasanVendor').value = p.vendor;
      document.getElementById('pelunasanItem').value = p.item;
      document.getElementById('pelunasanKategori').value = p.kategori;
      document.getElementById('pelunasanTotal').value = p.total;
      document.getElementById('pelunasanSudahBayar').value = p.sudahBayar || 0;
      document.getElementById('pelunasanJatuhTempo').value = p.jatuhTempo || '';
      document.getElementById('pelunasanSyarat').value = p.syarat || '';
      document.getElementById('groupPelunasanCatatKeluar').style.display = 'none';

      document.getElementById('titleModalPelunasan').innerHTML = '<span>✏️</span> Edit Rencana Pelunasan';
      document.getElementById('btnSubmitPelunasan').textContent = 'Simpan Perubahan';
      calcPelunasanPreview();
      openModal('modalPelunasan');
    }

    function calcPelunasanPreview() {
      const total = Number(document.getElementById('pelunasanTotal').value) || 0;
      const sudah = Number(document.getElementById('pelunasanSudahBayar').value) || 0;
      const sisa = Math.max(0, total - sudah);

      document.getElementById('previewPelunasanTotalTxt').textContent = formatIDR(total);
      document.getElementById('previewPelunasanSudahBayarTxt').textContent = formatIDR(sudah);
      document.getElementById('previewPelunasanSisaTxt').textContent = formatIDR(sisa);
    }

    async function savePelunasan(e) {
      e.preventDefault();
      const id = document.getElementById('pelunasanId').value;
      const vendor = document.getElementById('pelunasanVendor').value.trim();
      const payload = {
        vendor,
        item: document.getElementById('pelunasanItem').value.trim(),
        kategori: document.getElementById('pelunasanKategori').value,
        total: Number(document.getElementById('pelunasanTotal').value) || 0,
        sudahBayar: Number(document.getElementById('pelunasanSudahBayar').value) || 0,
        jatuhTempo: document.getElementById('pelunasanJatuhTempo').value || null,
        syarat: document.getElementById('pelunasanSyarat').value.trim(),
        catatKeluar: document.getElementById('pelunasanCatatKeluar').checked
      };

      try {
        if (id) {
          await apiRequest('PUT', '/api/payment-plans/' + encodeURIComponent(id), payload);
        } else {
          await apiRequest('POST', '/api/payment-plans', payload);
        }
        closeModal('modalPelunasan');
        showToast('Rencana Pelunasan Disimpan!', `Tagihan untuk ${vendor} berhasil dicatat di database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    async function deletePelunasan(id) {
      const p = rencanaPelunasan.find(x => x.id === id);
      if (!p) return;
      if (!confirm(`Yakin ingin menghapus rencana pelunasan untuk "${p.vendor}" (${p.item})?`)) return;

      try {
        await apiRequest('DELETE', '/api/payment-plans/' + encodeURIComponent(id));
        showToast('Rencana Dihapus!', `Rencana pelunasan "${p.vendor}" telah dihapus dari database SQL.`);
      } catch (err) {
        alert(err.message);
      }
    }

    function openModalBayarPelunasan(id) {
      const p = rencanaPelunasan.find(x => x.id === id);
      if (!p) return;

      const total = Number(p.total) || 0;
      const sudah = Number(p.sudahBayar) || 0;
      const sisa = Math.max(0, total - sudah);

      document.getElementById('formBayarPelunasan').reset();
      document.getElementById('bayarTargetId').value = p.id;
      document.getElementById('bayarInfoVendor').textContent = p.vendor;
      document.getElementById('bayarInfoItem').textContent = p.item;
      document.getElementById('bayarInfoTotal').textContent = formatIDR(total);
      document.getElementById('bayarInfoSudah').textContent = formatIDR(sudah);
      document.getElementById('bayarInfoSisa').textContent = formatIDR(sisa);

      document.getElementById('bayarTanggal').value = new Date().toISOString().split('T')[0];
      document.getElementById('bayarJumlah').value = sisa;
      previewBayarJumlah();

      openModal('modalBayarPelunasan');
    }

    function previewBayarJumlah() {
      const val = Number(document.getElementById('bayarJumlah').value) || 0;
      document.getElementById('previewBayarJumlahTxt').textContent = formatIDR(val);
    }

    function setBayarLunasFull() {
      const id = document.getElementById('bayarTargetId').value;
      const p = rencanaPelunasan.find(x => x.id === id);
      if (!p) return;
      const sisa = Math.max(0, (Number(p.total) || 0) - (Number(p.sudahBayar) || 0));
      document.getElementById('bayarJumlah').value = sisa;
      previewBayarJumlah();
    }

    async function saveBayarPelunasan(e) {
      e.preventDefault();
      const id = document.getElementById('bayarTargetId').value;
      const p = rencanaPelunasan.find(x => x.id === id);
      if (!p) return;

      const bayarJumlah = Number(document.getElementById('bayarJumlah').value) || 0;
      if (bayarJumlah <= 0) {
        alert('Nominal pembayaran harus lebih dari 0.');
        return;
      }

      const payload = {
        tanggal: document.getElementById('bayarTanggal').value,
        bayarJumlah,
        metode: document.getElementById('bayarMetode').value,
        nota: document.getElementById('bayarNota').value.trim(),
        catatan: document.getElementById('bayarCatatan').value.trim(),
        catatKeluar: document.getElementById('bayarCatatKeluar').checked
      };

      try {
        const res = await apiRequest('POST', '/api/payment-plans/' + encodeURIComponent(id) + '/pay', payload);
        closeModal('modalBayarPelunasan');

        const sisaBaru = Number(res.sisaBaru || 0);
        if (sisaBaru === 0) {
          showToast('Tagihan Lunas!', `Tagihan untuk ${p.vendor} sebesar ${formatIDR(bayarJumlah)} telah lunas sepenuhnya di database SQL.`);
        } else {
          showToast('Pembayaran Tercatat!', `Pembayaran ${formatIDR(bayarJumlah)} tersimpan di SQL. Sisa tagihan: ${formatIDR(sisaBaru)}.`);
        }
      } catch (err) {
        alert(err.message);
      }
    }

    // FITUR CETAK / EKSPOR PDF PER HALAMAN
    function getActiveTabId() {
      const activePane = document.querySelector('.tab-pane.active');
      return activePane ? activePane.id : 'tab-ringkasan';
    }

    function getActiveTabTitle() {
      const activePane = document.querySelector('.tab-pane.active');
      if (!activePane) return 'Laporan Keuangan Toko Tambun';
      const titleMain = activePane.querySelector('.title-main');
      return titleMain ? titleMain.textContent.trim() : 'Laporan Keuangan Toko Tambun';
    }

    function exportPagePDF(tabId, customTitle) {
      if (!tabId) tabId = getActiveTabId();

      switchTabByName(tabId);

      const pageNames = {
        'tab-ringkasan': 'Monitoring Alokasi & Sisa Budget Toko',
        'tab-keluar': 'Catatan Rincian Pengeluaran Buka Toko',
        'tab-masuk': 'Riwayat Modal & Catatan Uang Masuk',
        'tab-pelunasan': 'Rencana & Sisa Pelunasan Tagihan Vendor',
        'tab-grafik': 'Visualisasi Anggaran & Analisis Grafik',
        'tab-kategori': 'Manajemen Kategori & Plafon Budget'
      };

      const finalTitle = customTitle || pageNames[tabId] || 'Laporan Keuangan Toko Tambun';
      const cleanFileName = `Laporan_${(pageNames[tabId] || 'Toko_Tambun').replace(/[^a-zA-Z0-9]/g, '_')}_${new Date().toISOString().split('T')[0]}`;
      const origTitle = document.title;
      document.title = cleanFileName;

      const printHeader = document.getElementById('printPageHeaderInfo');
      if (printHeader) {
        const todayStr = new Date().toLocaleDateString('id-ID', {
          weekday: 'long',
          day: 'numeric',
          month: 'long',
          year: 'numeric'
        });
        const timeStr = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';

        printHeader.innerHTML = `
          <div style="border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
              <div style="font-size: 11px; font-weight: 800; color: #2563eb; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 2px;">SISTEM KEUANGAN & ANGGARAN BUKA TOKO TAMBUN</div>
              <h1 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">${finalTitle}</h1>
              <div style="font-size: 12px; color: #475569;">Lokasi Proyek: Tambun, Bekasi • Dokumen Laporan Resmi Operasional</div>
            </div>
            <div style="text-align: right; font-size: 11px; color: #64748b; line-height: 1.4;">
              <div><strong>Waktu Cetak:</strong> ${todayStr}, ${timeStr}</div>
              <div><strong>Format:</strong> Cetak / Ekspor PDF</div>
            </div>
          </div>
        `;
      }

      document.body.classList.add('print-single-page', 'print-' + tabId);
      showToast('Menyiapkan Ekspor PDF...', 'Pilih opsi "Save as PDF" / "Simpan sebagai PDF" pada jendela cetak.');

      setTimeout(() => {
        window.print();
        setTimeout(() => {
          document.body.classList.remove('print-single-page', 'print-' + tabId);
          document.title = origTitle;
        }, 1000);
      }, 300);
    }

    // EKSPOR KE CSV / EXCEL
    function exportToExcel() {
      let csv = 'SEP=,\r\n';
      csv += 'LAPORAN REKAPITULASI BIAYA BUKA TOKO TAMBUN\r\n\r\n';

      const m = calculateMetrics();
      csv += 'RINGKASAN EKSEKUTIF\r\n';
      csv += `Total Modal Masuk,"${m.totalMasuk}"\r\n`;
      csv += `Total Alokasi Budget,"${m.totalBudget}"\r\n`;
      csv += `Total Realisasi Pengeluaran,"${m.totalKeluar}"\r\n`;
      csv += `Sisa Budget Toko,"${m.sisaBudget}"\r\n`;
      csv += `Sisa Saldo Kas Riil,"${m.sisaKas}"\r\n`;
      csv += `Total Komitmen Tagihan Pelunasan,"${m.totalPelunasanTagihan}"\r\n`;
      csv += `Total Pelunasan Sudah Terbayar (DP),"${m.totalPelunasanSudahBayar}"\r\n`;
      csv += `Sisa Kewajiban Tagihan / Pelunasan,"${m.totalPelunasanSisa}"\r\n`;
      csv += `Kesiapan Kas Bersih,"${m.kesiapanKasBersih}"\r\n\r\n`;

      csv += 'MONITORING SISA BUDGET PER KATEGORI\r\n';
      csv += 'No,Kategori,Alokasi Budget (Rp),Realisasi (Rp),Sisa Budget (Rp),% Terpakai,Status\r\n';
      categories.forEach((c, idx) => {
        const keluar = m.catRealization[c.name] || 0;
        const sisa = c.budget - keluar;
        const pct = c.budget > 0 ? (keluar / c.budget * 100).toFixed(1) : 0;
        const status = keluar > c.budget ? 'OVER BUDGET' : (pct >= 85 ? 'HATI-HATI' : 'AMAN');
        csv += `${idx + 1},"${c.name}",${c.budget},${keluar},${sisa},${pct}%,${status}\r\n`;
      });
      csv += '\r\n';

      csv += 'RINCIAN DAFTAR UANG KELUAR\r\n';
      csv += 'No,Tanggal,Kategori,Item / Uraian,Qty,Satuan,Harga Satuan (Rp),Total Biaya (Rp),Metode Bayar,No Nota / Vendor,Keterangan\r\n';
      uangKeluar.forEach((k, idx) => {
        const total = (Number(k.qty) || 1) * (Number(k.harga) || 0);
        csv += `${idx + 1},"${k.tanggal}","${k.kategori}","${k.item}",${k.qty},"${k.satuan}",${k.harga},${total},"${k.metode}","${k.nota || ''}","${k.ket || ''}"\r\n`;
      });
      csv += '\r\n';

      csv += 'RINCIAN DAFTAR UANG MASUK (MODAL)\r\n';
      csv += 'No,Tanggal,Sumber Dana,Kategori,Jumlah (Rp),Metode Penerimaan,No Referensi,Keterangan\r\n';
      uangMasuk.forEach((inItem, idx) => {
        csv += `${idx + 1},"${inItem.tanggal}","${inItem.sumber}","${inItem.kategori}",${inItem.jumlah},"${inItem.metode}","${inItem.ref || ''}","${inItem.ket || ''}"\r\n`;
      });

      csv += '\r\nRENCANA & SISA PEMBAYARAN / PELUNASAN VENDOR\r\n';
      csv += 'No,Vendor / Rekanan,Item / Pekerjaan,Kategori,Total Tagihan (Rp),Sudah Dibayar (Rp),Sisa Pelunasan (Rp),Jatuh Tempo,Status,Catatan / Syarat Pelunasan\r\n';
      rencanaPelunasan.forEach((p, idx) => {
        const total = Number(p.total) || 0;
        const sudah = Number(p.sudahBayar) || 0;
        const sisa = Math.max(0, total - sudah);
        const status = sisa <= 0 ? 'LUNAS' : (sudah > 0 ? 'SEBAGIAN (DP)' : 'BELUM BAYAR');
        csv += `${idx + 1},"${p.vendor}","${p.item}","${p.kategori}",${total},${sudah},${sisa},"${p.jatuhTempo || ''}","${status}","${p.syarat || ''}"\r\n`;
      });

      const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.setAttribute('href', url);
      link.setAttribute('download', `Laporan_Keuangan_Toko_Tambun_${new Date().toISOString().split('T')[0]}.csv`);
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }

    // BACKUP & RESTORE JSON (-> SQL)
    function backupDataJSON() {
      const backupObj = {
        app: 'Sistem Kas & Budget Buka Toko Tambun',
        exportedAt: new Date().toISOString(),
        categories,
        uangMasuk,
        uangKeluar,
        rencanaPelunasan
      };
      const dataStr = 'data:text/json;charset=utf-8,' + encodeURIComponent(JSON.stringify(backupObj, null, 2));
      const downloadAnchor = document.createElement('a');
      downloadAnchor.setAttribute('href', dataStr);
      downloadAnchor.setAttribute('download', `Backup_Data_Toko_Tambun_${new Date().toISOString().split('T')[0]}.json`);
      document.body.appendChild(downloadAnchor);
      downloadAnchor.click();
      downloadAnchor.remove();
    }

    function restoreDataJSON(event) {
      const file = event.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = async function(e) {
        try {
          const json = JSON.parse(e.target.result);
          if (json.categories && json.uangMasuk && json.uangKeluar) {
            if (confirm('Pulihkan data dari file backup ini ke database SQL? Data saat ini akan ditimpa.')) {
              await apiRequest('POST', '/api/restore', {
                categories: json.categories,
                uangMasuk: json.uangMasuk,
                uangKeluar: json.uangKeluar,
                rencanaPelunasan: json.rencanaPelunasan || []
              });
              alert('Data berhasil dipulihkan ke database SQL!');
            }
          } else {
            alert('Format file JSON tidak sesuai struktur aplikasi Toko Tambun.');
          }
        } catch (err) {
          alert('Gagal memulihkan file: ' + err.message);
        } finally {
          event.target.value = '';
        }
      };
      reader.readAsText(file);
    }

    async function resetToDefaultData() {
      if (!confirm('Kembalikan seluruh data di database SQL ke contoh standar pembukaan Toko Tambun? Data modifikasi Anda saat ini akan direset.')) return;
      try {
        await apiRequest('POST', '/api/reset', {});
        alert('Data berhasil dikembalikan ke standar awal di database SQL.');
      } catch (err) {
        alert(err.message);
      }
    }

    async function clearPemakaianDana() {
      if (uangKeluar.length === 0) {
        showToast('Sudah Kosong', 'Data pemakaian dana (uang keluar) seluruh kategori saat ini sudah kosong (Rp 0).');
        return;
      }
      if (!confirm(`PERINGATAN: Hapus seluruh data pemakaian dana (${uangKeluar.length} item uang keluar) di semua kategori dari database SQL?\n\nCatatan: Kategori budget, Uang Masuk (Modal), dan Rencana Pelunasan TIDAK akan terhapus.`)) return;
      try {
        await apiRequest('DELETE', '/api/expenses');
        showToast('Pemakaian Dana Dihapus!', 'Seluruh data pengeluaran di semua kategori telah dikosongkan dari database SQL. Kategori & Uang Masuk tetap aman.');
      } catch (err) {
        alert(err.message);
      }
    }

    async function clearAllData() {
      if (!confirm('PERINGATAN: Anda akan menghapus seluruh data uang masuk, keluar, dan rencana pelunasan di database SQL! Kosongkan semua data untuk mulai dari nol?')) return;
      try {
        await apiRequest('POST', '/api/clear-all', {});
        alert('Semua data transaksi dan rencana pelunasan telah dikosongkan di database SQL. Anda dapat mulai mencatat dari awal.');
      } catch (err) {
        alert(err.message);
      }
    }

    // INITIALIZATION
    window.addEventListener('DOMContentLoaded', () => {
      renderAll();
      updateSavedTimestamp(INITIAL_STATE.savedAt);
    });
  </script>
</body>
</html>
