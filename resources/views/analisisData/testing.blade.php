<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Apriori - Sistem Material</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #f8f9fa;
            --dark: #343a40;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .main-container {
            display: none;
            flex: 1;
        }

        .sidebar {
            background-color: var(--secondary);
            color: white;
            height: 100vh;
            position: fixed;
            width: 250px;
            padding-top: 20px;
            transition: all 0.3s;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
        }

        .navbar {
            background-color: var(--primary);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            border: none;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #eee;
            font-weight: 600;
            padding: 15px 20px;
        }

        .stat-card {
            text-align: center;
            padding: 20px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .table-container {
            overflow-x: auto;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }

        .progress-container {
            margin: 30px 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .material-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .highlight-row {
            background-color: #fffde7 !important;
        }

        .rule-badge {
            background-color: #eaf7fd;
            color: var(--primary);
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                overflow: hidden;
            }

            .sidebar .nav-link span {
                display: none;
            }

            .sidebar .logo-text {
                display: none;
            }

            .content {
                margin-left: 70px;
                width: calc(100% - 70px);
            }
        }

        .logo-container {
            text-align: center;
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .logo {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 5px;
            margin: 5px 10px;
            transition: all 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        footer {
            background-color: var(--secondary);
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: auto;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 5px;
            background-color: var(--success);
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            display: none;
        }

        .notification.error {
            background-color: var(--danger);
        }
    </style>
</head>
<body>
    <!-- Login Screen -->
    <div id="authScreen" class="auth-container">
        <div class="text-center mb-4">
            <div class="logo-container">
                <i class="fas fa-boxes fa-3x text-primary mb-3"></i>
                <h2 class="mb-0">Material Analyzer</h2>
                <p class="text-muted">Analisis Pola Pemakaian Material</p>
            </div>
        </div>

        <form id="loginForm">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" placeholder="Masukkan password" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Login</button>
            </div>
        </form>

        <div class="mt-4 text-center">
            <p class="text-muted">Demo login: admin / admin123</p>
        </div>
    </div>

    <!-- Main Application -->
    <div id="mainApp" class="main-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-boxes"></i>
                </div>
                <h3 class="logo-text">Material Analyzer</h3>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-file-import"></i>
                        <span>Input Data</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-chart-bar"></i>
                        <span>Analisis</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-history"></i>
                        <span>Riwayat</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-cog"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link" href="#" id="logoutBtn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 rounded">
                <div class="container-fluid">
                    <button class="btn btn-sm btn-outline-secondary" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="d-flex align-items-center">
                        <span class="me-3">Halo, <strong id="currentUser">Admin</strong></span>
                        <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Dashboard Stats -->
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-body stat-card">
                        <div class="material-icon">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="stat-value" id="statTransactions">0</div>
                        <div class="stat-label">Total Transaksi</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body stat-card">
                        <div class="material-icon">
                            <i class="fas fa-cubes"></i>
                        </div>
                        <div class="stat-value" id="statMaterials">0</div>
                        <div class="stat-label">Material Unik</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body stat-card">
                        <div class="material-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-value" id="statItemsets">0</div>
                        <div class="stat-label">Itemset Frequen</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body stat-card">
                        <div class="material-icon">
                            <i class="fas fa-link"></i>
                        </div>
                        <div class="stat-value" id="statRules">0</div>
                        <div class="stat-label">Aturan Asosiasi</div>
                    </div>
                </div>
            </div>

            <!-- Input Section -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Input Data Transaksi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Upload File Excel</label>
                                <input type="file" class="form-control" id="fileInput" accept=".xlsx,.xls">
                                <div class="form-text">
                                    Format file harus Excel dengan kolom: Transaksi_Id, Tanggal, Tujuan, Material, Nama_Material
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Minimum Support (0.01-1.0)</label>
                                <input type="number" class="form-control" id="minSupport" min="0.01" max="1" step="0.01" value="0.1">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Minimum Confidence (0.01-1.0)</label>
                                <input type="number" class="form-control" id="minConfidence" min="0.01" max="1" step="0.01" value="0.7">
                            </div>

                            <button class="btn btn-primary" id="analyzeBtn">
                                <i class="fas fa-play me-2"></i>Mulai Analisis
                            </button>

                            <button class="btn btn-outline-secondary ms-2" id="saveBtn">
                                <i class="fas fa-save me-2"></i>Simpan Hasil
                            </button>
                        </div>

                        <div class="col-md-6">
                            <div class="progress-container">
                                <p>Proses analisis: <span id="progressText">0%</span></p>
                                <div class="progress" style="height: 12px;">
                                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%;"></div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Informasi Analisis</h6>
                                <p class="mb-0">
                                    Algoritma Apriori akan menganalisis pola pemakaian material berdasarkan data transaksi.
                                    Hasil analisis berupa frequent itemsets dan association rules akan ditampilkan di bawah.
                                </p>
                            </div>

                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle me-2"></i>Perhatian</h6>
                                <p class="mb-0">
                                    Proses analisis mungkin memakan waktu untuk dataset yang besar.
                                    Pastikan file Excel sesuai format sebelum mengupload.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Section -->
            <div id="results" style="display: none;">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Frequent Itemsets</h5>
                                <div class="badge bg-primary">Hasil Analisis</div>
                            </div>
                            <div class="card-body">
                                <div class="table-container">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Itemset</th>
                                                <th>Support</th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemsetsBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Ringkasan Analisis</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Jumlah Transaksi
                                        <span class="badge bg-primary rounded-pill" id="summaryTransactions">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Jumlah Material
                                        <span class="badge bg-primary rounded-pill" id="summaryMaterials">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Minimum Support
                                        <span class="badge bg-primary rounded-pill" id="summarySupport">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Minimum Confidence
                                        <span class="badge bg-primary rounded-pill" id="summaryConfidence">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Itemset Frequen
                                        <span class="badge bg-primary rounded-pill" id="summaryItemsets">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Aturan Asosiasi
                                        <span class="badge bg-primary rounded-pill" id="summaryRules">0</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Association Rules</h5>
                        <div class="badge bg-success">Rekomendasi</div>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Rule</th>
                                        <th>Support</th>
                                        <th>Confidence</th>
                                        <th>Lift</th>
                                    </tr>
                                </thead>
                                <tbody id="rulesBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="mb-0">©️ 2023 Material Analyzer | Sistem Analisis Pola Pemakaian Material</p>
        </div>
    </footer>

    <!-- Notification -->
    <div class="notification" id="notification">
        <span id="notificationText">Operasi berhasil diselesaikan!</span>
    </div>

    <script>
        // Database setup
        let db;
        const DB_NAME = "AprioriDB";
        const DB_VERSION = 1;
        const STORE_TRANSACTIONS = "transactions";
        const STORE_RESULTS = "results";
        const STORE_USERS = "users";

        // Initialize database
        function initDatabase() {
            const request = indexedDB.open(DB_NAME, DB_VERSION);

            request.onerror = function(event) {
                showNotification("Database error: " + event.target.errorCode, true);
            };

            request.onsuccess = function(event) {
                db = event.target.result;
                // Check if we have demo user
                checkDemoUser();
            };

            request.onupgradeneeded = function(event) {
                const db = event.target.result;

                // Create object stores
                if (!db.objectStoreNames.contains(STORE_TRANSACTIONS)) {
                    const transactionStore = db.createObjectStore(STORE_TRANSACTIONS, { keyPath: "id", autoIncrement: true });
                    transactionStore.createIndex("timestamp", "timestamp", { unique: false });
                }

                if (!db.objectStoreNames.contains(STORE_RESULTS)) {
                    const resultStore = db.createObjectStore(STORE_RESULTS, { keyPath: "id", autoIncrement: true });
                    resultStore.createIndex("timestamp", "timestamp", { unique: false });
                }

                if (!db.objectStoreNames.contains(STORE_USERS)) {
                    const userStore = db.createObjectStore(STORE_USERS, { keyPath: "id", autoIncrement: true });
                    userStore.createIndex("username", "username", { unique: true });
                }
            };
        }

        // Check and create demo user
        function checkDemoUser() {
            const transaction = db.transaction([STORE_USERS], "readwrite");
            const store = transaction.objectStore(STORE_USERS);
            const index = store.index("username");
            const request = index.get("admin");

            request.onsuccess = function(event) {
                const user = event.target.result;
                if (!user) {
                    // Create demo user
                    const addRequest = store.add({
                        username: "admin",
                        password: "admin123",
                        name: "Administrator"
                    });

                    addRequest.onsuccess = function() {
                        console.log("Demo user created");
                    };
                }
            };
        }

        // Show notification
        function showNotification(message, isError = false) {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');

            notificationText.textContent = message;
            notification.className = isError ? 'notification error' : 'notification';
            notification.style.display = 'block';

            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }

        // Login functionality
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            if (!db) {
                showNotification("Database belum siap. Silakan coba lagi.", true);
                return;
            }

            const transaction = db.transaction([STORE_USERS], "readonly");
            const store = transaction.objectStore(STORE_USERS);
            const index = store.index("username");
            const request = index.get(username);

            request.onsuccess = function(event) {
                const user = event.target.result;
                if (user && user.password === password) {
                    // Login successful
                    document.getElementById('authScreen').style.display = 'none';
                    document.getElementById('mainApp').style.display = 'flex';
                    document.getElementById('currentUser').textContent = user.name;
                    showNotification(`Selamat datang, ${user.name}!`);
                } else {
                    showNotification("Username atau password salah", true);
                }
            };

            request.onerror = function() {
                showNotification("Terjadi kesalahan saat login", true);
            };
        });

        // Logout functionality
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('authScreen').style.display = 'block';
            document.getElementById('mainApp').style.display = 'none';
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
            showNotification("Anda berhasil logout");
        });

        // Sidebar toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            const content = document.querySelector('.content');

            if (sidebar.style.width === '70px' || sidebar.style.width === '') {
                sidebar.style.width = '250px';
                content.style.marginLeft = '250px';
                content.style.width = 'calc(100% - 250px)';

                // Show text
                document.querySelectorAll('.nav-link span').forEach(el => {
                    el.style.display = 'inline';
                });
                document.querySelector('.logo-text').style.display = 'block';
            } else {
                sidebar.style.width = '70px';
                content.style.marginLeft = '70px';
                content.style.width = 'calc(100% - 70px)';

                // Hide text
                document.querySelectorAll('.nav-link span').forEach(el => {
                    el.style.display = 'none';
                });
                document.querySelector('.logo-text').style.display = 'none';
            }
        });

        // Initialize the app
        document.addEventListener('DOMContentLoaded', function() {
            initDatabase();
        });

        // Apriori Algorithm Functions
        document.getElementById('analyzeBtn').addEventListener('click', analyzeData);
        document.getElementById('saveBtn').addEventListener('click', saveResults);

        function analyzeData() {
            const fileInput = document.getElementById('fileInput');
            const minSupport = parseFloat(document.getElementById('minSupport').value);
            const minConfidence = parseFloat(document.getElementById('minConfidence').value);

            if (!fileInput.files.length) {
                showNotification('Silakan pilih file Excel terlebih dahulu', true);
                return;
            }

            // Show progress bar
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            progressBar.style.width = '0%';
            progressText.textContent = '0%';

            const file = fileInput.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                try {
                    updateProgress(10, '10% - Membaca file Excel...');

                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    const jsonData = XLSX.utils.sheet_to_json(firstSheet);

                    updateProgress(30, '30% - Memproses data transaksi...');

                    // Preprocessing data
                    const transactions = preprocessData(jsonData);

                    if (transactions.length === 0) {
                        showNotification('Tidak ada transaksi yang valid', true);
                        return;
                    }

                    updateProgress(50, '50% - Menjalankan algoritma Apriori...');

                    // Jalankan Apriori
                    const { frequentItemsets, rules } = runApriori(transactions, minSupport, minConfidence);

                    updateProgress(80, '80% - Menyiapkan hasil...');

                    // Tampilkan hasil
                    displayResults(transactions, frequentItemsets, rules, minSupport, minConfidence);

                    updateProgress(100, '100% - Analisis selesai!');

                    // Save to history
                    saveToHistory(transactions, frequentItemsets, rules, minSupport, minConfidence);

                } catch (error) {
                    showNotification('Error: ' + error.message, true);
                }
            };

            reader.readAsArrayBuffer(file);
        }

        function updateProgress(percent, message) {
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');

            progressBar.style.width = percent + '%';
            progressText.textContent = message;
        }

        function preprocessData(jsonData) {
            // Validasi kolom
            const requiredColumns = ['Transaksi_Id','Tanggal','Tujuan','Material', 'Nama_Material'];
            if (jsonData.length === 0) return [];

            const firstRow = jsonData[0];
            for (const col of requiredColumns) {
                if (!(col in firstRow)) {
                    throw new Error(`Kolom '${col}' tidak ditemukan dalam file Excel`);
                }
            }

            // Group by Transaksi_Id
            const transactionsMap = {};

            jsonData.forEach(row => {
                const transactionId = row['Transaksi_Id'];
                const materialName = row['Nama_Material'];

                if (!transactionsMap[transactionId]) {
                    transactionsMap[transactionId] = new Set();
                }

                if (materialName) {
                    transactionsMap[transactionId].add(materialName);
                }
            });

            // Konversi ke array dan filter transaksi dengan minimal 2 item
            return Object.values(transactionsMap)
                .filter(items => items.size >= 2)
                .map(items => Array.from(items));
        }

        function runApriori(transactions, minSupport, minConfidence) {
            // Langkah 1: Hitung support untuk itemset tunggal (L1)
            const itemCounts = {};
            transactions.forEach(transaction => {
                transaction.forEach(item => {
                    if (!itemCounts[item]) {
                        itemCounts[item] = 0;
                    }
                    itemCounts[item]++;
                });
            });

            // Langkah 2: Generate frequent itemsets level 1 (L1)
            let frequentItemsets = [];
            const singleItems = Object.keys(itemCounts)
                .filter(item => (itemCounts[item] / transactions.length) >= minSupport)
                .map(item => ({
                    itemset: [item],
                    support: itemCounts[item] / transactions.length
                }));

            frequentItemsets.push(...singleItems);

            // Langkah 3: Generate itemset dengan ukuran lebih besar (L2, L3, ...)
            let k = 2;
            let previousItemsets = singleItems.map(i => i.itemset);

            while (previousItemsets.length > 0) {
                // Bangkitkan kandidat itemset
                const candidateItemsets = generateCandidates(previousItemsets, k);

                // Hitung frekuensi itemset kandidat
                const itemsetCounts = {};
                candidateItemsets.forEach(itemset => {
                    const key = itemset.join(',');
                    itemsetCounts[key] = 0;

                    transactions.forEach(transaction => {
                        if (itemset.every(item => transaction.includes(item))) {
                            itemsetCounts[key]++;
                        }
                    });
                });

                // Filter berdasarkan minimum support
                const currentFrequentItemsets = [];

                candidateItemsets.forEach(itemset => {
                    const key = itemset.join(',');
                    const support = itemsetCounts[key] / transactions.length;

                    if (support >= minSupport) {
                        currentFrequentItemsets.push({
                            itemset: [...itemset],
                            support: support
                        });
                    }
                });

                if (currentFrequentItemsets.length === 0) break;

                frequentItemsets.push(...currentFrequentItemsets);
                previousItemsets = currentFrequentItemsets.map(i => i.itemset);
                k++;
            }

            // Langkah 4: Generate association rules
            const rules = generateRules(frequentItemsets, minConfidence);

            return { frequentItemsets, rules };
        }

        function generateCandidates(previousItemsets, k) {
            const candidates = [];
            const n = previousItemsets.length;

            for (let i = 0; i < n; i++) {
                for (let j = i + 1; j < n; j++) {
                    const itemset1 = previousItemsets[i];
                    const itemset2 = previousItemsets[j];

                    // Gabungkan jika (k-2) item pertama sama
                    if (k === 2 || arraysEqual(itemset1.slice(0, k-2), itemset2.slice(0, k-2))) {
                        const newCandidate = [...new Set([...itemset1, ...itemset2])].sort();
                        if (newCandidate.length === k) {
                            // Pruning: Pastikan semua subset ada di previousItemsets
                            let allSubsetsExist = true;
                            for (let i = 0; i < newCandidate.length; i++) {
                                const subset = newCandidate.filter((_, index) => index !== i);
                                if (!previousItemsets.some(itemset => arraysEqual(itemset, subset))) {
                                    allSubsetsExist = false;
                                    break;
                                }
                            }

                            if (allSubsetsExist) {
                                candidates.push(newCandidate);
                            }
                        }
                    }
                }
            }

            return candidates;
        }

        function generateRules(frequentItemsets, minConfidence) {
            const rules = [];

            frequentItemsets.forEach(itemsetData => {
                const itemset = itemsetData.itemset;
                const support = itemsetData.support;

                if (itemset.length > 1) {
                    // Generate semua subset non-empty
                    for (let i = 1; i < itemset.length; i++) {
                        const antecedents = getSubsets(itemset, i);

                        antecedents.forEach(antecedent => {
                            const consequent = itemset.filter(item => !antecedent.includes(item));

                            // Cari support antecedent
                            const antecedentData = frequentItemsets.find(
                                fi => arraysEqual(fi.itemset, antecedent)
                            );

                            if (antecedentData) {
                                const confidence = support / antecedentData.support;
                                const consequentData = frequentItemsets.find(
                                    fi => arraysEqual(fi.itemset, consequent)
                                );
                                const lift = consequentData ? confidence / consequentData.support : 0;

                                if (confidence >= minConfidence) {
                                    rules.push({
                                        antecedent: [...antecedent],
                                        consequent: [...consequent],
                                        support,
                                        confidence,
                                        lift
                                    });
                                }
                            }
                        });
                    }
                }
            });

            // Urutkan berdasarkan confidence tertinggi
            return rules.sort((a, b) => b.confidence - a.confidence);
        }

        function getSubsets(itemset, size) {
            if (size === 0) return [[]];
            if (size === itemset.length) return [itemset];

            const result = [];
            const first = itemset[0];
            const rest = itemset.slice(1);

            // Subset yang termasuk first
            getSubsets(rest, size - 1).forEach(subset => {
                result.push([first, ...subset]);
            });

            // Subset yang tidak termasuk first
            getSubsets(rest, size).forEach(subset => {
                result.push(subset);
            });

            return result;
        }

        function arraysEqual(a, b) {
            if (a === b) return true;
            if (a == null || b == null) return false;
            if (a.length !== b.length) return false;

            for (let i = 0; i < a.length; i++) {
                if (a[i] !== b[i]) return false;
            }

            return true;
        }

        function displayResults(transactions, frequentItemsets, rules, minSupport, minConfidence) {
            const resultsDiv = document.getElementById('results');
            const uniqueMaterials = new Set();

            // Hitung material unik
            frequentItemsets.forEach(itemset => {
                itemset.itemset.forEach(item => uniqueMaterials.add(item));
            });

            // Update ringkasan
            document.getElementById('statTransactions').textContent = transactions.length;
            document.getElementById('statMaterials').textContent = uniqueMaterials.size;
            document.getElementById('statItemsets').textContent = frequentItemsets.length;
            document.getElementById('statRules').textContent = rules.length;

            document.getElementById('summaryTransactions').textContent = transactions.length;
            document.getElementById('summaryMaterials').textContent = uniqueMaterials.size;
            document.getElementById('summarySupport').textContent = minSupport;
            document.getElementById('summaryConfidence').textContent = minConfidence;
            document.getElementById('summaryItemsets').textContent = frequentItemsets.length;
            document.getElementById('summaryRules').textContent = rules.length;

            // Tampilkan frequent itemsets
            const itemsetsBody = document.getElementById('itemsetsBody');
            itemsetsBody.innerHTML = '';
            frequentItemsets.forEach((itemset, index) => {
                const row = document.createElement('tr');
                if (itemset.itemset.length > 1) {
                    row.classList.add('highlight-row');
                }
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${itemset.itemset.join(", ")}</td>
                    <td>${itemset.support.toFixed(3)}</td>
                `;
                itemsetsBody.appendChild(row);
            });

            // Tampilkan association rules
            const rulesBody = document.getElementById('rulesBody');
            rulesBody.innerHTML = '';
            rules.forEach((rule, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>
                        <div class="rule-badge">${rule.antecedent.join(", ")}</div>
                        <i class="fas fa-arrow-right mx-2 text-muted"></i>
                        <div class="rule-badge">${rule.consequent.join(", ")}</div>
                    </td>
                    <td>${rule.support.toFixed(3)}</td>
                    <td>${rule.confidence.toFixed(3)}</td>
                    <td>${rule.lift.toFixed(3)}</td>
                `;
                rulesBody.appendChild(row);
            });

            resultsDiv.style.display = 'block';
        }

        function saveToHistory(transactions, frequentItemsets, rules, minSupport, minConfidence) {
            if (!db) return;

            const transaction = db.transaction([STORE_RESULTS], "readwrite");
            const store = transaction.objectStore(STORE_RESULTS);

            const resultData = {
                timestamp: new Date(),
                transactions: transactions.length,
                materials: new Set(transactions.flat()).size,
                minSupport,
                minConfidence,
                itemsetsCount: frequentItemsets.length,
                rulesCount: rules.length,
                frequentItemsets,
                rules
            };

            const request = store.add(resultData);

            request.onsuccess = function() {
                showNotification("Hasil analisis berhasil disimpan ke database");
            };

            request.onerror = function() {
                showNotification("Gagal menyimpan hasil analisis", true);
            };
        }

        function saveResults() {
            showNotification("Fitur penyimpanan hasil analisis telah diaktifkan");
        }
    </script>
</body>
</html>
