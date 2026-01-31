# ITBI Monitoring - Proposal & Thesis Management System

Sistem manajemen proposal dan skripsi terintegrasi untuk ITBI dengan dashboard interaktif, notifikasi real-time, dan monitoring progress berbasis web.

## 📋 Daftar Isi
- [Fitur Utama](#fitur-utama)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Struktur Proyek](#struktur-proyek)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Database](#database)
- [API & AJAX](#api--ajax)
- [Panduan Mobile Responsive](#panduan-mobile-responsive)
- [Troubleshooting](#troubleshooting)
- [Support](#support)

---

## 🎯 Fitur Utama

### 1. **Multi-Role Dashboard**
- **Admin Panel:** Manajemen data mahasiswa, dosen, proposal, dan skripsi
- **Dosen Dashboard:** Monitor bimbingan mahasiswa, ACC proposal/skripsi, riwayat bimbingan
- **Mahasiswa Dashboard:** Upload proposal/skripsi, tracking status, catatan bimbingan, progress monitoring

### 2. **Sistem Notifikasi Real-time**
- Notifikasi dropdown dengan badge counter
- Auto-refresh setiap 30 detik
- Notifikasi pending bimbingan untuk dosen
- Status ACC dan revisi untuk mahasiswa
- Feedback monitoring untuk mahasiswa

### 3. **Manajemen Proposal & Skripsi**
- Upload dokumen proposal dan skripsi
- Status tracking (pending, ACC, revisi)
- Assignment dosen pembimbing
- Riwayat perubahan status

### 4. **Sistem Bimbingan**
- Pencatatan sesi bimbingan
- Progress tracking
- Feedback dari dosen
- Riwayat bimbingan detail

### 5. **Visualisasi Data**
- Chart.js untuk dashboard analytics
- Statistik proposal by program studi
- Timeline skripsi by tahun
- Status distribution charts
- Progress bimbingan visual

### 6. **Responsive Design**
- Mobile-first approach
- Hamburger menu untuk mobile
- Adaptive layout (desktop, tablet, mobile)
- Touch-friendly interface
- Auto-responsive pada resize

### 7. **Keamanan**
- Session-based authentication
- Role-based access control
- Password hashing
- CSRF protection (via session)
- SQL injection prevention (prepared statements)

---

## 💻 Persyaratan Sistem

### Minimum Requirements
- **Server:** Apache 2.4+ atau compatible web server
- **PHP:** 7.4 atau lebih tinggi
- **Database:** MySQL 5.7+ atau MariaDB 10.3+
- **RAM:** 512MB (development), 1GB (production)
- **Disk Space:** 500MB

### Recommended Requirements
- **PHP:** 8.0+
- **MySQL:** 8.0+
- **RAM:** 2GB+
- **SSD Storage:** 5GB+

### Browser Support
- Chrome/Chromium 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Android)

### Dependencies (Frontend)
- Bootstrap 5.3.0
- Bootstrap Icons 1.10.0
- Chart.js 3.x
- jQuery 3.6+

---

## 📦 Instalasi

### 1. Clone/Download Project
```bash
# Jika menggunakan git
git clone <repository-url> itbi-monitoring
cd itbi-monitoring

# Atau extract file ZIP ke folder
# C:\xampp\htdocs\itbi-monitoring
```

### 2. Setup Database

#### Option A: Import SQL File (Recommended)
```bash
# Buka phpMyAdmin atau terminal MySQL
mysql -u root -p

# Kemudian jalankan:
mysql> USE itbi_monitoring;
mysql> SOURCE itbi_monitoring.sql;
```

#### Option B: Manual Database Creation
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Create new database: `itbi_monitoring`
3. Import `itbi_monitoring.sql` dari folder project

### 3. Konfigurasi File

Edit file `config/config.php`:
```php
<?php
// Database Configuration
define('DB_HOST', 'localhost');      // Host MySQL
define('DB_USER', 'root');           // Username MySQL
define('DB_PASS', '');               // Password MySQL (default kosong untuk XAMPP)
define('DB_NAME', 'itbi_monitoring'); // Nama database

// Base URL
define('BASE_URL', 'http://localhost/itbi-monitoring/');

// Session timeout (dalam detik)
define('SESSION_TIMEOUT', 3600);

// Upload folder settings
define('UPLOAD_DIR', '/uploads/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
?>
```

### 4. Permissions Setup
```bash
# Linux/Mac
chmod -R 755 /path/to/itbi-monitoring
chmod -R 777 /path/to/itbi-monitoring/uploads

# Windows (gunakan File Properties atau terminal admin)
icacls "C:\xampp\htdocs\itbi-monitoring\uploads" /grant:r Everyone:(OI)(CI)F
```

### 5. Verify Installation
1. Akses http://localhost/itbi-monitoring/
2. Seharusnya redirect ke login page
3. Database connected (test dengan query di admin dashboard)

---

## ⚙️ Konfigurasi

### Database Configuration (`config/database.php`)
```php
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'itbi_monitoring';
    private $user = 'root';
    private $pass = '';
    private $conn;

    public function getConnection() {
        $this->conn = null;
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db_name . ';charset=utf8mb4';
        try {
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo 'Connection Error: ' . $e->getMessage();
        }
        return $this->conn;
    }
}
?>
```

### Session Configuration
```php
// Di config/config.php
session_start();
ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Set to 1 jika menggunakan HTTPS
ini_set('session.cookie_samesite', 'Strict');
```

### Upload Configuration
```php
// Allowed file types
$allowedTypes = ['pdf', 'doc', 'docx'];

// Max file size
$maxFileSize = 50 * 1024 * 1024; // 50MB

// Upload directory
$uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
```

---

## 📁 Struktur Proyek

```
itbi-monitoring/
├── ajax/                          # AJAX Endpoints
│   ├── check_notifications.php
│   ├── get_bimbingan_history.php
│   ├── get_charts.php
│   ├── get_dashboard_charts.php
│   ├── get_dashboard_stats.php
│   ├── get_dosen_dashboard.php
│   ├── get_dosen_notifications.php
│   ├── get_mahasiswa_dashboard.php
│   ├── get_mahasiswa_notifications.php
│   ├── get_mahasiswa_status.php
│   ├── get_recent_bimbingan.php
│   ├── pengajuan_bimbingan.php
│   ├── search_proposal.php
│   ├── terima_pengajuan.php
│   ├── tolak_pengajuan.php
│   ├── update_profile.php
│   ├── update_progress.php
│   ├── update_status.php
│   └── upload_profile_photo.php
│
├── assets/                        # Frontend Assets
│   ├── css/
│   │   ├── dashboard.css         # Main dashboard styles + responsive
│   │   └── style.css             # Additional styles
│   ├── images/                   # Static images
│   └── js/
│       ├── ajax.js               # AJAX utility functions
│       ├── charts.js             # Chart.js rendering logic
│       ├── dashboard.js          # Dashboard interactivity
│       ├── main.js               # Main application logic
│       ├── utils.js              # Utility functions
│       └── responsive.js         # Responsive menu & sidebar toggle
│
├── config/                        # Configuration Files
│   ├── config.php                # Main configuration
│   └── database.php              # Database connection class
│
├── controllers/                  # Business Logic
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── DosenController.php
│   ├── MahasiswaController.php
│   ├── PengajuanBimbinganController.php
│   └── ProfileController.php
│
├── includes/                     # Shared Components
│   ├── footer.php
│   ├── header.php
│   ├── navbar.php               # Top navigation bar
│   └── sidebar.php              # Side navigation (responsive)
│
├── models/                       # Database Models
│   ├── Database.php
│   ├── DosenModel.php
│   ├── MahasiswaModel.php
│   ├── ProposalModel.php
│   ├── StatistikModel.php
│   └── UserModel.php
│
├── uploads/                      # User-generated content
│   ├── profil/
│   │   ├── dosen/
│   │   └── mahasiswa/
│   ├── proposal/
│   └── skripsi/
│
├── views/                        # View Templates
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── detail_dosen.php
│   │   ├── detail_mahasiswa.php
│   │   ├── dosen.php
│   │   ├── mahasiswa.php
│   │   └── proposal.php
│   ├── auth/
│   │   └── login.php
│   ├── dosen/
│   │   ├── acc.php
│   │   ├── bimbingan.php
│   │   ├── dashboard.php
│   │   ├── detail_mahasiswa.php
│   │   ├── profil.php
│   │   └── riwayat.php
│   ├── mahasiswa/
│   │   ├── bimbingan.php
│   │   ├── dashboard.php
│   │   ├── detail_dosen.php
│   │   ├── profil.php
│   │   ├── status.php
│   │   └── upload.php
│   └── public/
│       ├── footer.php
│       ├── header.php
│       └── landing.php
│
├── index.php                     # Entry point
├── login.php                     # Login page
├── logout.php                    # Logout handler
├── itbi_monitoring.sql           # Database schema
├── README.md                     # This file
└── RESPONSIVE_DESIGN_IMPLEMENTATION.md  # Responsive design docs

```

---

## 🚀 Panduan Penggunaan

### Default Admin Login
```
Username/Email: admin@itbi.ac.id
Password: admin123
```

### Login Page
1. Akses http://localhost/itbi-monitoring/login.php
2. Masukkan username/email dan password
3. Klik "Masuk"

### Admin Dashboard
**Lokasi:** `/views/admin/dashboard.php`

**Fitur:**
- Statistik keseluruhan (proposal, skripsi, ACC, pending)
- Data mahasiswa management
- Data dosen management
- Proposal & skripsi management
- Export dashboard data (JSON)
- Real-time notifications

**Menu:**
- Dashboard → Ringkasan statistik
- Data Mahasiswa → CRUD mahasiswa
- Data Dosen → CRUD dosen
- Proposal & Skripsi → Status tracking

### Dosen Dashboard
**Lokasi:** `/views/dosen/dashboard.php`

**Fitur:**
- Statistik bimbingan (proposal dibimbing, skripsi dibimbing, ACC status)
- Charts: Status proposal, progress bimbingan
- Riwayat bimbingan terbaru
- ACC management
- Notifications bell

**Menu:**
- Dashboard → Ringkasan bimbingan
- Bimbingan → Manage bimbingan sessions
- ACC Proposal/Skripsi → Approve/reject
- Riwayat Bimbingan → Historical view
- Profil Saya → Edit profile & upload foto

### Mahasiswa Dashboard
**Lokasi:** `/views/mahasiswa/dashboard.php`

**Fitur:**
- Statistik progress (total proposal, skripsi, ACC, sesi bimbingan)
- Dokumen saya (upload, status, progress)
- Riwayat bimbingan
- Status & progress monitoring
- Profile management

**Menu:**
- Dashboard → Ringkasan progress
- Upload Proposal/Skripsi → Upload dokumen
- Status & Progress → Track status
- Catatan Bimbingan → View feedback
- Profil Saya → Edit profile

### Upload Dokumen (Mahasiswa)
1. Pergi ke "Upload Proposal/Skripsi"
2. Klik "Upload Baru"
3. Pilih tipe (Proposal/Skripsi)
4. Pilih program studi
5. Upload file (PDF, DOC, DOCX max 50MB)
6. Klik "Upload"

### Monitoring Progress
1. Pergi ke "Status & Progress"
2. Lihat status setiap dokumen
3. Lihat progress bar
4. Lihat catatan dari dosen pembimbing

---

## 🗄️ Database

### Schema Overview

#### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### Mahasiswa Table
```sql
CREATE TABLE mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    user_id INT,
    foto_profil VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### Dosen Table
```sql
CREATE TABLE dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    user_id INT,
    foto_profil VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### Proposal Skripsi Table
```sql
CREATE TABLE proposal_skripsi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nim VARCHAR(20) NOT NULL,
    judul VARCHAR(255) NOT NULL,
    jenis ENUM('proposal', 'skripsi') NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    status ENUM('pending', 'acc', 'revisi', 'ditolak') DEFAULT 'pending',
    nidn_pembimbing VARCHAR(20),
    file_path VARCHAR(255) NOT NULL,
    tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_acc TIMESTAMP NULL,
    catatan_admin TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim),
    FOREIGN KEY (nidn_pembimbing) REFERENCES dosen(nidn)
);
```

#### Bimbingan Table
```sql
CREATE TABLE bimbingan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proposal_id INT NOT NULL,
    nidn_dosen VARCHAR(20) NOT NULL,
    nim_mahasiswa VARCHAR(20) NOT NULL,
    tanggal_bimbingan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT,
    progress INT DEFAULT 0,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proposal_id) REFERENCES proposal_skripsi(id),
    FOREIGN KEY (nidn_dosen) REFERENCES dosen(nidn),
    FOREIGN KEY (nim_mahasiswa) REFERENCES mahasiswa(nim)
);
```

### Database Relationships
```
users (1) ← → (N) mahasiswa
users (1) ← → (N) dosen
mahasiswa (1) ← → (N) proposal_skripsi
dosen (1) ← → (N) proposal_skripsi
proposal_skripsi (1) ← → (N) bimbingan
dosen (1) ← → (N) bimbingan
mahasiswa (1) ← → (N) bimbingan
```

---

## 🔌 API & AJAX

### Chart & Dashboard Endpoints

#### GET `/ajax/get_charts.php`
**Description:** Fetch chart data based on user role

**Parameters:**
- `role`: admin | dosen | mahasiswa
- `nidn` (optional): For dosen role

**Response (JSON):**
```json
{
    "status": "success",
    "proposal_by_prodi": [
        {"prodi": "Informatika", "count": 10},
        {"prodi": "Sistem Informasi", "count": 8}
    ],
    "skripsi_by_year": {
        "2024": 5,
        "2025": 8,
        "2026": 12
    },
    "status_acc": {
        "acc": 15,
        "pending": 8,
        "revisi": 3
    }
}
```

#### GET `/ajax/get_dashboard_stats.php`
**Description:** Get dashboard statistics

**Response (JSON):**
```json
{
    "total_proposal": 25,
    "total_skripsi": 20,
    "total_acc": 15,
    "total_pending": 10,
    "data_mahasiswa": 30,
    "data_dosen": 15
}
```

#### GET `/ajax/get_dosen_notifications.php`
**Description:** Get dosen notifications

**Parameters:**
- `nidn`: Dosen NIDN

**Response (JSON):**
```json
{
    "pending_bimbingan": 5,
    "pending_acc": 3,
    "total": 8
}
```

#### GET `/ajax/get_mahasiswa_notifications.php`
**Description:** Get mahasiswa notifications

**Parameters:**
- `nim`: Mahasiswa NIM

**Response (JSON):**
```json
{
    "acc_status": 2,
    "pending_revisi": 1,
    "bimbingan_feedback": 3,
    "total": 6
}
```

#### GET `/ajax/get_recent_bimbingan.php`
**Description:** Get recent bimbingan records

**Parameters:**
- `nidn`: Dosen NIDN
- `limit`: Number of records (default: 5)

**Response (HTML):**
Table rows with bimbingan data

### Upload & Status Endpoints

#### POST `/ajax/upload_profile_photo.php`
**Description:** Upload profile photo

**Parameters:**
- `file`: Image file (JPG, PNG, max 2MB)
- `role`: Role type (dosen/mahasiswa)

**Response (JSON):**
```json
{
    "status": "success",
    "message": "Foto profil berhasil diupload",
    "file_path": "/uploads/profil/mahasiswa/nim123.jpg"
}
```

#### POST `/ajax/update_status.php`
**Description:** Update proposal/skripsi status

**Parameters:**
- `id`: Proposal ID
- `status`: New status (acc/revisi/ditolak)
- `catatan`: Notes

**Response (JSON):**
```json
{
    "status": "success",
    "message": "Status berhasil diperbarui"
}
```

#### POST `/ajax/update_progress.php`
**Description:** Update bimbingan progress

**Parameters:**
- `bimbingan_id`: Bimbingan record ID
- `progress`: Progress percentage (0-100)
- `catatan`: Notes

**Response (JSON):**
```json
{
    "status": "success",
    "progress": 75
}
```

---

## 📱 Panduan Mobile Responsive

### Breakpoints
- **Desktop:** > 992px (full sidebar, all features)
- **Tablet:** 768px - 992px (hamburger menu, overlaid sidebar)
- **Mobile:** 576px - 768px (full responsive layout)
- **Small Mobile:** < 576px (ultra-compact design)

### Mobile Features

#### Hamburger Menu
- Click button to toggle sidebar
- Click overlay to close
- Click menu item to auto-close
- Press ESC to close

#### Responsive Behavior
- Sidebar slides in from left on mobile
- Semi-transparent overlay prevents page interaction
- Auto-closes on link click
- Auto-closes on window resize to desktop size

#### Touch-Friendly Design
- Minimum 44x44px tap targets
- Proper spacing between interactive elements
- Large font sizes for readability
- Pinch-to-zoom support

### Testing Mobile
```bash
# Open DevTools in browser
# Press F12 or Ctrl+Shift+I

# Toggle device toolbar
# Press Ctrl+Shift+M

# Test responsive sizes:
# - iPhone SE (375x667)
# - iPhone 14 (390x844)
# - iPad (768x1024)
# - Android (412x915)
```

### CSS Responsive Rules
Location: `assets/css/dashboard.css`

```css
/* Desktop */
.sidebar { width: 250px; position: fixed; }
.main-content { margin-left: 250px; }

/* Tablet */
@media (max-width: 992px) {
    .sidebar-toggle { display: block; } /* Show hamburger */
}

/* Mobile */
@media (max-width: 768px) {
    .sidebar { left: -250px; } /* Hidden by default */
    .sidebar.show { left: 0; } /* Shown when toggled */
    .main-content { margin-left: 0; }
}

/* Small Mobile */
@media (max-width: 576px) {
    .sidebar-item span { display: none; } /* Icon only */
    .table { font-size: 0.75rem; }
    .card { margin-bottom: 0.5rem; }
}
```

---

## 🔧 Troubleshooting

### Database Connection Issues

**Problem:** "Connection Error: SQLSTATE[HY000]"

**Solution:**
1. Check MySQL service is running
2. Verify database credentials in `config/config.php`
3. Check database name exists
4. Verify user has database permissions

```bash
# Test MySQL connection
mysql -u root -p -h localhost
mysql> USE itbi_monitoring;
mysql> SHOW TABLES;
```

### Login Not Working

**Problem:** Login page redirects or shows error

**Solution:**
1. Check session is enabled in PHP
2. Verify `config/config.php` BASE_URL is correct
3. Check upload folder permissions
4. Verify user exists in database

```sql
SELECT * FROM users WHERE email = 'admin@itbi.ac.id';
```

### Charts Not Displaying

**Problem:** Chart.js charts not rendering

**Solution:**
1. Open browser DevTools (F12)
2. Check Console for JavaScript errors
3. Verify chart data is loading in Network tab
4. Check canvas element has proper container with height
5. Clear browser cache (Ctrl+Shift+Delete)

```javascript
// Check in browser console
console.log('Charts loaded:', typeof Chart);
```

### Responsive Menu Not Working

**Problem:** Hamburger menu doesn't toggle sidebar

**Solution:**
1. Check `responsive.js` is loaded
2. Open DevTools Console
3. Should see: "✓ Responsive sidebar functionality loaded"
4. Check sidebar has `id="sidebar"`
5. Check button has `id="sidebarToggle"`

```javascript
// Test in console
document.getElementById('sidebar').classList.toggle('show');
```

### Upload Failures

**Problem:** File upload returns error

**Solution:**
1. Check upload folder permissions (777)
2. Verify file size < 50MB
3. Check file type is allowed
4. Check disk space available

```bash
# Linux/Mac - Set permissions
chmod -R 777 uploads/

# Check disk space
df -h

# Check folder ownership
ls -la uploads/
```

### Session Timeout

**Problem:** Get logged out unexpectedly

**Solution:**
1. Check session timeout setting in `config/config.php`
2. Increase `SESSION_TIMEOUT` if needed
3. Check browser cookie settings
4. Try incognito/private mode

```php
// In config/config.php
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
```

### Performance Issues

**Problem:** Dashboard slow, charts take time to load

**Solution:**
1. Check database indexes
2. Optimize queries in controllers
3. Enable gzip compression in Apache
4. Minify CSS/JS files
5. Use caching for chart data

```apache
# .htaccess - Enable compression
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/plain
  AddOutputFilterByType DEFLATE text/html
  AddOutputFilterByType DEFLATE text/xml
  AddOutputFilterByType DEFLATE text/css
  AddOutputFilterByType DEFLATE application/xml
  AddOutputFilterByType DEFLATE application/javascript
</IfModule>
```

### CORS Issues with AJAX

**Problem:** AJAX calls return CORS error

**Solution:**
1. Ensure AJAX uses relative paths or full domain
2. Add proper headers in AJAX endpoints
3. Check BASE_URL is set correctly

```php
// In AJAX files
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
```

---

## 👥 User Roles & Permissions

### Admin Role
- ✅ Access admin dashboard
- ✅ Manage mahasiswa (CRUD)
- ✅ Manage dosen (CRUD)
- ✅ View all proposals/skripsi
- ✅ Manage all statuses
- ✅ View system statistics
- ✅ Export data

### Dosen Role
- ✅ Access dosen dashboard
- ✅ View assigned mahasiswa
- ✅ Monitor bimbingan
- ✅ ACC/reject proposals
- ✅ Update progress
- ✅ View notifications
- ✅ Edit own profile

### Mahasiswa Role
- ✅ Access mahasiswa dashboard
- ✅ Upload proposal/skripsi
- ✅ View own documents status
- ✅ Track progress
- ✅ View bimbingan notes
- ✅ View notifications
- ✅ Edit own profile

---

## 📊 Database Maintenance

### Backup Database
```bash
# Command line backup
mysqldump -u root -p itbi_monitoring > backup_itbi_monitoring_$(date +%Y%m%d).sql

# Restore from backup
mysql -u root -p itbi_monitoring < backup_itbi_monitoring_20240131.sql
```

### Common Queries

**Get all pending proposals:**
```sql
SELECT * FROM proposal_skripsi 
WHERE status = 'pending' 
ORDER BY tanggal_upload DESC;
```

**Get bimbingan per dosen:**
```sql
SELECT d.nama, COUNT(b.id) as total_bimbingan
FROM dosen d
LEFT JOIN bimbingan b ON d.nidn = b.nidn_dosen
GROUP BY d.nidn;
```

**Get mahasiswa progress:**
```sql
SELECT m.nim, m.nama, 
       COUNT(CASE WHEN ps.status='acc' THEN 1 END) as acc_count,
       COUNT(CASE WHEN ps.status='pending' THEN 1 END) as pending_count
FROM mahasiswa m
LEFT JOIN proposal_skripsi ps ON m.nim = ps.nim
GROUP BY m.nim;
```

---

## 🔐 Security Best Practices

### Password Security
1. All passwords hashed with bcrypt/password_hash()
2. Minimum 8 characters recommended
3. Strong passwords: mix uppercase, lowercase, numbers, symbols

### Session Security
1. Session cookies are HTTP-only
2. HTTPS recommended for production
3. Session timeout set to 1 hour
4. Session regeneration on login

### SQL Injection Prevention
1. All queries use prepared statements (PDO)
2. Never concatenate user input into SQL
3. Use parameterized queries with `?` or named parameters

### File Upload Security
1. Validate file type (whitelist only PDF, DOC, DOCX)
2. Check file size (max 50MB)
3. Store files outside webroot if possible
4. Sanitize filenames
5. Use randomized filenames

### CSRF Protection
1. Session-based validation
2. Use token validation for form submissions
3. Verify referer header

---

## 🚀 Deployment

### Production Deployment Checklist

- [ ] Update `config/config.php` with production database credentials
- [ ] Set `BASE_URL` to production domain
- [ ] Set `SESSION_TIMEOUT` appropriately
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set proper file permissions (755 for folders, 644 for files)
- [ ] Disable debug mode (if enabled)
- [ ] Setup automated backups
- [ ] Enable error logging
- [ ] Setup monitoring/alerts
- [ ] Test all functionality
- [ ] Setup email notifications
- [ ] Create admin user for production

### XAMPP Configuration (Development)
```apache
# In httpd.conf or .htaccess
RewriteEngine On
RewriteBase /itbi-monitoring/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [QSA,L]
```

---

## 📞 Support

### Getting Help

1. **Check Documentation**
   - Read this README first
   - Check RESPONSIVE_DESIGN_IMPLEMENTATION.md

2. **Enable Debug Mode**
   ```php
   // In config/config.php
   define('DEBUG', true); // Shows errors
   ```

3. **Check Logs**
   - Browser Console (F12)
   - PHP Error Log
   - MySQL Error Log

4. **Common Issues**
   - Check TROUBLESHOOTING section above
   - Verify all config files
   - Test database connection

### Contact Information
- **Support Email:** support@itbi.ac.id
- **Documentation:** See included MD files
- **Issue Tracking:** Report issues with:
  - Screenshot/error message
  - Steps to reproduce
  - Browser/system info
  - Database status

---

## 📝 License

Project ITBI Monitoring © 2024-2026. All rights reserved.

---

## 🔄 Version History

### v1.0.0 (Current)
- ✅ Multi-role dashboard system
- ✅ Proposal & skripsi management
- ✅ Bimbingan monitoring
- ✅ Real-time notifications
- ✅ Responsive mobile design
- ✅ Chart.js analytics
- ✅ User profile management
- ✅ Document upload system

---

## 🎓 Documentation References

### Included Files
- `RESPONSIVE_DESIGN_IMPLEMENTATION.md` - Mobile responsive details
- `itbi_monitoring.sql` - Database schema
- `config/config.php` - Configuration guide
- `README.md` - This file

### External References
- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.3/)
- [Chart.js Docs](https://www.chartjs.org/)
- [PDO Documentation](https://www.php.net/manual/en/book.pdo.php)
- [jQuery Documentation](https://api.jquery.com/)

---

**Last Updated:** January 31, 2026  
**Maintained By:** ITBI Development Team  
**Status:** Active & Maintained  

Untuk pertanyaan atau saran, silakan hubungi tim support.
