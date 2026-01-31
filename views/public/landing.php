<?php
require_once __DIR__ . '/../../config/config.php';

// Get recent ACC proposals for display
require_once __DIR__ . '/../../models/ProposalModel.php';
$proposalModel = new ProposalModel();
$recentProposals = $proposalModel->searchProposals('');

// Limit to 6 for display
$recentProposals = array_slice($recentProposals, 0, 6);

// Get statistics for display
require_once __DIR__ . '/../../models/StatistikModel.php';
$statModel = new StatistikModel();
$totalProposal = $statModel->getTotalProposal();
$totalSkripsi = $statModel->getTotalSkripsi();
$totalACC = $statModel->getTotalACC();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Proposal & Skripsi - ITBI Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <style>
        .hero-stats {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 20px;
            margin-top: -50px;
            position: relative;
            z-index: 2;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--firebrick);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
        }
        
        .feature-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(178, 34, 34, 0.15);
            border-color: var(--firebrick);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: rgba(178, 34, 34, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--firebrick);
            font-size: 1.8rem;
        }
        
        .recent-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .recent-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(178, 34, 34, 0.15);
        }
        
        .recent-header {
            padding: 20px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .recent-body {
            padding: 20px;
        }
        
        .type-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .type-proposal {
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }
        
        .type-skripsi {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        
        .marquee {
            background: var(--dark-red);
            color: white;
            padding: 10px 0;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
        }
        
        .marquee-content {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 30s linear infinite;
        }
        
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        
        .testimonial-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            border-left: 4px solid var(--firebrick);
        }
        
        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--firebrick);
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <!-- Marquee -->
    <div class="marquee d-none d-md-block">
        <div class="marquee-content">
            <i class="bi bi-megaphone me-2"></i>
            Sistem Monitoring Proposal & Skripsi Mahasiswa ITBI Medan - 
            Temukan proposal dan skripsi yang sudah ACC - 
            Akses publik tersedia untuk pencarian dokumen - 
            Login untuk akses lengkap sesuai role Anda
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">
                <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="ITBI Logo" height="40" class="me-2">
                ITBI Monitoring
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#search">Pencarian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#recent">Terbaru</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-light">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Monitoring Proposal & Skripsi</h1>
                    <p class="lead mb-4">Institut Teknologi dan Bisnis Indonesia (ITBI) Medan</p>
                    <p class="mb-4">Temukan proposal dan skripsi mahasiswa ITBI yang telah disetujui. Sistem monitoring modern untuk transparansi akademik.</p>
                    <div class="d-flex gap-3">
                        <a href="#search" class="btn btn-primary btn-lg">
                            <i class="bi bi-search me-2"></i>Cari Sekarang
                        </a>
                        <a href="#about" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-info-circle me-2"></i>Pelajari Lebih
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <video width="100%" height="auto" style="max-height: 400px; border-radius: 10px;" controls autoplay muted loop>
                        <source src="<?php echo BASE_URL; ?>assets/images/academic.mp4" type="video/mp4">
                        Browser Anda tidak mendukung video HTML5.
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <div class="container">
        <div class="hero-stats">
            <div class="row text-center">
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="stat-number"><?php echo $totalProposal; ?></div>
                    <div class="stat-label">Total Proposal</div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="stat-number"><?php echo $totalSkripsi; ?></div>
                    <div class="stat-label">Total Skripsi</div>
                </div>
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="stat-number"><?php echo $totalACC; ?></div>
                    <div class="stat-label">Sudah ACC</div>
                </div>
                <div class="col-md-3">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Akses Online</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3">Fitur Unggulan Sistem</h2>
                <p class="text-muted">Sistem monitoring modern dengan berbagai fitur untuk mendukung transparansi akademik</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h4 class="mb-3">Pencarian Publik</h4>
                        <p class="text-muted">Cari proposal dan skripsi yang sudah ACC dengan mudah. Tersedia untuk umum tanpa perlu login.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="mb-3">Status Real-time</h4>
                        <p class="text-muted">Pantau status proposal dan skripsi secara real-time. Update otomatis tanpa reload halaman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4 class="mb-3">Monitoring Progress</h4>
                        <p class="text-muted">Lihat progress bimbingan mahasiswa. Grafik interaktif untuk analisis data.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h4 class="mb-3">Upload Dokumen</h4>
                        <p class="text-muted">Mahasiswa dapat upload proposal dan skripsi secara online. Mendukung format PDF dan DOC.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <h4 class="mb-3">Bimbingan Online</h4>
                        <p class="text-muted">Dosen memberikan bimbingan dan komentar secara online. Riwayat tersimpan dengan rapi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <h4 class="mb-3">Statistik Lengkap</h4>
                        <p class="text-muted">Dashboard statistik untuk admin, dosen, dan mahasiswa. Data disajikan dalam grafik interaktif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section py-5" id="search">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3">Cari Proposal & Skripsi</h2>
                <p class="text-muted">Temukan proposal dan skripsi mahasiswa ITBI yang telah disetujui</p>
            </div>
            
            <div class="search-box">
                <div class="input-group input-group-lg mb-3">
                    <input type="text" class="form-control search-input" 
                           id="searchInput" 
                           placeholder="Cari judul proposal/skripsi, nama mahasiswa, atau NIM...">
                    <button class="btn btn-primary" type="button" id="searchButton">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
                <div class="text-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Hanya menampilkan dokumen yang sudah ACC
                    </small>
                </div>
            </div>
            
            <!-- Search Filters -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <select class="form-select" id="filterType">
                        <option value="">Semua Jenis</option>
                        <option value="proposal">Proposal</option>
                        <option value="skripsi">Skripsi</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="filterProdi">
                        <option value="">Semua Program Studi</option>
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Manajemen Informatika">Manajemen Informatika</option>
                        <option value="Teknik Komputer">Teknik Komputer</option>
                        <option value="Bisnis Digital">Bisnis Digital</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="filterYear">
                        <option value="">Semua Tahun</option>
                        <?php for($year = date('Y'); $year >= 2020; $year--): ?>
                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Results Section -->
    <section class="results-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Hasil Pencarian</h2>
            <div id="searchResults">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-search display-4 mb-3"></i>
                    <p>Masukkan kata kunci untuk mencari proposal atau skripsi</p>
                </div>
            </div>
            
            <div class="text-center mt-4" id="paginationContainer" style="display: none;">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center" id="searchPagination">
                        <!-- Pagination will be generated by JavaScript -->
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <!-- Recent ACC Section -->
    <section class="py-5" id="recent">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3">Proposal & Skripsi Terbaru ACC</h2>
                <p class="text-muted">Dokumen yang baru saja disetujui oleh dosen pembimbing</p>
            </div>
            
            <div class="row g-4">
                <?php if (count($recentProposals) > 0): ?>
                <?php foreach ($recentProposals as $proposal): 
                    $typeClass = $proposal['jenis'] == 'proposal' ? 'type-proposal' : 'type-skripsi';
                    $typeText = $proposal['jenis'] == 'proposal' ? 'PROPOSAL' : 'SKRIPSI';
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="recent-card">
                        <div class="recent-header">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="type-badge <?php echo $typeClass; ?>"><?php echo $typeText; ?></span>
                                <small class="text-muted">
                                    <?php echo date('d/m/Y', strtotime($proposal['tanggal_acc'])); ?>
                                </small>
                            </div>
                        </div>
                        <div class="recent-body">
                            <h5 class="mb-2"><?php echo htmlspecialchars($proposal['judul']); ?></h5>
                            <p class="text-muted small mb-3">
                                <?php echo strlen($proposal['abstrak']) > 100 ? 
                                      substr($proposal['abstrak'], 0, 100) . '...' : 
                                      $proposal['abstrak']; ?>
                            </p>
                            <div class="mb-3">
                                <p class="mb-1"><strong>Mahasiswa:</strong> <?php echo htmlspecialchars($proposal['nama_mahasiswa']); ?></p>
                                <p class="mb-1"><strong>NIM:</strong> <?php echo $proposal['nim']; ?></p>
                                <p class="mb-0"><strong>Program Studi:</strong> <?php echo htmlspecialchars($proposal['program_studi']); ?></p>
                            </div>
                            <?php if ($proposal['nama_dosen']): ?>
                            <div class="border-top pt-3">
                                <small class="text-muted">
                                    <i class="bi bi-person-badge me-1"></i>
                                    Dosen Pembimbing: <?php echo htmlspecialchars($proposal['nama_dosen']); ?>
                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada proposal atau skripsi yang ACC
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if (count($recentProposals) > 0): ?>
            <div class="text-center mt-4">
                <a href="#search" class="btn btn-outline-primary">
                    <i class="bi bi-search me-1"></i>Lihat Semua
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5 bg-light" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="mb-4">Tentang Sistem Monitoring</h2>
                    <p class="mb-4">Sistem Monitoring Proposal & Skripsi Mahasiswa ITBI Medan dikembangkan untuk meningkatkan transparansi dan efisiensi dalam proses bimbingan akademik.</p>
                    
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="bi bi-check-circle text-success me-2"></i>Manfaat Sistem</h5>
                        <ul>
                            <li>Transparansi status proposal dan skripsi</li>
                            <li>Efisiensi proses bimbingan</li>
                            <li>Monitoring progress real-time</li>
                            <li>Arsip digital yang terorganisir</li>
                            <li>Akses mudah bagi semua pihak</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5 class="mb-3"><i class="bi bi-people text-primary me-2"></i>Role Pengguna</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 bg-white rounded">
                                    <i class="bi bi-person-badge display-5 text-primary mb-2"></i>
                                    <h6>Admin</h6>
                                    <small class="text-muted">Manajemen sistem</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 bg-white rounded">
                                    <i class="bi bi-mortarboard display-5 text-success mb-2"></i>
                                    <h6>Dosen</h6>
                                    <small class="text-muted">Bimbingan & ACC</small>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 bg-white rounded">
                                    <i class="bi bi-person display-5 text-info mb-2"></i>
                                    <h6>Mahasiswa</h6>
                                    <small class="text-muted">Upload & monitoring</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="mb-3">ITBI Medan</h5>
                    <p>Sistem Monitoring Proposal & Skripsi Mahasiswa</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="mb-3">Kontak</h5>
                    <p><i class="bi bi-envelope me-2"></i>layanan@itbi.ac.id</p>
                    <p><i class="bi bi-telephone me-2"></i>(061) 123456</p>
                    <p><i class="bi bi-whatsapp me-2"></i>+62 812 3456 7890</p>
                </div>
                <div class="col-lg-4">
                    <h5 class="mb-3">Alamat</h5>
                    <p><i class="bi bi-geo-alt me-2"></i>Jl. Sei Batang Hari No.84a, Babura Sunggal<br>Medan Sunggal<br>Kota Medan<br>Sumatera Utara 20119</p>
                    <div class="mt-3">
                        <iframe 
                            src="//www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.010054892279!2d98.63921397400492!3d3.5851654963890005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30312fe58083b7d3%3A0x7ed141cc65bdfaa0!2sInstitut%20Teknologi%20Dan%20Bisnis%20Indonesia!5e0!3m2!1sid!2sid!4v1769790311425!5m2!1sid!2sid"
                            width="100%" 
                            height="150" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
            <hr class="mt-4 mb-3">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> ITBI Medan. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <a href="#home" class="btn btn-primary position-fixed bottom-0 end-0 m-3" id="backToTop" style="display: none;">
        <i class="bi bi-arrow-up"></i>
    </a>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
    <script>
        // Enhanced search functionality
        let currentPage = 1;
        let totalPages = 1;
        let currentKeyword = '';
        let currentFilters = {
            type: '',
            prodi: '',
            year: ''
        };
        
        function performSearch(page = 1) {
            const keyword = currentKeyword || document.getElementById('searchInput').value.trim();
            const type = document.getElementById('filterType').value;
            const prodi = document.getElementById('filterProdi').value;
            const year = document.getElementById('filterYear').value;
            
            if (keyword.length < 2 && !type && !prodi && !year) {
                $('#searchResults').html(`
                    <div class="alert alert-warning text-center">
                        Masukkan minimal 2 karakter atau pilih filter untuk pencarian
                    </div>
                `);
                $('#paginationContainer').hide();
                return;
            }
            
            // Show loading
            $('#searchResults').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Mencari data...</p>
                </div>
            `);
            
            // AJAX request
            $.ajax({
                url: 'ajax/search_proposal.php',
                type: 'GET',
                data: {
                    keyword: keyword,
                    type: type,
                    prodi: prodi,
                    year: year,
                    page: page
                },
                success: function(response) {
                    if (response.success) {
                        displaySearchResults(response.data, response.total, response.page, response.pages);
                    } else {
                        $('#searchResults').html(`
                            <div class="alert alert-danger text-center">
                                ${response.message}
                            </div>
                        `);
                        $('#paginationContainer').hide();
                    }
                },
                error: function() {
                    $('#searchResults').html(`
                        <div class="alert alert-danger text-center">
                            Terjadi kesalahan saat mencari
                        </div>
                    `);
                    $('#paginationContainer').hide();
                }
            });
        }
        
        function displaySearchResults(results, total, page, pages) {
            let html = '';
            
            if (results.length > 0) {
                html += `<div class="mb-3 text-muted">Menampilkan ${total} hasil</div>`;
                
                results.forEach(result => {
                    const statusClass = result.status == 'acc' ? 'status-acc' : 'status-pending';
                    const jenisBadge = result.jenis == 'proposal' ? 'badge bg-primary' : 'badge bg-success';
                    const typeClass = result.jenis == 'proposal' ? 'type-proposal' : 'type-skripsi';
                    
                    html += `
                    <div class="result-card">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="d-flex align-items-start mb-2">
                                    <span class="${jenisBadge} me-2">${result.jenis.toUpperCase()}</span>
                                    <span class="status-badge ${statusClass}">${result.status.toUpperCase()}</span>
                                </div>
                                <h5 class="mb-2">${escapeHtml(result.judul)}</h5>
                                <p class="mb-3">${escapeHtml(result.abstrak.substring(0, 200))}${result.abstrak.length > 200 ? '...' : ''}</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Mahasiswa:</strong> ${escapeHtml(result.nama_mahasiswa)}</p>
                                        <p class="mb-1"><strong>NIM:</strong> ${result.nim}</p>
                                        <p class="mb-1"><strong>Program Studi:</strong> ${escapeHtml(result.program_studi)}</p>
                                    </div>
                                    <div class="col-md-6">
                                        ${result.nama_dosen ? `<p class="mb-1"><strong>Dosen Pembimbing:</strong> ${escapeHtml(result.nama_dosen)}</p>` : ''}
                                        <p class="mb-1"><strong>Tanggal Upload:</strong> ${formatDate(result.tanggal_upload)}</p>
                                        ${result.tanggal_acc ? `<p class="mb-0"><strong>Tanggal ACC:</strong> ${formatDate(result.tanggal_acc)}</p>` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 text-end">
                                ${result.file_path ? `
                                <a href="<?php echo BASE_URL; ?>download.php?file=${encodeURIComponent(result.file_path)}&type=${result.jenis}" 
                                   class="btn btn-sm btn-outline-primary mb-2">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                                ` : ''}
                                <br>
                                <small class="text-muted">
                                    ${result.tanggal_acc ? `ACC: ${formatDate(result.tanggal_acc)}` : ''}
                                </small>
                            </div>
                        </div>
                    </div>
                    `;
                });
                
                // Update pagination
                currentPage = page;
                totalPages = pages;
                
                if (pages > 1) {
                    $('#paginationContainer').show();
                    updatePagination(page, pages);
                } else {
                    $('#paginationContainer').hide();
                }
            } else {
                html = `
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-search display-4 mb-3"></i>
                        <h5>Tidak Ditemukan</h5>
                        <p class="mb-0">Tidak ada proposal atau skripsi yang sesuai dengan kriteria pencarian</p>
                    </div>
                `;
                $('#paginationContainer').hide();
            }
            
            $('#searchResults').html(html);
        }
        
        function updatePagination(current, total) {
            let html = '';
            const maxVisible = 5;
            let startPage = Math.max(1, current - Math.floor(maxVisible / 2));
            let endPage = Math.min(total, startPage + maxVisible - 1);
            
            if (endPage - startPage + 1 < maxVisible) {
                startPage = Math.max(1, endPage - maxVisible + 1);
            }
            
            // Previous button
            html += `<li class="page-item ${current === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" onclick="changePage(${current - 1})">&laquo;</a>
                     </li>`;
            
            // First page
            if (startPage > 1) {
                html += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(1)">1</a></li>`;
                if (startPage > 2) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }
            
            // Page numbers
            for (let i = startPage; i <= endPage; i++) {
                html += `<li class="page-item ${i === current ? 'active' : ''}">
                            <a class="page-link" href="#" onclick="changePage(${i})">${i}</a>
                         </li>`;
            }
            
            // Last page
            if (endPage < total) {
                if (endPage < total - 1) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
                html += `<li class="page-item"><a class="page-link" href="#" onclick="changePage(${total})">${total}</a></li>`;
            }
            
            // Next button
            html += `<li class="page-item ${current === total ? 'disabled' : ''}">
                        <a class="page-link" href="#" onclick="changePage(${current + 1})">&raquo;</a>
                     </li>`;
            
            $('#searchPagination').html(html);
        }
        
        function changePage(page) {
            if (page >= 1 && page <= totalPages && page !== currentPage) {
                performSearch(page);
                // Scroll to results
                document.getElementById('searchResults').scrollIntoView({ behavior: 'smooth' });
            }
        }
        
        // Utility functions
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }
        
        // Event listeners
        $(document).ready(function() {
            // Search button
            $('#searchButton').click(() => performSearch());
            
            // Search input enter key
            $('#searchInput').keypress(function(e) {
                if (e.which === 13) {
                    performSearch();
                }
            });
            
            // Filter changes
            $('#filterType, #filterProdi, #filterYear').change(() => performSearch());
            
            // Auto-search with debounce
            let searchTimeout;
            $('#searchInput').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentKeyword = $(this).val().trim();
                    if (currentKeyword.length >= 2 || 
                        $('#filterType').val() || 
                        $('#filterProdi').val() || 
                        $('#filterYear').val()) {
                        performSearch();
                    }
                }, 500);
            });
            
            // Back to top button
            $(window).scroll(function() {
                if ($(this).scrollTop() > 300) {
                    $('#backToTop').fadeIn();
                } else {
                    $('#backToTop').fadeOut();
                }
            });
            
            $('#backToTop').click(function(e) {
                e.preventDefault();
                $('html, body').animate({ scrollTop: 0 }, 300);
            });
            
            // Smooth scroll for anchor links
            $('a[href^="#"]').on('click', function(e) {
                if (this.hash !== "") {
                    e.preventDefault();
                    const hash = this.hash;
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - 70
                    }, 800);
                }
            });
            
            // Load initial search if there are URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const searchParam = urlParams.get('search');
            if (searchParam) {
                $('#searchInput').val(searchParam);
                performSearch();
            }
        });
    </script>
</body>
</html>