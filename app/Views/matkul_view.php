<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Hub Prodi TRPL — Mata Kuliah & Integrasi Live API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #0d9488 100%);
            --card-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
        }
        html, body {
            max-width: 100%;
            overflow-x: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }
        .hero-banner {
            background: var(--primary-grad);
            background-size: 200% 200%;
            animation: gradientFlow 10s ease infinite;
            color: #fff;
            border-radius: 1.25rem;
            padding: 1.75rem;
            box-shadow: 0 20px 30px -10px rgba(30, 58, 138, 0.35);
        }
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .glass-pill {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50px;
            padding: 0.38rem 0.9rem;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        .pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #4ade80;
            animation: pulse 1.8s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
            70% { box-shadow: 0 0 0 9px rgba(74, 222, 128, 0); }
            100% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
        }

        /* Stat Cards: Tinggi sama rata di semua ukuran layar */
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 1.15rem;
            height: 100%;
            box-shadow: var(--card-shadow);
            transition: all 0.25s ease;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            border-color: #3b82f6;
        }
        .icon-box {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        /* Menu Tab Horizontal Scrollable */
        .nav-scroll-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            cursor: grab;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .nav-scroll-wrapper:active {
            cursor: grabbing;
        }
        .nav-scroll-wrapper::-webkit-scrollbar {
            height: 5px;
        }
        .nav-scroll-wrapper::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }
        .nav-pills {
            display: flex;
            flex-wrap: nowrap;
            min-width: max-content;
            width: 100%;
        }
        .nav-pills .nav-item {
            flex: 1 0 auto;
            text-align: center;
        }
        .nav-pills .nav-link {
            width: 100%;
            white-space: nowrap;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.86rem;
            color: #475569;
            padding: 0.6rem 0.95rem;
            transition: all 0.25s ease;
        }
        .nav-pills .nav-link.active {
            background: #1e3a8a;
            color: #fff;
            box-shadow: 0 6px 15px rgba(30, 58, 138, 0.25);
        }

        /* Responsif khusus layar HP (< 576px) */
        @media (max-width: 576px) {
            .hero-banner {
                padding: 1.25rem;
                border-radius: 1rem;
            }
            .hero-banner h2 {
                font-size: 1.35rem;
            }
            .hero-actions {
                width: 100%;
            }
            .hero-actions .btn {
                flex: 1 1 auto;
                font-size: 0.82rem;
                padding: 0.5rem 0.75rem;
            }
            .stat-card {
                padding: 0.9rem;
                gap: 0.65rem !important;
            }
            .icon-box {
                width: 38px;
                height: 38px;
                min-width: 38px;
                font-size: 1.1rem;
            }
            .stat-card .fs-4 {
                font-size: 1.15rem !important;
            }
            .stat-card .fs-5, .stat-card .fs-6 {
                font-size: 0.92rem !important;
            }
            .filter-controls {
                width: 100%;
            }
            .filter-controls select, .filter-controls input {
                width: 100% !important;
            }
            .table th, .table td {
                font-size: 0.82rem;
                padding: 0.55rem 0.65rem;
                white-space: nowrap;
            }
        }

        .fade-up {
            animation: fadeUp 0.4s ease forwards;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .json-console {
            background: #0f172a;
            color: #38bdf8;
            font-family: 'Consolas', monospace;
            font-size: 0.84rem;
            border-radius: 0.85rem;
            padding: 1.1rem;
            max-height: 320px;
            overflow-y: auto;
            border: 1px solid #334155;
        }
        .btn-action {
            transition: all 0.2s ease;
            font-weight: 600;
        }
        .btn-action:active {
            transform: scale(0.96);
        }
    </style>
</head>
<body>

<div class="container py-3 py-md-4">

    <!-- HERO BANNER -->
    <div class="hero-banner mb-4 fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="glass-pill"><span class="pulse-dot"></span> Kelompok 3 • API Mata Kuliah TRPL</span>
                    <span class="glass-pill" id="pill-dosen"><i class="bi bi-broadcast"></i> Live API Dosen: Menghubungkan...</span>
                    <span class="glass-pill" id="pill-jadwal"><i class="bi bi-calendar-week"></i> Live API Jadwal: Menghubungkan...</span>
                </div>
                <h2 class="fw-bold mb-1">Portal API & Data Prodi TRPL</h2>
                <p class="mb-0 text-white-50">
                    Konsumsi Data Real-Time Antar-API (Tanpa Duplikasi Database) • GET, POST & DELETE Authenticated
                </p>
            </div>
            <div class="d-flex gap-2 hero-actions">
                <button type="button" onclick="syncSemuaApi()" class="btn btn-light fw-bold text-primary btn-action shadow-sm">
                    <i class="bi bi-arrow-repeat me-1"></i> Sync Live API
                </button>
                <button type="button" onclick="document.getElementById('tab-post-btn').click()" class="btn btn-warning fw-bold text-dark btn-action shadow-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i> POST Mata Kuliah
                </button>
            </div>
        </div>
    </div>

    <!-- NOTIFIKASI FLASH -->
    <?php if (session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('sukses')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('gagal')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('gagal')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- STAT CARDS -->
    <div class="row g-2 g-md-3 mb-4 fade-up">
        <div class="col-6 col-md-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-box bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-code"></i>
                </div>
                <div>
                    <div class="text-muted small">Mata Kuliah (DB Sendiri)</div>
                    <div class="fs-4 fw-bold"><?= count($matkul) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-box bg-success bg-opacity-10 text-success">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Dosen (Live API Klp 4)</div>
                    <div class="fs-4 fw-bold" id="stat-dosen">32</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-box bg-info bg-opacity-10 text-info">
                    <i class="bi bi-calendar2-check-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Jadwal & API Lain</div>
                    <div class="fs-5 fw-bold text-primary" id="stat-eksternal">Siap GET</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon-box bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Autentikasi POST</div>
                    <div class="fs-6 fw-bold text-success">Bearer Token</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU TAB NAVIGASI -->
    <div class="nav-scroll-wrapper bg-white p-2 rounded-4 shadow-sm mb-4" id="tab-scroller">
        <ul class="nav nav-pills gap-2 mb-0" id="mainTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-matkul-btn" data-bs-toggle="pill" data-bs-target="#tab-matkul" type="button">
                    <i class="bi bi-journal-bookmark me-1"></i> Mata Kuliah (Klp 3)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-dosen-btn" data-bs-toggle="pill" data-bs-target="#tab-dosen" type="button">
                    <i class="bi bi-person-badge me-1"></i> Data Dosen (Live GET Klp 4)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-jadwal-btn" data-bs-toggle="pill" data-bs-target="#tab-jadwal" type="button">
                    <i class="bi bi-calendar-check me-1"></i> Data Jadwal (Live GET)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-eksternal-btn" data-bs-toggle="pill" data-bs-target="#tab-eksternal" type="button">
                    <i class="bi bi-diagram-2 me-1"></i> Ambil API Kelompok Lain (GET)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-post-btn" data-bs-toggle="pill" data-bs-target="#tab-post" type="button">
                    <i class="bi bi-send-plus me-1"></i> Tambah Data (POST + Auth)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-playground-btn" data-bs-toggle="pill" data-bs-target="#tab-playground" type="button">
                    <i class="bi bi-terminal me-1"></i> API Tester & Share
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content" id="mainTabContent">

        <!-- ================= TAB 1: MATA KULIAH (DATABASE KELOMPOK 3) ================= -->
        <div class="tab-pane fade show active fade-up" id="tab-matkul" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="fw-bold text-dark">
                        <i class="bi bi-database-check text-primary me-1"></i> Daftar Mata Kuliah Prodi TRPL (TA 2026/2027)
                    </div>
                    <div class="d-flex flex-wrap gap-2 filter-controls">
                        <select id="filter-semester" class="form-select form-select-sm" style="width: 155px;" onchange="filterMatkul()">
                            <option value="all">Semua Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="3">Semester 3</option>
                            <option value="5">Semester 5</option>
                            <option value="7">Semester 7</option>
                        </select>
                        <input type="text" id="cari-matkul" class="form-control form-control-sm" style="width: 220px;" placeholder="Cari kode / nama matkul..." onkeyup="filterMatkul()">
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0" id="tabel-matkul">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Kode Matkul</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Semester</th>
                                <th>Tahun Akademik</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matkul as $i => $m): ?>
                                <tr data-semester="<?= esc($m['semester']) ?>">
                                    <td class="ps-3 fw-semibold text-muted"><?= $i + 1 ?></td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1"><?= esc($m['kode_matkul']) ?></span></td>
                                    <td class="fw-semibold text-dark"><?= esc($m['nama_matkul']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= esc($m['sks'] ?? 2) ?> SKS</span></td>
                                    <td><span class="badge rounded-pill bg-secondary">Semester <?= esc($m['semester']) ?></span></td>
                                    <td class="text-muted"><?= esc($m['tahun_akademik']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TAB 2: DATA DOSEN LIVE (GET LANGSUNG API KELOMPOK 4) ================= -->
        <div class="tab-pane fade fade-up" id="tab-dosen" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="fw-bold text-dark"><i class="bi bi-broadcast text-success me-1"></i> Data Dosen TRPL (Live API Kelompok 4 — Auto-Sync 10 Detik)</span>
                        <div class="small text-muted">Sumber: <code>https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen</code></div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 filter-controls">
                        <input type="text" id="cari-dosen" class="form-control form-control-sm" style="width: 200px;" placeholder="Cari nama / kode dosen..." onkeyup="filterDosen()">
                        <button type="button" class="btn btn-sm btn-primary" onclick="muatApiDosen(true)">
                            <i class="bi bi-arrow-clockwise"></i> Refresh GET
                        </button>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0" id="tabel-dosen">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Kode Dosen</th>
                                <th>Nama Dosen</th>
                                <th>Detail Tambahan</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-dosen">
                            <tr><td colspan="4" class="text-center text-muted py-4">Mengambil data real-time dari API Kelompok 4...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TAB 3: DATA JADWAL LIVE (AUTO-SYNC) ================= -->
        <div class="tab-pane fade fade-up" id="tab-jadwal" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="fw-bold text-dark"><i class="bi bi-calendar2-week text-primary me-1"></i> Jadwal Perkuliahan TRPL (Live Real-Time Sync)</span>
                        <div class="small text-muted">Sumber: <code id="label-url-jadwal">https://api.jadwaltrpl.my.id/api/v1/jadwal</code></div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 filter-controls">
                        <input type="text" id="cari-jadwal" class="form-control form-control-sm" style="width: 210px;" placeholder="Cari matkul / kelas / hari..." onkeyup="filterJadwal()">
                        <button type="button" class="btn btn-sm btn-primary" onclick="muatApiJadwal(true)">
                            <i class="bi bi-arrow-clockwise"></i> Refresh GET
                        </button>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0" id="tabel-jadwal">
                        <thead class="table-light" id="thead-jadwal">
                            <tr><th class="ps-3">Memuat struktur tabel API Jadwal...</th></tr>
                        </thead>
                        <tbody id="tbody-jadwal">
                            <tr><td class="text-center text-muted py-4">Menghubungkan ke server API Jadwal...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TAB 4: AMBIL DATA KELOMPOK LAIN (GET DINAMIS) ================= -->
        <div class="tab-pane fade fade-up" id="tab-eksternal" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="bi bi-cloud-download text-primary me-1"></i> Tarik & Tampilkan Data API Kelompok Lain (Mahasiswa / Organisasi)</span>
                    <span id="badge-eksternal" class="badge bg-secondary">Menunggu URL</span>
                </div>
                <div class="card-body p-3 bg-light border-bottom">
                    <div class="row g-2">
                        <div class="col-md-9">
                            <input type="text" id="url-kelompok-lain" class="form-control"
                                   placeholder="Tempelkan URL Endpoint GET kelompok lain (contoh: API Mahasiswa / API Organisasi)"
                                   onkeydown="if(event.key==='Enter') tarikDataKelompokLain()">
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary w-100 fw-bold btn-action" onclick="tarikDataKelompokLain()">
                                <i class="bi bi-download me-1"></i> GET & Tampilkan
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover align-middle mb-0" id="tabel-eksternal">
                        <thead class="table-light" id="thead-eksternal">
                            <tr><th class="ps-3">Hasil Data Kelompok Lain</th></tr>
                        </thead>
                        <tbody id="tbody-eksternal">
                            <tr>
                                <td class="text-center text-muted py-4">
                                    Masukkan URL API kelompok lain di atas lalu klik <strong>GET & Tampilkan</strong> — kolom tabel terbentuk otomatis mengikuti struktur JSON mereka.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TAB 5: FORM POST + AUTENTIKASI ================= -->
        <div class="tab-pane fade fade-up" id="tab-post" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white py-3 fw-bold rounded-top-4">
                    <i class="bi bi-shield-check me-1"></i> Tambah Mata Kuliah Baru (POST + Autentikasi API Token)
                </div>
                <div class="card-body p-3 p-md-4">
                    <form action="<?= base_url('matkul-web/simpan') ?>" method="POST" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">API Token Autentikasi</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key-fill text-warning"></i></span>
                                <input type="text" name="api_token" class="form-control" value="<?= esc($apiToken) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Kode Mata Kuliah</label>
                            <input type="text" name="kode_matkul" class="form-control" placeholder="Contoh: TRPL709" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Bobot SKS</label>
                            <select name="sks" class="form-select" required>
                                <option value="2">2 SKS</option>
                                <option value="3" selected>3 SKS</option>
                                <option value="4">4 SKS</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Semester</label>
                            <select name="semester" class="form-select" required>
                                <option value="1">Semester 1</option>
                                <option value="3" selected>Semester 3</option>
                                <option value="5">Semester 5</option>
                                <option value="7">Semester 7</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Mata Kuliah</label>
                            <input type="text" name="nama_matkul" class="form-control" placeholder="Contoh: Cloud Computing" required>
                        </div>
                        <div class="col-12 pt-2">
                            <button type="submit" class="btn btn-success px-4 py-2 btn-action">
                                <i class="bi bi-send-check-fill me-1"></i> Kirim Data (POST)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ================= TAB 6: API TESTER (GET / POST / DELETE) & SHARE ================= -->
        <div class="tab-pane fade fade-up" id="tab-playground" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-dark text-white py-3 fw-bold rounded-top-4 d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-braces me-1"></i> API Explorer & Tester Antar-Kelompok (GET / POST / DELETE)</span>
                    <span class="badge bg-secondary" id="postman-meta">Siap</span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="input-group mb-3 shadow-sm">
                        <select id="postman-method" class="form-select fw-bold text-primary" style="max-width: 120px;" onchange="togglePostmanBody()">
                            <option value="GET" selected>GET</option>
                            <option value="POST">POST</option>
                            <option value="DELETE">DELETE</option>
                        </select>
                        <input type="text" id="postman-url" class="form-control"
                               placeholder="Masukkan URL endpoint..."
                               value="<?= base_url('api/matkul') ?>"
                               onkeydown="if(event.key==='Enter') kirimPostmanRequest()">
                        <button type="button" class="btn btn-primary px-3 px-md-4 fw-bold btn-action" onclick="kirimPostmanRequest()">
                            <i class="bi bi-send-fill me-1"></i> Send
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="small text-muted fw-semibold">Preset Cepat:</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="setPresetUrl('GET', '<?= base_url('api/matkul') ?>')">GET Matkul (Klp 3)</button>
                        <button type="button" class="btn btn-sm btn-outline-info text-dark" onclick="setPresetUrl('GET', 'https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen')">GET Dosen (Klp 4)</button>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="setPresetPost()">POST Matkul + Token</button>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="setPresetUrl('DELETE', '<?= base_url('api/matkul/TRPL709') ?>')">DELETE TRPL709</button>
                    </div>

                    <div id="postman-auth-box" class="mb-3 d-none">
                        <label class="form-label small fw-semibold text-muted mb-1">Authorization Header:</label>
                        <input type="text" id="postman-auth" class="form-control form-control-sm font-monospace" value="Bearer SIAKAD-TRPL-2026">
                    </div>

                    <div id="postman-body-box" class="mb-3 d-none">
                        <label class="form-label small fw-semibold text-muted mb-1">Request Body (JSON):</label>
                        <textarea id="postman-body" class="form-control font-monospace bg-light" rows="6">{
  "kode_matkul": "TRPL709",
  "nama_matkul": "Cloud Computing",
  "sks": 3,
  "semester": 5,
  "tahun_akademik": "2026/2027"
}</textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="small text-muted fw-semibold" id="console-status">Klik Send untuk melihat hasil JSON:</div>
                        <button type="button" class="btn btn-sm btn-outline-dark" onclick="copyText('json-output', this)">Copy JSON</button>
                    </div>
                    <pre class="json-console mb-0" id="json-output">{ "info": "Siap menguji endpoint GET, POST, dan DELETE..." }</pre>
                </div>
            </div>

            <!-- DAFTAR ENDPOINT UNTUK DIBAGIKAN KE KELOMPOK LAIN -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 fw-bold">
                    <i class="bi bi-share text-primary me-1"></i> Bagikan Endpoint API Mata Kuliah Ini ke Kelompok Lain
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Method</th>
                                <th>Keterangan</th>
                                <th>URL Endpoint</th>
                                <th>Salin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-success">GET</span></td>
                                <td>Semua Data Mata Kuliah</td>
                                <td><code id="ep-1"><?= base_url('api/matkul') ?></code></td>
                                <td><button class="btn btn-sm btn-outline-primary" onclick="copyText('ep-1', this)">Copy</button></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-success">GET</span></td>
                                <td>Filter per Semester (1, 3, 5, 7)</td>
                                <td><code id="ep-2"><?= base_url('api/matkul/semester/3') ?></code></td>
                                <td><button class="btn btn-sm btn-outline-primary" onclick="copyText('ep-2', this)">Copy</button></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning text-dark">POST</span></td>
                                <td>Tambah Data (Header: <code>Authorization: Bearer SIAKAD-TRPL-2026</code>)</td>
                                <td><code id="ep-3"><?= base_url('api/matkul') ?></code></td>
                                <td><button class="btn btn-sm btn-outline-primary" onclick="copyText('ep-3', this)">Copy</button></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger">DELETE</span></td>
                                <td>Hapus Data Mata Kuliah Berdasarkan Kode</td>
                                <td><code id="ep-4"><?= base_url('api/matkul/TRPL709') ?></code></td>
                                <td><button class="btn btn-sm btn-outline-primary" onclick="copyText('ep-4', this)">Copy</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const API_MATKUL_LOKAL = '<?= base_url('api/matkul') ?>';
const PROXY_LOKAL_URL  = '<?= base_url('matkul-web/proxy') ?>';
const API_DOSEN_URL    = 'https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen';
const API_DOSEN_TOKEN  = '5274646091cd28c8be0662269e2b475760fcee1187dc16c352d49993a66028a5';
const API_MATKUL_TOKEN = '<?= esc($apiToken) ?>';

const KANDIDAT_JADWAL_URLS = [
    'https://api.jadwaltrpl.my.id/api/v1/jadwal',
    'https://api.jadwaltrpl.my.id/api/v1/jadwal?per_page=500',
    'https://api.jadwaltrpl.my.id/api/v1/jadwals',
    'https://api.jadwaltrpl.my.id/api/v1',
    'https://api.jsdwaltrpl.my.id/api/v1/jadwal'
];

// Fetch Pintar Menggunakan Server-Side Proxy CI4 Sendiri (Bebas CORS + Bearer Token)
async function smartFetchJson(targetUrl, options = {}, bearerToken = '') {
    if ((!options.method || options.method === 'GET') && !targetUrl.includes(window.location.hostname)) {
        try {
            let proxyEndpoint = `${PROXY_LOKAL_URL}?url=${encodeURIComponent(targetUrl)}`;
            if (bearerToken) {
                proxyEndpoint += `&token=${encodeURIComponent(bearerToken)}`;
            }
            const resLocalProxy = await fetch(proxyEndpoint, { cache: 'no-store' });
            if (resLocalProxy.ok) {
                return await resLocalProxy.json();
            }
        } catch (err) {}
    }

    const res = await fetch(targetUrl, { ...options, cache: 'no-store' });
    if (res.ok) return await res.json();

    throw new Error(`HTTP ${res.status} dari server tujuan.`);
}

function ekstrakArrayData(json) {
    if (Array.isArray(json)) return json;
    if (json && Array.isArray(json.data)) return json.data;
    if (json && json.data && Array.isArray(json.data.data)) return json.data.data;
    if (json && Array.isArray(json.jadwal)) return json.jadwal;
    if (json && Array.isArray(json.results)) return json.results;
    return null;
}

// 1. REAL-TIME GET DATA DOSEN KELOMPOK 4 (DENGAN BEARER TOKEN)
async function muatApiDosen(manual = false) {
    const pill  = document.getElementById('pill-dosen');
    const stat  = document.getElementById('stat-dosen');
    const tbody = document.getElementById('tbody-dosen');

    if (manual) pill.innerHTML = `<i class="bi bi-hourglass-split"></i> Menyinkronkan Dosen...`;

    try {
        const json = await smartFetchJson(API_DOSEN_URL, {}, API_DOSEN_TOKEN);
        const list = ekstrakArrayData(json) || [];

        pill.innerHTML   = `<i class="bi bi-broadcast text-info"></i> Live API Dosen: ${list.length} Dosen`;
        stat.textContent = list.length;

        if (list.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Data dosen kosong.</td></tr>';
            return;
        }

        tbody.innerHTML = list.map((d, i) => {
            const kode = d.kode_dosen || d.kode || d.id_dosen || d.id || '-';
            const nama = d.nama || d.nama_dosen || '-';
            const infoExtra = Object.entries(d)
                .filter(([k]) => !['id', 'id_dosen', 'kode', 'kode_dosen', 'nama', 'nama_dosen', 'created_at', 'updated_at'].includes(k))
                .map(([k, v]) => `<span class="badge bg-light text-dark border me-1">${k}: ${v ?? '-'}</span>`)
                .join('');

            return `
                <tr>
                    <td class="ps-3 fw-semibold text-muted">${i + 1}</td>
                    <td><span class="badge bg-primary">${kode}</span></td>
                    <td class="fw-semibold text-dark">${nama}</td>
                    <td>${infoExtra || '<span class="text-muted small">-</span>'}</td>
                </tr>
            `;
        }).join('');
        filterDosen();
    } catch (e) {
        pill.innerHTML = `<i class="bi bi-wifi-off text-warning"></i> API Dosen: Offline / Cek Token`;
        tbody.innerHTML = `<tr><td colspan="4" class="text-center text-danger py-4">Gagal mengambil data dari API Dosen Kelompok 4.</td></tr>`;
    }
}

// 2. REAL-TIME GET DATA JADWAL
async function muatApiJadwal(manual = false) {
    const pill  = document.getElementById('pill-jadwal');
    const stat  = document.getElementById('stat-eksternal');
    const thead = document.getElementById('thead-jadwal');
    const tbody = document.getElementById('tbody-jadwal');
    const label = document.getElementById('label-url-jadwal');

    if (manual && pill) pill.innerHTML = `<i class="bi bi-hourglass-split"></i> Menyinkronkan Jadwal...`;

    for (const kandidatUrl of KANDIDAT_JADWAL_URLS) {
        try {
            const json = await smartFetchJson(kandidatUrl);
            const list = ekstrakArrayData(json);

            if (list && list.length > 0) {
                if (pill) pill.innerHTML = `<i class="bi bi-calendar-check text-info"></i> Live API Jadwal: ${list.length} Sesi`;
                if (stat) stat.textContent = `${list.length} Sesi`;
                if (label) label.textContent = kandidatUrl;

                const keys = Object.keys(list[0]).filter(k => !['created_at', 'updated_at'].includes(k));
                thead.innerHTML = `<tr><th class="ps-3">No</th>${keys.map(k => `<th class="text-capitalize">${k.replace(/_/g, ' ')}</th>`).join('')}</tr>`;
                tbody.innerHTML = list.map((item, idx) => `
                    <tr>
                        <td class="ps-3 fw-semibold text-muted">${idx + 1}</td>
                        ${keys.map(k => `<td>${typeof item[k] === 'object' && item[k] !== null ? JSON.stringify(item[k]) : (item[k] ?? '-')}</td>`).join('')}
                    </tr>
                `).join('');
                filterJadwal();
                return;
            }
        } catch (e) {}
    }

    if (pill) pill.innerHTML = `<i class="bi bi-exclamation-circle text-warning"></i> API Jadwal: Cek Endpoint`;
    if (tbody) tbody.innerHTML = `<tr><td class="text-center text-danger py-4">Tidak dapat mengambil data dari <code>https://api.jadwaltrpl.my.id/api/v1/jadwal</code> (server jadwal belum aktif / endpoint berbeda).</td></tr>`;
}

// 3. DINAMIS GET API KELOMPOK LAIN
async function tarikDataKelompokLain() {
    const url   = document.getElementById('url-kelompok-lain').value.trim();
    const badge = document.getElementById('badge-eksternal');
    const thead = document.getElementById('thead-eksternal');
    const tbody = document.getElementById('tbody-eksternal');

    if (!url) return;
    badge.className   = 'badge bg-warning text-dark';
    badge.textContent = 'Mengambil data GET...';

    try {
        const tokenOtomatis = url.includes('kelompok-4') ? API_DOSEN_TOKEN : '';
        const json = await smartFetchJson(url, {}, tokenOtomatis);
        const list = ekstrakArrayData(json) || [];

        badge.className   = 'badge bg-success';
        badge.textContent = `Terhubung (${list.length} Data)`;
        document.getElementById('stat-eksternal').textContent = `${list.length} Data`;

        if (list.length === 0) {
            tbody.innerHTML = '<tr><td class="text-center text-muted py-4">Data kosong.</td></tr>';
            return;
        }

        const keys = Object.keys(list[0]).filter(k => !['created_at', 'updated_at'].includes(k));
        thead.innerHTML = `<tr><th class="ps-3">No</th>${keys.map(k => `<th class="text-capitalize">${k.replace(/_/g, ' ')}</th>`).join('')}</tr>`;
        tbody.innerHTML = list.map((item, idx) => `
            <tr>
                <td class="ps-3 fw-semibold text-muted">${idx + 1}</td>
                ${keys.map(k => `<td>${typeof item[k] === 'object' && item[k] !== null ? JSON.stringify(item[k]) : (item[k] ?? '-')}</td>`).join('')}
            </tr>
        `).join('');
    } catch (err) {
        badge.className   = 'badge bg-danger';
        badge.textContent = 'Gagal Memuat URL';
        tbody.innerHTML   = `<tr><td class="text-center text-danger py-4">Gagal mengambil data dari <code>${url}</code>.</td></tr>`;
    }
}

// 4. FILTER PENCARIAN TABEL
function filterMatkul() {
    const sem  = document.getElementById('filter-semester').value;
    const kata = document.getElementById('cari-matkul').value.toLowerCase();
    document.querySelectorAll('#tabel-matkul tbody tr').forEach(row => {
        const matchSem  = (sem === 'all' || row.getAttribute('data-semester') === sem);
        const matchText = row.textContent.toLowerCase().includes(kata);
        row.style.display = (matchSem && matchText) ? '' : 'none';
    });
}

function filterDosen() {
    const kata = document.getElementById('cari-dosen').value.toLowerCase();
    document.querySelectorAll('#tbody-dosen tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(kata) ? '' : 'none';
    });
}

function filterJadwal() {
    const input = document.getElementById('cari-jadwal');
    if (!input) return;
    const kata = input.value.toLowerCase();
    document.querySelectorAll('#tbody-jadwal tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(kata) ? '' : 'none';
    });
}

// 5. API TESTER (GET / POST / DELETE) & COPY HELPER
function togglePostmanBody() {
    const method = document.getElementById('postman-method').value;
    document.getElementById('postman-body-box').classList.toggle('d-none', method !== 'POST');
    document.getElementById('postman-auth-box').classList.remove('d-none');
}

function setPresetUrl(method, url) {
    document.getElementById('postman-method').value = method;
    document.getElementById('postman-url').value    = url;
    document.getElementById('postman-auth').value   = url.includes('kelompok-4')
        ? `Bearer ${API_DOSEN_TOKEN}`
        : `Bearer ${API_MATKUL_TOKEN}`;
    togglePostmanBody();
    kirimPostmanRequest();
}

function setPresetPost() {
    document.getElementById('postman-method').value = 'POST';
    document.getElementById('postman-url').value    = API_MATKUL_LOKAL;
    document.getElementById('postman-auth').value   = `Bearer ${API_MATKUL_TOKEN}`;
    togglePostmanBody();
}

async function kirimPostmanRequest() {
    const method = document.getElementById('postman-method').value;
    const url    = document.getElementById('postman-url').value.trim();
    const auth   = document.getElementById('postman-auth').value.trim();
    const out    = document.getElementById('json-output');
    const st     = document.getElementById('console-status');
    const meta   = document.getElementById('postman-meta');

    if (!url) return;
    st.textContent   = `Mengirim ${method} ke ${url} ...`;
    meta.className   = 'badge bg-warning text-dark';
    meta.textContent = 'Loading...';

    const headers = { 'Accept': 'application/json' };
    if (auth) headers['Authorization'] = auth;
    const opts = { method, headers };

    if (method === 'POST') {
        headers['Content-Type'] = 'application/json';
        opts.body = document.getElementById('postman-body').value;
    }

    const t0 = performance.now();
    try {
        let data;
        if (method === 'GET' && !url.includes(window.location.hostname)) {
            const rawToken = auth.replace(/^Bearer\s+/i, '').trim();
            data = await smartFetchJson(url, opts, rawToken);
        } else {
            const res = await fetch(url, opts);
            data = await res.json();
        }
        const ms = Math.round(performance.now() - t0);
        meta.className   = 'badge bg-success';
        meta.textContent = `200 OK • ${ms} ms`;
        st.textContent   = `Respons dari ${url}:`;
        out.textContent  = JSON.stringify(data, null, 2);
    } catch (e) {
        const ms = Math.round(performance.now() - t0);
        meta.className   = 'badge bg-danger';
        meta.textContent = `Error • ${ms} ms`;
        out.textContent  = JSON.stringify({ status: false, error: e.message }, null, 2);
    }
}

function copyText(elementId, btn) {
    const text = document.getElementById(elementId).textContent.trim();
    const temp = document.createElement('textarea');
    temp.value = text;
    document.body.appendChild(temp);
    temp.select();
    document.execCommand('copy');
    document.body.removeChild(temp);

    const ori = btn.textContent;
    btn.textContent = 'Tersalin!';
    btn.classList.replace('btn-outline-primary', 'btn-success');
    setTimeout(() => {
        btn.textContent = ori;
        btn.classList.replace('btn-success', 'btn-outline-primary');
    }, 1500);
}

// Drag-to-scroll ke samping dengan mouse/sentuhan pada bar menu tab
const tabScroller = document.getElementById('tab-scroller');
if (tabScroller) {
    let isDown = false, startX, scrollLeft;
    tabScroller.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - tabScroller.offsetLeft;
        scrollLeft = tabScroller.scrollLeft;
    });
    tabScroller.addEventListener('mouseleave', () => isDown = false);
    tabScroller.addEventListener('mouseup', () => isDown = false);
    tabScroller.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - tabScroller.offsetLeft;
        tabScroller.scrollLeft = scrollLeft - (x - startX) * 1.5;
    });
}

function syncSemuaApi() {
    muatApiDosen(true);
    muatApiJadwal(true);
}

// Tampilkan kotak Authorization sejak awal agar siap uji GET/POST/DELETE ber-token
togglePostmanBody();

// Jalankan pertama kali & Auto-Sync setiap 10 detik
muatApiDosen();
muatApiJadwal();
setInterval(() => {
    muatApiDosen(false);
    muatApiJadwal(false);
}, 10000);
</script>
</body>
</html>