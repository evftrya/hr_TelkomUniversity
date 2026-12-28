<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Merger PDF - Gabungkan PDF, Word, & Gambar Online Gratis</title>
    <meta name="description" content="Aplikasi web gratis untuk menggabungkan file PDF, Word (DOCX), dan Gambar (JPG/PNG) secara instan langsung di browser Anda dengan fitur kustomisasi halaman dan grup.">
    <meta name="keywords" content="gabungkan pdf online, merge pdf, gabung word ke pdf, gabung gambar ke pdf, super merger pdf">
    <meta name="author" content="Nama Anda / Website Anda">

    <!-- Open Graph / Media Sosial -->
    <meta property="og:title" content="Super Merger PDF - Gabungkan PDF, Word, & Gambar Online">
    <meta property="og:description" content="Gabungkan berbagai format dokumen (PDF, DOCX, JPG, PNG) menjadi satu file PDF dengan mudah dan aman secara online.">
    <meta property="og:type" content="website">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>

    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --primary-light: #eff6ff;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --text: #1e293b;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --border: #e2e8f0;
            --bg: #f1f5f9;
            --card: #ffffff;
            --radius: 14px;
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(180deg, #eef2ff 0%, #f1f5f9 40%, #f8fafc 100%);
            background-attachment: fixed;
            color: var(--text);
            margin: 0;
            padding: 40px 20px 20px;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* ============ CARD / CONTAINER ============ */
        .container {
            background: var(--card);
            padding: 35px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            max-width: 780px;
            width: 100%;
            z-index: 1;
        }

        /* ============ HEADER ============ */
        .app-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .app-logo {
            width: 56px;
            height: 56px;
            margin: 0 auto 12px;
            border-radius: 16px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.35);
        }
        .app-header h1 {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .app-header p {
            margin: 0;
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
            max-width: 560px;
            margin-inline: auto;
        }

        /* ============ DROP ZONE ============ */
        .drop-zone {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.2s ease;
            margin-bottom: 22px;
            cursor: pointer;
        }
        .drop-zone:hover,
        .drop-zone.dragover {
            border-color: var(--primary);
            background: var(--primary-light);
        }
        .drop-zone.dragover {
            transform: scale(1.01);
        }
        .drop-zone input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }
        .drop-zone-content {
            pointer-events: none;
            position: relative;
            z-index: 1;
        }
        .drop-icon {
            font-size: 34px;
            margin-bottom: 10px;
        }
        .drop-title {
            font-weight: 700;
            color: #334155;
            margin: 0 0 4px;
            font-size: 15px;
        }
        .drop-sub {
            font-size: 12.5px;
            color: var(--text-light);
            margin: 0;
        }

        /* ============ LOCK WARNING ============ */
        .lock-warning {
            display: none;
            background: #fffbeb;
            color: #b45309;
            padding: 14px 16px;
            border-left: 4px solid var(--warning);
            font-size: 13px;
            margin-bottom: 16px;
            border-radius: 0 8px 8px 0;
            line-height: 1.55;
        }

        /* ============ FILE LIST ============ */
        .file-list {
            margin-bottom: 24px;
            max-height: 460px;
            overflow-y: auto;
            padding-right: 5px;
        }
        .file-list::-webkit-scrollbar { width: 8px; }
        .file-list::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
        .file-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
        .file-list::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .empty-state {
            text-align: center;
            color: var(--text-light);
            padding: 28px 10px;
            font-style: italic;
            font-size: 14px;
        }

        .file-item {
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 12px;
            font-size: 14px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(15, 23, 42, 0.02);
        }
        .file-item:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }
        .file-item-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
            gap: 10px;
        }
        .file-name {
            flex-grow: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 14px;
        }
        .page-badge {
            display: inline-block;
            background: #e0e7ff;
            color: #4338ca;
            padding: 2px 9px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
            vertical-align: middle;
        }

        .file-actions {
            display: flex;
            gap: 6px;
            flex-shrink: 0;
        }
        .file-actions button {
            width: 32px;
            height: 32px;
            padding: 0;
            font-size: 13px;
            background-color: #e2e8f0;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .file-actions button:hover:not(:disabled) {
            background-color: #cbd5e1;
            transform: translateY(-1px);
        }
        .file-actions button:disabled {
            opacity: 0.35;
            cursor: not-allowed;
            background-color: #f1f5f9;
            transform: none;
        }
        .file-actions .btn-remove {
            background-color: #fee2e2;
            color: #dc2626;
            border-color: #fecaca;
        }
        .file-actions .btn-remove:hover:not(:disabled) {
            background-color: #fecaca;
        }

        .file-config {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .config-row {
            display: flex;
            align-items: center;
            font-size: 13px;
            gap: 10px;
        }
        .config-row label {
            width: 120px;
            margin: 0;
            font-weight: 600;
            color: #475569;
            flex-shrink: 0;
            font-size: 12.5px;
        }
        .config-input {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            flex-grow: 1;
            font-size: 13px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            background: #fff;
            color: var(--text);
            min-width: 0;
        }
        .config-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .config-input:disabled {
            background-color: #f1f5f9;
            color: var(--text-light);
            cursor: not-allowed;
        }

        /* ============ GROUP LIST ============ */
        .group-list-container {
            margin-top: 10px;
            margin-bottom: 24px;
            background: #eff6ff;
            border: 2px dashed #93c5fd;
            border-radius: 12px;
            padding: 18px;
            display: none;
        }
        .group-list-container h3 {
            margin: 0 0 4px;
            font-size: 15px;
            color: #1e40af;
            font-weight: 700;
        }
        .group-list-container > p {
            font-size: 12.5px;
            color: #475569;
            margin: 0 0 12px;
            line-height: 1.5;
        }
        .group-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 10px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            gap: 10px;
        }
        .group-item:last-child { margin-bottom: 0; }
        .group-name-label {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 14px;
        }
        .group-type-label {
            font-size: 11px;
            color: var(--text-light);
            margin-right: 4px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-weight: 600;
        }
        .group-count {
            font-size: 11px;
            color: #475569;
            background: #e2e8f0;
            padding: 3px 9px;
            border-radius: 12px;
            margin-left: 8px;
            font-weight: 600;
        }

        /* ============ OUTPUT NAME ============ */
        .output-name-group {
            background: #f8fafc;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            border: 1px solid var(--border);
        }
        .output-name-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
            font-size: 13.5px;
        }
        .output-name-group input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .output-name-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        /* ============ PROCESS BUTTON ============ */
        .btn-process {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            padding: 15px 20px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            transition: all 0.2s ease;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            letter-spacing: 0.2px;
        }
        .btn-process:hover:not(:disabled) {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.45);
        }
        .btn-process:active:not(:disabled) {
            transform: translateY(0);
        }
        .btn-process:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        /* ============ STATUS ============ */
        #status {
            margin-top: 18px;
            font-weight: 600;
            text-align: center;
            font-size: 14px;
            min-height: 20px;
        }
        .success { color: var(--success); }
        .error { color: var(--danger); }
        .info { color: var(--warning); }

        /* ============ TUTORIAL CARD ============ */
        .tutorial-card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            max-width: 780px;
            width: 100%;
            margin: 28px auto 0;
            padding: 32px 35px;
            z-index: 1;
        }
        .tutorial-card h2 {
            margin: 0 0 6px;
            font-size: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .tutorial-card > p.intro {
            margin: 0 0 22px;
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.6;
        }
        .steps {
            list-style: none;
            counter-reset: step;
            padding: 0;
            margin: 0 0 28px;
        }
        .steps li {
            position: relative;
            padding-left: 52px;
            margin-bottom: 20px;
            counter-increment: step;
        }
        .steps li:last-child { margin-bottom: 0; }
        .steps li::before {
            content: counter(step);
            position: absolute;
            left: 0;
            top: -2px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
        }
        .steps li strong {
            display: block;
            color: var(--text);
            font-size: 14.5px;
            margin-bottom: 4px;
        }
        .steps li p {
            margin: 0;
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.65;
        }
        .steps li code {
            background: #eef2ff;
            color: #4338ca;
            padding: 1px 6px;
            border-radius: 5px;
            font-size: 12.5px;
            font-family: 'SF Mono', Consolas, Monaco, monospace;
        }

        .tutorial-subtitle {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            margin: 0 0 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 6px;
            border-top: 1px solid var(--border);
            padding-top: 24px;
        }

        .faq details {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 16px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
        }
        .faq details[open] {
            background: #eff6ff;
            border-color: #bfdbfe;
        }
        .faq details:last-child { margin-bottom: 0; }
        .faq summary {
            cursor: pointer;
            font-weight: 600;
            color: #334155;
            font-size: 13.5px;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary::after {
            content: '+';
            font-size: 20px;
            color: var(--primary);
            font-weight: 400;
            line-height: 1;
            flex-shrink: 0;
        }
        .faq details[open] summary::after { content: '−'; }
        .faq details p {
            margin: 12px 0 0;
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.65;
        }

        /* ============ FOOTER ============ */
        .site-footer {
            width: 100%;
            max-width: 780px;
            margin: 26px auto 0;
            padding: 18px 20px 10px;
            text-align: center;
            color: var(--text-light);
            font-size: 13px;
            z-index: 1;
            border-top: 1px solid var(--border);
            padding-top: 24px;
        }
        .site-footer p {
            margin: 0;
        }
        .site-footer strong {
            color: var(--primary);
            font-weight: 700;
        }

        /* ============ ADSENSE RESPONSIF ============ */
        .ad-sidebar {
            display: none;
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            width: 160px;
            height: 600px;
            z-index: 10;
        }
        .ad-sidebar.left { left: 20px; }
        .ad-sidebar.right { right: 20px; }

        @media (min-width: 1150px) {
            .ad-sidebar { display: block; }
        }

        .ad-responsive {
            width: 100%;
            overflow: hidden;
            text-align: center;
            margin: 20px 0;
            min-height: 90px;
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
        }

        .ad-footer {
            width: 100%;
            max-width: 780px;
            margin: 24px auto 0;
            overflow: hidden;
            text-align: center;
            min-height: 90px;
            z-index: 1;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 600px) {
            body { padding: 20px 12px; }
            .container,
            .tutorial-card { padding: 22px 18px; }
            .app-header h1 { font-size: 21px; }
            .app-header p { font-size: 13px; }
            .config-row { flex-direction: column; align-items: stretch; gap: 6px; }
            .config-row label { width: auto; }
            .file-item-top { flex-wrap: wrap; }
            .tutorial-card h2 { font-size: 18px; }
            .steps li { padding-left: 46px; }
            .steps li::before { width: 30px; height: 30px; font-size: 13px; }
        }
    </style>
</head>
<body>

<!-- Iklan Kiri (Fixed) -->
<div class="ad-sidebar left">
    <!-- Paste Script Unit Iklan Vertikal (Skyscraper) di sini -->
</div>

<!-- Iklan Kanan (Fixed) -->
<div class="ad-sidebar right">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3405445364246983"
     crossorigin="anonymous"></script>
    <!-- Paste Script Unit Iklan Vertikal (Skyscraper) di sini -->
</div>

<!-- ================= KONTEN UTAMA ================= -->
<main class="container">
    <header class="app-header">
        <div class="app-logo">📄</div>
        <h1>Super Merger PDF</h1>
        <p>Gabungkan PDF, Word (DOCX), dan Gambar (JPG/PNG) menjadi satu file PDF — langsung di browser, tanpa upload ke server.</p>
    </header>

    <!-- Iklan Dalam 1 -->
    <div class="ad-responsive">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3405445364246983"
         crossorigin="anonymous"></script>
        <!-- Paste Script Unit Iklan Horizontal/Responsif di sini -->
    </div>

    <!-- Drop Zone -->
    <div class="drop-zone" id="drop-zone">
        <input type="file" id="multiformat-files"
               accept="application/pdf, application/vnd.openxmlformats-officedocument.wordprocessingml.document, image/jpeg, image/png"
               multiple>
        <div class="drop-zone-content">
            <div class="drop-icon">📁</div>
            <p class="drop-title">Klik atau seret file ke sini</p>
            <p class="drop-sub">PDF, DOCX, JPG, PNG — bisa banyak file sekaligus</p>
        </div>
    </div>

    <div id="lock-warning" class="lock-warning">
        ℹ️ <strong>Mode Grup Aktif:</strong> Urutan antar-grup diatur di <strong>Kotak Biru (Bawah)</strong>. Tombol panah di daftar atas sekarang berfungsi untuk mengatur <strong>urutan file di dalam grupnya masing-masing</strong>.
    </div>

    <div id="file-list" class="file-list"></div>

    <div id="group-list-container" class="group-list-container">
        <h3>Pengaturan Urutan Grup (Final)</h3>
        <p>Geser urutan di bawah ini untuk menentukan grup/dokumen mana yang diproses lebih dulu ke dalam PDF.</p>
        <div id="group-list"></div>
    </div>

    <!-- Iklan Dalam 2 -->
    <div class="ad-responsive">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3405445364246983"
         crossorigin="anonymous"></script>
        <!-- Paste Script Unit Iklan In-Feed/Responsif di sini -->
    </div>

    <div class="output-name-group">
        <label for="output-filename">Nama File Hasil (Opsional):</label>
        <input type="text" id="output-filename" placeholder="Contoh: Laporan_Akhir (Kosong = Default)">
    </div>

    <button id="process-btn" class="btn-process" onclick="processAndMerge()">🚀 Proses &amp; Download PDF</button>

    <div id="status"></div>
</main>

<!-- Iklan Footer -->
<div class="ad-footer">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3405445364246983"
     crossorigin="anonymous"></script>
    <!-- Paste Script Unit Iklan Horizontal/Responsif di sini -->
</div>

<!-- ================= TUTORIAL ================= -->
<section class="tutorial-card">
    <h2>📖 Cara Menggunakan</h2>
    <p class="intro">Ikuti langkah-langkah di bawah ini. Semua proses berjalan di browser Anda — file tidak pernah diunggah ke server.</p>

    <ol class="steps">
        <li>
            <strong>Tambahkan File</strong>
            <p>Klik area <em>"Klik atau seret file ke sini"</em>, lalu pilih file PDF, DOCX, JPG, atau PNG. Anda juga bisa <strong>menyeret file langsung</strong> ke area tersebut. Bisa pilih banyak file sekaligus.</p>
        </li>
        <li>
            <strong>Atur Urutan Halaman (Khusus PDF)</strong>
            <p>Pada file PDF, isi kolom <em>"Urutan Halaman"</em> jika hanya ingin mengambil halaman tertentu. Contoh: <code>1-3, 5</code> artinya halaman 1 sampai 3 dan halaman 5. Kosongkan untuk mengambil <strong>semua halaman</strong>.</p>
        </li>
        <li>
            <strong>Beri Label Group (Opsional)</strong>
            <p>Beri <strong>nama group yang sama</strong> pada beberapa file jika ingin file-file itu digabung dalam satu kelompok dengan halaman judul (separator) sendiri. File tanpa label group akan dianggap dokumen tunggal.</p>
        </li>
        <li>
            <strong>Atur Urutan File &amp; Grup</strong>
            <p>Gunakan tombol panah <strong>▲ ▼</strong> untuk mengatur urutan. Jika mode grup aktif, atur urutan grup di <strong>Kotak Biru</strong> yang muncul di bawah daftar file.</p>
        </li>
        <li>
            <strong>Beri Nama File Hasil</strong>
            <p>Isi kolom <em>"Nama File Hasil"</em> (opsional). Jika dikosongkan, file akan diberi nama default <code>Hasil_Gabungan_Super_Final.pdf</code>.</p>
        </li>
        <li>
            <strong>Proses &amp; Download</strong>
            <p>Klik tombol <strong>"🚀 Proses &amp; Download PDF"</strong>. Tunggu hingga proses selesai — file PDF akan otomatis terunduh ke perangkat Anda.</p>
        </li>
    </ol>

    <h3 class="tutorial-subtitle">❓ Pertanyaan Umum (FAQ)</h3>
    <div class="faq">
        <details>
            <summary>Apakah file saya aman?</summary>
            <p>Ya, 100% aman. Semua proses penggabungan dilakukan <strong>langsung di browser Anda</strong> (client-side). Tidak ada file yang diunggah atau disimpan ke server mana pun.</p>
        </details>
        <details>
            <summary>Format apa saja yang didukung?</summary>
            <p>PDF, Word (DOCX), JPG/JPEG, dan PNG. Untuk DOCX, teks akan diekstrak lalu ditata otomatis ke halaman PDF.</p>
        </details>
        <details>
            <summary>Kenapa DOCX tidak ada opsi urutan halaman?</summary>
            <p>Karena DOCX dikonversi menjadi teks lalu ditata ulang ke halaman PDF secara otomatis, sehingga nomor halamannya mengikuti hasil konversi.</p>
        </details>
        <details>
            <summary>Kenapa ada halaman judul di hasil PDF?</summary>
            <p>Setiap dokumen/grup diberi halaman pemisah (separator) agar hasil PDF lebih rapi dan mudah dibaca. Judul bisa diubah lewat kolom <em>"Judul Pemisah"</em>.</p>
        </details>
        <details>
            <summary>Berapa ukuran file maksimal?</summary>
            <p>Tergantung RAM perangkat Anda. Disarankan total ukuran file di bawah 50 MB agar proses tetap lancar. Semakin besar file, semakin lama prosesnya.</p>
        </details>
        <details>
            <summary>Kenapa PDF gagal diproses?</summary>
            <p>Kemungkinan PDF <strong>terkunci password</strong> atau rusak. Pastikan PDF tidak terproteksi dan bisa dibuka normal sebelum digabungkan.</p>
        </details>
    </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
    <p>made by <strong>Ex Student Staff SDM 2026</strong></p>
</footer>

<script>
    let selectedFiles = [];
    let groupOrder = [];

    let activeInputId = null;
    let activeCursorPos = null;

    /* ============ HANDLE FILES (dipakai untuk change & drop) ============ */
    function handleFiles(fileList) {
        if (!fileList || fileList.length === 0) return;

        const newFiles = Array.from(fileList).map(file => {
            const uniqueId = Math.random().toString(36).substr(2, 9);
            const fileObj = {
                id: uniqueId,
                file: file,
                pageOrder: '',
                customTitle: '',
                groupName: '',
                totalPages: 'Menghitung...'
            };
            fetchPageCount(fileObj);
            return fileObj;
        });

        selectedFiles = selectedFiles.concat(newFiles);
        updateGroupLogic();
        renderFileList();
    }

    /* ============ INPUT CHANGE ============ */
    document.getElementById('multiformat-files').addEventListener('change', function(event) {
        handleFiles(event.target.files);
        event.target.value = '';
    });

    /* ============ DRAG & DROP ============ */
    (function initDropZone() {
        const dropZone = document.getElementById('drop-zone');
        if (!dropZone) return;

        ['dragenter', 'dragover'].forEach(ev => {
            dropZone.addEventListener(ev, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(ev => {
            dropZone.addEventListener(ev, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('dragover');
            });
        });

        dropZone.addEventListener('drop', function(e) {
            const files = e.dataTransfer && e.dataTransfer.files;
            handleFiles(files);
        });
    })();

    /* ============ FETCH PAGE COUNT ============ */
    async function fetchPageCount(fileObj) {
        try {
            const fileNameLower = fileObj.file.name.toLowerCase();
            if (fileNameLower.endsWith('.pdf')) {
                const arrayBuffer = await fileObj.file.arrayBuffer();
                const pdfDoc = await PDFLib.PDFDocument.load(arrayBuffer, { ignoreEncryption: true });
                fileObj.totalPages = `${pdfDoc.getPageCount()} Halaman`;
            } else if (fileNameLower.endsWith('.jpg') || fileNameLower.endsWith('.jpeg') || fileNameLower.endsWith('.png')) {
                fileObj.totalPages = `1 Gambar`;
            } else {
                fileObj.totalPages = `Docx`;
            }
            const badge = document.getElementById(`badge-${fileObj.id}`);
            if (badge) badge.textContent = fileObj.totalPages;
        } catch (error) {
            fileObj.totalPages = `Error/Terkunci`;
            const badge = document.getElementById(`badge-${fileObj.id}`);
            if (badge) badge.textContent = fileObj.totalPages;
        }
    }

    /* ============ GROUP LOGIC ============ */
    function updateGroupLogic() {
        const isAnyGroupActive = selectedFiles.some(f => f.groupName.trim() !== '');

        if (!isAnyGroupActive) {
            groupOrder = [];
            renderGroupList();
            return;
        }

        let requiredIds = [];

        selectedFiles.forEach(f => {
            const gName = f.groupName.trim();
            if (gName !== '') {
                const id = 'GROUP|||' + gName;
                if (!requiredIds.includes(id)) {
                    requiredIds.push(id);
                }
            } else {
                const id = 'FILE|||' + f.id;
                requiredIds.push(id);
            }
        });

        groupOrder = groupOrder.filter(id => requiredIds.includes(id));

        requiredIds.forEach(id => {
            if (!groupOrder.includes(id)) {
                groupOrder.push(id);
            }
        });

        renderGroupList();
    }

    function renderGroupList() {
        const container = document.getElementById('group-list-container');
        const lockWarning = document.getElementById('lock-warning');
        const listDiv = document.getElementById('group-list');
        listDiv.innerHTML = '';

        const isAnyGroupActive = selectedFiles.some(f => f.groupName.trim() !== '');

        if (!isAnyGroupActive || groupOrder.length === 0) {
            container.style.display = 'none';
            lockWarning.style.display = 'none';
            return;
        }

        container.style.display = 'block';
        lockWarning.style.display = 'block';

        groupOrder.forEach((orderId, index) => {
            let displayName = '';
            let displayCount = '';
            let labelType = '';

            if (orderId.startsWith('GROUP|||')) {
                const gName = orderId.split('|||')[1];
                displayName = gName;
                const count = selectedFiles.filter(f => f.groupName.trim() === gName).length;
                displayCount = `${count} file`;
                labelType = 'Kelompok:';
            } else if (orderId.startsWith('FILE|||')) {
                const fId = orderId.split('|||')[1];
                const fileObj = selectedFiles.find(f => f.id === fId);
                if (!fileObj) return;

                displayName = fileObj.customTitle.trim() !== '' ? fileObj.customTitle : fileObj.file.name;
                displayCount = '1 file (Dokumen Tunggal)';
                labelType = 'Dokumen:';
            }

            const div = document.createElement('div');
            div.className = 'group-item';

            const nameDiv = document.createElement('div');
            nameDiv.innerHTML = `<span class="group-type-label">${labelType}</span> <span class="group-name-label">${displayName}</span> <span class="group-count">${displayCount}</span>`;

            const actionsDiv = document.createElement('div');
            actionsDiv.className = 'file-actions';

            const btnUp = document.createElement('button');
            btnUp.innerHTML = '&#9650;';
            btnUp.title = 'Naikkan Urutan Grup';
            btnUp.disabled = index === 0;
            btnUp.onclick = () => moveGroup(index, -1);

            const btnDown = document.createElement('button');
            btnDown.innerHTML = '&#9660;';
            btnDown.title = 'Turunkan Urutan Grup';
            btnDown.disabled = index === groupOrder.length - 1;
            btnDown.onclick = () => moveGroup(index, 1);

            actionsDiv.appendChild(btnUp);
            actionsDiv.appendChild(btnDown);

            div.appendChild(nameDiv);
            div.appendChild(actionsDiv);
            listDiv.appendChild(div);
        });
    }

    function moveGroup(index, direction) {
        const newIndex = index + direction;
        if (newIndex >= 0 && newIndex < groupOrder.length) {
            const temp = groupOrder[index];
            groupOrder[index] = groupOrder[newIndex];
            groupOrder[newIndex] = temp;
            renderGroupList();
        }
    }

    /* ============ RENDER FILE LIST ============ */
    function renderFileList() {
        const activeElement = document.activeElement;
        if (activeElement && activeElement.tagName === 'INPUT' && activeElement.type === 'text') {
            activeInputId = activeElement.id;
            activeCursorPos = activeElement.selectionStart;
        } else {
            activeInputId = null;
        }

        const listContainer = document.getElementById('file-list');
        listContainer.innerHTML = '';

        if (selectedFiles.length === 0) {
            listContainer.innerHTML = '<div class="empty-state">Belum ada file yang ditambahkan.<br>Tambahkan file di atas untuk memulai.</div>';
            return;
        }

        selectedFiles.forEach((fileObj, index) => {
            const file = fileObj.file;
            const isGrouped = fileObj.groupName.trim() !== '';

            const itemDiv = document.createElement('div');
            itemDiv.className = 'file-item';

            const topDiv = document.createElement('div');
            topDiv.className = 'file-item-top';

            const nameSpan = document.createElement('span');
            nameSpan.className = 'file-name';
            nameSpan.innerHTML = `${index + 1}. ${file.name} <span class="page-badge" id="badge-${fileObj.id}">${fileObj.totalPages}</span>`;

            const actionsDiv = document.createElement('div');
            actionsDiv.className = 'file-actions';

            const btnUp = document.createElement('button');
            btnUp.innerHTML = '&#9650;';
            btnUp.title = 'Geser Atas (Ubah urutan internal)';
            btnUp.disabled = index === 0;
            btnUp.onclick = () => moveFile(index, -1);

            const btnDown = document.createElement('button');
            btnDown.innerHTML = '&#9660;';
            btnDown.title = 'Geser Bawah (Ubah urutan internal)';
            btnDown.disabled = index === selectedFiles.length - 1;
            btnDown.onclick = () => moveFile(index, 1);

            const btnRemove = document.createElement('button');
            btnRemove.innerHTML = '&#10005;';
            btnRemove.title = 'Hapus';
            btnRemove.className = 'btn-remove';
            btnRemove.onclick = () => removeFile(index);

            actionsDiv.appendChild(btnUp);
            actionsDiv.appendChild(btnDown);
            actionsDiv.appendChild(btnRemove);

            topDiv.appendChild(nameSpan);
            topDiv.appendChild(actionsDiv);
            itemDiv.appendChild(topDiv);

            const configDiv = document.createElement('div');
            configDiv.className = 'file-config';

            if (file.name.toLowerCase().endsWith('.pdf')) {
                const rowPages = document.createElement('div');
                rowPages.className = 'config-row';
                rowPages.innerHTML = `<label>Urutan Halaman:</label>`;

                const inputPages = document.createElement('input');
                inputPages.type = 'text';
                inputPages.className = 'config-input';
                inputPages.id = `page-${fileObj.id}`;
                inputPages.placeholder = 'Kosong = Semua (Contoh: 1-3, 5)';
                inputPages.value = fileObj.pageOrder;
                inputPages.oninput = (e) => fileObj.pageOrder = e.target.value;

                rowPages.appendChild(inputPages);
                configDiv.appendChild(rowPages);
            }

            const rowGroup = document.createElement('div');
            rowGroup.className = 'config-row';
            rowGroup.innerHTML = `<label>Label Group:</label>`;

            const inputGroup = document.createElement('input');
            inputGroup.type = 'text';
            inputGroup.className = 'config-input';
            inputGroup.id = `group-${fileObj.id}`;
            inputGroup.placeholder = 'Samakan nama untuk menggabung (Misal: Laporan)';
            inputGroup.value = fileObj.groupName;

            const rowTitle = document.createElement('div');
            rowTitle.className = 'config-row';
            rowTitle.innerHTML = `<label>Judul Pemisah:</label>`;

            const inputTitle = document.createElement('input');
            inputTitle.type = 'text';
            inputTitle.className = 'config-input';
            inputTitle.id = `title-${fileObj.id}`;
            inputTitle.placeholder = isGrouped ? '(Terkunci. Memakai Label Group)' : 'Kosong = Pakai Nama File Asli';
            inputTitle.value = fileObj.customTitle;
            inputTitle.disabled = isGrouped;

            inputTitle.oninput = (e) => {
                fileObj.customTitle = e.target.value;
                const isAnyGroupActive = selectedFiles.some(f => f.groupName.trim() !== '');
                if (isAnyGroupActive) renderGroupList();
            };

            inputGroup.oninput = (e) => {
                const val = e.target.value;
                fileObj.groupName = val;
                if (val.trim() !== '') {
                    fileObj.customTitle = '';
                }
                updateGroupLogic();
                renderFileList();
            };

            rowGroup.appendChild(inputGroup);
            rowTitle.appendChild(inputTitle);

            configDiv.appendChild(rowGroup);
            configDiv.appendChild(rowTitle);

            itemDiv.appendChild(configDiv);
            listContainer.appendChild(itemDiv);
        });

        if (activeInputId) {
            const el = document.getElementById(activeInputId);
            if (el) {
                el.focus();
                try { el.setSelectionRange(activeCursorPos, activeCursorPos); } catch (e) {}
            }
        }
    }

    function moveFile(index, direction) {
        const newIndex = index + direction;
        if (newIndex >= 0 && newIndex < selectedFiles.length) {
            const temp = selectedFiles[index];
            selectedFiles[index] = selectedFiles[newIndex];
            selectedFiles[newIndex] = temp;

            renderFileList();
            updateGroupLogic();
        }
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateGroupLogic();
        renderFileList();
    }

    /* ============ TEXT WRAPPING ============ */
    function wrapText(text, font, fontSize, maxWidth) {
        const words = text.split(/\s+/);
        const lines = [];
        let currentLine = words[0] || "";
        for (let i = 1; i < words.length; i++) {
            const word = words[i];
            const width = font.widthOfTextAtSize(currentLine + " " + word, fontSize);
            if (width < maxWidth) {
                currentLine += (currentLine ? " " : "") + word;
            } else {
                lines.push(currentLine);
                currentLine = word;
            }
        }
        if (currentLine) lines.push(currentLine);
        return lines;
    }

    /* ============ TITLE PAGE ============ */
    async function createTitlePage(mergedPdf, labelText, fileName, fontBold) {
        const pageWidth = 595.275;
        const pageHeight = 841.89;
        const page = mergedPdf.addPage([pageWidth, pageHeight]);

        const prefixFontSize = 14;
        const nameFontSize = 18;
        const lineHeight = 24;
        const maxWidth = pageWidth - 100;

        const wrappedLines = wrapText(fileName, fontBold, nameFontSize, maxWidth);
        const totalTextHeight = (1 * lineHeight) + 15 + (wrappedLines.length * lineHeight);
        let currentY = (pageHeight / 2) + (totalTextHeight / 2);

        const prefixWidth = fontBold.widthOfTextAtSize(labelText, prefixFontSize);
        page.drawText(labelText, {
            x: (pageWidth - prefixWidth) / 2, y: currentY, size: prefixFontSize, font: fontBold, color: PDFLib.rgb(0.4, 0.45, 0.5)
        });

        currentY -= (lineHeight + 10);

        for (const line of wrappedLines) {
            const lineWidth = fontBold.widthOfTextAtSize(line, nameFontSize);
            page.drawText(line, {
                x: (pageWidth - lineWidth) / 2, y: currentY, size: nameFontSize, font: fontBold, color: PDFLib.rgb(0.11, 0.16, 0.24)
            });
            currentY -= lineHeight;
        }
    }

    /* ============ DOCX TO PDF ============ */
    async function convertDocxToPdfPages(mergedPdf, arrayBuffer, fontRegular) {
        const pageWidth = 595.275;
        const pageHeight = 841.89;
        const margin = 50;
        const maxWidth = pageWidth - (margin * 2);
        const fontSize = 11;
        const lineHeight = 16;
        const result = await mammoth.extractRawText({ arrayBuffer: arrayBuffer });
        const paragraphs = result.value.split('\n');

        let page = mergedPdf.addPage([pageWidth, pageHeight]);
        let currentY = pageHeight - margin;

        for (const para of paragraphs) {
            if (!para.trim()) continue;
            const lines = wrapText(para, fontRegular, fontSize, maxWidth);
            for (const line of lines) {
                if (currentY - lineHeight < margin) {
                    page = mergedPdf.addPage([pageWidth, pageHeight]);
                    currentY = pageHeight - margin;
                }
                page.drawText(line, { x: margin, y: currentY, size: fontSize, font: fontRegular, color: PDFLib.rgb(0.1, 0.1, 0.1) });
                currentY -= lineHeight;
            }
            currentY -= 8;
        }
    }

    /* ============ PAGE INDEX PARSER ============ */
    function parsePageIndices(orderString, totalPages) {
        if (!orderString || orderString.trim() === '') return Array.from({ length: totalPages }, (_, i) => i);
        const indices = [];
        const parts = orderString.split(',');
        for (let part of parts) {
            part = part.trim();
            if (!part) continue;
            if (part.includes('-')) {
                const [startStr, endStr] = part.split('-');
                const start = parseInt(startStr), end = parseInt(endStr);
                if (!isNaN(start) && !isNaN(end)) {
                    const step = start <= end ? 1 : -1;
                    for (let p = start; start <= end ? p <= end : p >= end; p += step) {
                        if (p >= 1 && p <= totalPages) indices.push(p - 1);
                    }
                }
            } else {
                const num = parseInt(part);
                if (!isNaN(num) && num >= 1 && num <= totalPages) indices.push(num - 1);
            }
        }
        return indices.length === 0 ? Array.from({ length: totalPages }, (_, i) => i) : indices;
    }

    /* ============ PROCESS SINGLE FILE ============ */
    async function processSingleFileObj(mergedPdf, fileObj, fontRegular) {
        const file = fileObj.file;
        const fileArrayBuffer = await file.arrayBuffer();
        const fileNameLower = file.name.toLowerCase();

        if (fileNameLower.endsWith('.pdf')) {
            const srcPdf = await PDFLib.PDFDocument.load(fileArrayBuffer);
            const totalPages = srcPdf.getPageCount();
            const pageIndices = parsePageIndices(fileObj.pageOrder, totalPages);
            const copiedPages = await mergedPdf.copyPages(srcPdf, pageIndices);
            copiedPages.forEach((page) => mergedPdf.addPage(page));
        } else if (fileNameLower.endsWith('.docx')) {
            await convertDocxToPdfPages(mergedPdf, fileArrayBuffer, fontRegular);
        } else if (fileNameLower.endsWith('.jpg') || fileNameLower.endsWith('.jpeg') || fileNameLower.endsWith('.png')) {
            let image;
            if (fileNameLower.endsWith('.png')) {
                image = await mergedPdf.embedPng(fileArrayBuffer);
            } else {
                image = await mergedPdf.embedJpg(fileArrayBuffer);
            }

            const { width, height } = image.scale(1);
            const page = mergedPdf.addPage([width, height]);

            page.drawImage(image, {
                x: 0,
                y: 0,
                width: width,
                height: height,
            });
        }
    }

    /* ============ MAIN PROCESS ============ */
    async function processAndMerge() {
        const statusDiv = document.getElementById('status');
        const processBtn = document.getElementById('process-btn');

        if (selectedFiles.length === 0) {
            statusDiv.innerHTML = '<span class="error">⚠️ Silakan tambahkan file terlebih dahulu!</span>';
            return;
        }

        processBtn.disabled = true;
        statusDiv.innerHTML = '<span class="info">🔄 Memproses dan menggabungkan... Mohon tunggu.</span>';

        try {
            const mergedPdf = await PDFLib.PDFDocument.create();
            const fontBold = await mergedPdf.embedFont(PDFLib.StandardFonts.HelveticaBold);
            const fontRegular = await mergedPdf.embedFont(PDFLib.StandardFonts.Helvetica);

            const isAnyGroupActive = selectedFiles.some(f => f.groupName.trim() !== '');

            if (!isAnyGroupActive) {
                for (let i = 0; i < selectedFiles.length; i++) {
                    const fileObj = selectedFiles[i];
                    const separatorTitle = fileObj.customTitle.trim() !== '' ? fileObj.customTitle : fileObj.file.name;
                    await createTitlePage(mergedPdf, "DOKUMEN:", separatorTitle, fontBold);
                    await processSingleFileObj(mergedPdf, fileObj, fontRegular);
                }
            } else {
                for (let g = 0; g < groupOrder.length; g++) {
                    const orderId = groupOrder[g];

                    if (orderId.startsWith('GROUP|||')) {
                        const gName = orderId.split('|||')[1];
                        await createTitlePage(mergedPdf, "KELOMPOK:", gName, fontBold);

                        const filesInGroup = selectedFiles.filter(f => f.groupName.trim() === gName);
                        for (let f = 0; f < filesInGroup.length; f++) {
                            await processSingleFileObj(mergedPdf, filesInGroup[f], fontRegular);
                        }
                    }
                    else if (orderId.startsWith('FILE|||')) {
                        const fId = orderId.split('|||')[1];
                        const fileObj = selectedFiles.find(f => f.id === fId);

                        if (fileObj) {
                            const separatorTitle = fileObj.customTitle.trim() !== '' ? fileObj.customTitle : fileObj.file.name;
                            await createTitlePage(mergedPdf, "DOKUMEN:", separatorTitle, fontBold);
                            await processSingleFileObj(mergedPdf, fileObj, fontRegular);
                        }
                    }
                }
            }

            let finalFilename = 'Hasil_Gabungan_Super_Final.pdf';
            const customFilenameInput = document.getElementById('output-filename').value.trim();

            if (customFilenameInput !== '') {
                if (customFilenameInput.toLowerCase().endsWith('.pdf')) {
                    finalFilename = customFilenameInput;
                } else {
                    finalFilename = customFilenameInput + '.pdf';
                }
            }

            const mergedPdfBytes = await mergedPdf.save();
            const blob = new Blob([mergedPdfBytes], { type: 'application/pdf' });

            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = finalFilename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            statusDiv.innerHTML = '<span class="success">✅ Sukses! PDF berhasil digabungkan.</span>';
        } catch (error) {
            console.error(error);
            statusDiv.innerHTML = '<span class="error">❌ Terjadi error. Pastikan input valid dan dokumen tidak terkunci password.</span>';
        } finally {
            processBtn.disabled = false;
        }
    }

    renderFileList();
</script>

</body>
</html>