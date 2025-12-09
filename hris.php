<?php
/**
 * CITRA SUSU HRIS - ENTERPRISE EDITION (PHP NATIVE PORT)
 * Architect: Keng The Dev Cat
 * Stack: PHP 8.0+, MySQL (PDO), TailwindCSS, Vanilla JS
 * * CHANGE LOG:
 * - Updated Database Credentials (umrohber_db)
 * - Password Hardcoded as requested
 * - Upgraded Connection Logic (Hosting Compatible)
 */

session_start();
date_default_timezone_set('Asia/Jakarta');

// --- 1. CONFIGURATION & DATABASE CONNECTION ---

$dbHost = 'localhost'; // Biasanya 'localhost' benar untuk cPanel, tapi cek IP jika perlu.
$dbName = 'umrohber_db'; // Updated: Database Name
$dbUser = 'umrohber_usr'; // Updated: Database User
$dbPass = 'Hotmantawo_1994'; // Updated: Database Password

// Automatic Database Connection (Hybrid: Works on Hosting & XAMPP)
try {
    // Percobaan 1: Koneksi Langsung (Metode Standar Hosting/cPanel)
    // User hosting biasanya hanya punya akses ke DB spesifik, jadi kita connect langsung ke dbName.
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Percobaan 2: Fallback ke Creation Mode (Metode XAMPP/Localhost)
    // Jika gagal connect langsung (mungkin DB belum ada), coba connect root dan buat DB.
    try {
        $pdoSetup = new PDO("mysql:host=$dbHost", $dbUser, $dbPass);
        $pdoSetup->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create Database if not exists (Hanya jalan jika user punya privilege CREATE)
        $pdoSetup->exec("CREATE DATABASE IF NOT EXISTS `$dbName`");
        $pdoSetup = null; 

        // Re-connect ke database yang baru dibuat
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName", $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch (PDOException $e2) {
        // Jika kedua metode gagal, tampilkan error fatal
        die("<div style='color:red; font-family:sans-serif; padding:20px; text-align:center; border:2px solid red; margin:20px;'>
            <h1>🔥 Database Connection Error 🔥</h1>
            <p><strong>Keng Error Report:</strong> Gagal terhubung ke MySQL.</p>
            <ul style='text-align:left; display:inline-block;'>
                <li>Pastikan User <code>$dbUser</code> dan Database <code>$dbName</code> sudah dibuat di cPanel.</li>
                <li>Pastikan User sudah di-assign ke Database (Add User to Database).</li>
                <li><strong>PASTIKAN PASSWORD SUDAH SESUAI.</strong></li>
            </ul>
            <br><br>
            <code style='background:#eee; padding:10px; display:block;'>Error Detail: " . $e->getMessage() . "</code>
        </div>");
    }
}

// --- 2. AUTOMATIC SCHEMA MIGRATION (Keng's Auto-Init Protocol) ---

function setupDatabase($pdo) {
    // Table: Users
    $sqlUsers = "CREATE TABLE IF NOT EXISTS wpvh_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id VARCHAR(50) UNIQUE NOT NULL,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'staff', 'store_admin') DEFAULT 'staff',
        position VARCHAR(100),
        department VARCHAR(100),
        avatar_url VARCHAR(255),
        points INT DEFAULT 0,
        bon_limit DECIMAL(15,2) DEFAULT 500000.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlUsers);

    // Table: Attendance
    $sqlAttendance = "CREATE TABLE IF NOT EXISTS wpvh_attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        check_in_time DATETIME NOT NULL,
        location VARCHAR(100) DEFAULT 'Office HQ',
        status ENUM('present', 'late') DEFAULT 'present',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES wpvh_users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlAttendance);

    // Table: Products (Kantin)
    $sqlProducts = "CREATE TABLE IF NOT EXISTS wpvh_products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        price DECIMAL(15,2) NOT NULL,
        icon VARCHAR(10),
        category ENUM('food', 'drink', 'snack') DEFAULT 'food',
        is_active TINYINT(1) DEFAULT 1
    )";
    $pdo->exec($sqlProducts);

    // Table: Transactions (Bon)
    $sqlTrans = "CREATE TABLE IF NOT EXISTS wpvh_transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total_amount DECIMAL(15,2) NOT NULL,
        items_json TEXT,
        transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES wpvh_users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlTrans);

    // Table: Sales Reports (New for daily sales reports)
    $sqlSales = "CREATE TABLE IF NOT EXISTS wpvh_sales_reports (
        id INT AUTO_INCREMENT PRIMARY KEY,
        transaction_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT DEFAULT 1,
        price DECIMAL(15,2) NOT NULL,
        report_date DATE NOT NULL,
        FOREIGN KEY (transaction_id) REFERENCES wpvh_transactions(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES wpvh_products(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlSales);

    // SEEDING DEFAULT DATA (If empty)
    $checkUser = $pdo->query("SELECT COUNT(*) FROM wpvh_users")->fetchColumn();
    if ($checkUser == 0) {
        // Admin
        $passAdmin = password_hash('admin123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO wpvh_users (employee_id, username, password, full_name, role, position, department, avatar_url, points) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['CS-ADMIN-01', 'admin', $passAdmin, 'Budi Santoso (HR)', 'admin', 'HR Manager', 'Human Resources', 'https://i.pravatar.cc/150?u=admin_budi', 0]);

        // Staff
        $passStaff = password_hash('staff123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO wpvh_users (employee_id, username, password, full_name, role, position, department, avatar_url, points) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['CS-2024-089', 'putri', $passStaff, 'Putri Larasati', 'staff', 'Senior QC', 'Production A', ' https://i.pravatar.cc/150?u=putri_larasati', 850]);
        
        // Store Admin
        $passStore = password_hash('store123', PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO wpvh_users (employee_id, username, password, full_name, role, position, department, avatar_url, points) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute(['CS-STORE-01', 'toko', $passStore, 'Admin Toko', 'store_admin', 'Store Manager', 'Toko', 'https://i.pravatar.cc/150?u=store_admin', 0]);
    }

    $checkProd = $pdo->query("SELECT COUNT(*) FROM wpvh_products")->fetchColumn();
    if ($checkProd == 0) {
        $products = [
            ['Nasi Goreng Spesial', 15000, '🍳', 'food'],
            ['Ayam Geprek Susu', 18000, '🍗', 'food'],
            ['Es Kopi Susu Aren', 12000, '☕', 'drink'],
            ['Susu Murni (1L)', 10000, '🥛', 'drink'],
            ['Roti Bakar Keju', 8000, '🥪', 'snack'],
            ['Air Mineral', 3000, '💧', 'drink']
        ];
        $stmt = $pdo->prepare("INSERT INTO wpvh_products (name, price, icon, category) VALUES (?, ?, ?, ?)");
        foreach ($products as $p) {
            $stmt->execute($p);
        }
    }
}

// Run Setup
setupDatabase($pdo);

// --- 3. BACKEND CONTROLLER (API & LOGIC) ---

$action = $_GET['action'] ?? '';
$jsonData = json_decode(file_get_contents('php://input'), true);

// API: Login
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $jsonData['username'] ?? '';
    $password = $jsonData['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM wpvh_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        echo json_encode(['status' => 'success', 'message' => 'Login berhasil']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Username atau password salah']);
    }
    exit;
}

// API: Logout
if ($action === 'logout') {
    session_destroy();
    echo json_encode(['status' => 'success']);
    exit;
}

// Middleware: Auth Check for APIs below
if (!empty($action) && !isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// API: Get Current User Data
if ($action === 'get_user_data') {
    $userId = $_SESSION['user_id'];
    
    // User Details
    $stmt = $pdo->prepare("SELECT id, employee_id, full_name, role, position, department, avatar_url, points, bon_limit FROM wpvh_users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Current Bon (Debt)
    $stmtBon = $pdo->prepare("SELECT SUM(total_amount) FROM wpvh_transactions WHERE user_id = ? AND MONTH(transaction_date) = MONTH(CURRENT_DATE())");
    $stmtBon->execute([$userId]);
    $currentBon = $stmtBon->fetchColumn() ?: 0;

    // Attendance Today
    $stmtAtt = $pdo->prepare("SELECT check_in_time, status FROM wpvh_attendance WHERE user_id = ? AND DATE(check_in_time) = CURDATE()");
    $stmtAtt->execute([$userId]);
    $attendance = $stmtAtt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'user' => $user,
        'bon_total' => (float)$currentBon,
        'attendance' => $attendance
    ]);
    exit;
}

// API: Get Products
if ($action === 'get_products') {
    $stmt = $pdo->query("SELECT * FROM wpvh_products WHERE is_active = 1");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// API: Checkout Bon
if ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $cart = $jsonData['cart'] ?? [];
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'];
    }

    if ($total > 0) {
        // Insert transaction
        $stmt = $pdo->prepare("INSERT INTO wpvh_transactions (user_id, total_amount, items_json) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $total, json_encode($cart)]);
        $transactionId = $pdo->lastInsertId();
        
        // Insert sales report records
        foreach ($cart as $item) {
            $stmt = $pdo->prepare("INSERT INTO wpvh_sales_reports (transaction_id, product_id, quantity, price, report_date) VALUES (?, ?, 1, ?, CURDATE())");
            $stmt->execute([$transactionId, $item['id'], $item['price']]);
        }
        
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Cart kosong']);
    }
    exit;
}

// API: Attendance Check-in
if ($action === 'checkin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    
    // Check if already present
    $check = $pdo->prepare("SELECT id FROM wpvh_attendance WHERE user_id = ? AND DATE(check_in_time) = CURDATE()");
    $check->execute([$userId]);
    
    if ($check->rowCount() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Anda sudah absen hari ini']);
    } else {
        // Simple logic: If after 9AM, marked as late
        $hour = (int)date('H');
        $status = ($hour >= 9) ? 'late' : 'present';
        
        $stmt = $pdo->prepare("INSERT INTO wpvh_attendance (user_id, check_in_time, status) VALUES (?, NOW(), ?)");
        $stmt->execute([$userId, $status]);
        echo json_encode(['status' => 'success']);
    }
    exit;
}

// API: Admin Dashboard Stats
if ($action === 'admin_stats') {
    if ($_SESSION['role'] !== 'admin') { exit; }

    $totalEmp = $pdo->query("SELECT COUNT(*) FROM wpvh_users WHERE role = 'staff'")->fetchColumn();
    $present = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM wpvh_attendance WHERE DATE(check_in_time) = CURDATE()")->fetchColumn();
    $late = $pdo->query("SELECT COUNT(*) FROM wpvh_attendance WHERE DATE(check_in_time) = CURDATE() AND status = 'late'")->fetchColumn();
    $totalBon = $pdo->query("SELECT SUM(total_amount) FROM wpvh_transactions WHERE MONTH(transaction_date) = MONTH(CURRENT_DATE())")->fetchColumn() ?: 0;
    
    // Live Feed
    $feed = $pdo->query("
        SELECT u.full_name, a.check_in_time as time, 'Check-in' as type 
        FROM wpvh_attendance a JOIN wpvh_users u ON a.user_id = u.id 
        WHERE DATE(a.check_in_time) = CURDATE()
        ORDER BY a.check_in_time DESC LIMIT 5
    ")->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'total_employees' => $totalEmp,
        'present_today' => $present,
        'late_today' => $late,
        'total_bon' => (float)$totalBon,
        'feed' => $feed
    ]);
    exit;
}

// API: Add User (Staff)
if ($action === 'add_user' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['role'] !== 'admin') { 
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit; 
    }
    
    $employee_id = $jsonData['employee_id'] ?? '';
    $username = $jsonData['username'] ?? '';
    $password = $jsonData['password'] ?? '';
    $full_name = $jsonData['full_name'] ?? '';
    $role = $jsonData['role'] ?? 'staff';
    $position = $jsonData['position'] ?? '';
    $department = $jsonData['department'] ?? '';
    $avatar_url = $jsonData['avatar_url'] ?? 'https://i.pravatar.cc/150?u=' . str_replace(' ', '_', strtolower($full_name));
    
    if (empty($employee_id) || empty($username) || empty($password) || empty($full_name)) {
        echo json_encode(['status' => 'error', 'message' => 'All required fields must be filled']);
        exit;
    }
    
    // Check if employee_id or username already exists
    $check = $pdo->prepare("SELECT id FROM wpvh_users WHERE employee_id = ? OR username = ?");
    $check->execute([$employee_id, $username]);
    if ($check->rowCount() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Employee ID or Username already exists']);
        exit;
    }
    
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO wpvh_users (employee_id, username, password, full_name, role, position, department, avatar_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $result = $stmt->execute([$employee_id, $username, $hashed_password, $full_name, $role, $position, $department, $avatar_url]);
    
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'User added successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add user']);
    }
    exit;
}

// API: Get All Users (for admin)
if ($action === 'get_users' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($_SESSION['role'] !== 'admin') { 
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit; 
    }
    
    $stmt = $pdo->query("SELECT id, employee_id, username, full_name, role, position, department, avatar_url, points, bon_limit, created_at FROM wpvh_users ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// API: Delete User (for admin)
if ($action === 'delete_user' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['role'] !== 'admin') { 
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit; 
    }
    
    $user_id = $jsonData['user_id'] ?? 0;
    
    if ($user_id == $_SESSION['user_id']) {
        echo json_encode(['status' => 'error', 'message' => 'Cannot delete yourself']);
        exit;
    }
    
    $stmt = $pdo->prepare("DELETE FROM wpvh_users WHERE id = ?");
    $result = $stmt->execute([$user_id]);
    
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'User deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete user']);
    }
    exit;
}

// API: Get Daily Sales Report (for store admin)
if ($action === 'get_daily_sales' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($_SESSION['role'] !== 'store_admin' && $_SESSION['role'] !== 'admin') { 
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit; 
    }
    
    $date = $_GET['date'] ?? date('Y-m-d');
    
    $stmt = $pdo->prepare("
        SELECT 
            p.name,
            p.icon,
            s.quantity,
            s.price,
            (s.quantity * s.price) as total_price,
            t.transaction_date,
            u.full_name as customer_name
        FROM wpvh_sales_reports s
        JOIN wpvh_products p ON s.product_id = p.id
        JOIN wpvh_transactions t ON s.transaction_id = t.id
        JOIN wpvh_users u ON t.user_id = u.id
        WHERE s.report_date = ?
        ORDER BY t.transaction_date DESC
    ");
    $stmt->execute([$date]);
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate totals
    $total_sales = 0;
    $total_items = 0;
    foreach ($sales as $sale) {
        $total_sales += $sale['total_price'];
        $total_items += $sale['quantity'];
    }
    
    echo json_encode([
        'sales' => $sales,
        'total_sales' => $total_sales,
        'total_items' => $total_items,
        'date' => $date
    ]);
    exit;
}

// API: Send Sales Report to Admin (for store admin)
if ($action === 'send_sales_report' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['role'] !== 'store_admin') { 
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
        exit; 
    }
    
    $date = $jsonData['date'] ?? date('Y-m-d');
    
    // Get sales data for the specified date
    $stmt = $pdo->prepare("
        SELECT 
            p.name,
            s.quantity,
            s.price,
            (s.quantity * s.price) as total_price,
            u.full_name as customer_name
        FROM wpvh_sales_reports s
        JOIN wpvh_products p ON s.product_id = p.id
        JOIN wpvh_transactions t ON s.transaction_id = t.id
        JOIN wpvh_users u ON t.user_id = u.id
        WHERE s.report_date = ?
        ORDER BY t.transaction_date DESC
    ");
    $stmt->execute([$date]);
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate totals
    $total_sales = 0;
    $total_items = 0;
    foreach ($sales as $sale) {
        $total_sales += $sale['total_price'];
        $total_items += $sale['quantity'];
    }
    
    // In a real application, you would send this data via email or notification
    // For now, we'll just return a success message
    echo json_encode([
        'status' => 'success', 
        'message' => 'Sales report sent to admin successfully',
        'report_data' => [
            'date' => $date,
            'total_sales' => $total_sales,
            'total_items' => $total_items,
            'sales_count' => count($sales)
        ]
    ]);
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Citra Susu HRIS</title>
    <script src=" https://cdn.tailwindcss.com "></script>
    <!-- Lucide Icons (via CDN for simplicity) -->
    <script src="https://unpkg.com/lucide @latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .animate-fade-in { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        /* Scanner animation */
        @keyframes scanY { 0% { top: 0; } 50% { top: 100%; } 100% { top: 0; } }
        .animate-scan-y { animation: scanY 2s linear infinite; }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 100;
            justify-content: center;
            align-items: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-0 md:p-4 select-none">

    <!-- MOBILE CONTAINER -->
    <div class="w-full md:w-[390px] h-[100vh] md:h-[844px] bg-slate-50 md:rounded-[3.5rem] relative overflow-hidden md:border-[8px] md:border-slate-900 shadow-2xl flex flex-col" id="app">
        <!-- Dynamic Content Injected via JS -->
    </div>
    
    <!-- Modals -->
    <div id="addUserModal" class="modal">
        <div class="modal-content">
            <h3 class="text-xl font-bold mb-4">Tambah Pengguna</h3>
            <form id="addUserForm">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">ID Karyawan</label>
                    <input type="text" id="employee_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <input type="text" id="username" class="w-full px-3 py-2 border border-slate-300 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" class="w-full px-3 py-2 border border-slate-300 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="full_name" class="w-full px-3 py-2 border border-slate-300 rounded-lg" required>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Peran</label>
                    <select id="role" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                        <option value="staff">Staff</option>
                        <option value="store_admin">Store Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Posisi</label>
                    <input type="text" id="position" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Departemen</label>
                    <input type="text" id="department" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                </div>
                <div class="flex justify-end gap-2 pt-4">
                    <button type="button" onclick="closeModal('addUserModal')" class="px-4 py-2 border border-slate-300 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="manageUsersModal" class="modal">
        <div class="modal-content">
            <h3 class="text-xl font-bold mb-4">Manajemen Pengguna</h3>
            <div id="usersList"></div>
        </div>
    </div>
    
    <div id="dailySalesModal" class="modal">
        <div class="modal-content">
            <h3 class="text-xl font-bold mb-4">Laporan Penjualan Harian</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                <input type="date" id="salesDate" class="w-full px-3 py-2 border border-slate-300 rounded-lg" value="<?php echo date('Y-m-d'); ?>">
                <button onclick="loadDailySales()" class="mt-2 w-full py-2 bg-blue-600 text-white rounded-lg">Muat Laporan</button>
            </div>
            <div id="salesReportContent"></div>
        </div>
    </div>

    <script>
        // --- CLIENT SIDE STATE MANAGEMENT ---
        const state = {
            user: null, // Logged in user data
            page: 'login', // login, home, mart, finance, profile, admin, scan
            cart: [],
            products: [],
            adminStats: null,
            users: [],
            dailySales: null,
            loading: false
        };

        // --- UTILS ---
        const formatRupiah = (num) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);
        };

        const apiCall = async (action, data = null, method = 'POST') => {
            try {
                const options = { method: method };
                if (data) {
                    options.headers = { 'Content-Type': 'application/json' };
                    options.body = JSON.stringify(data);
                }
                // Handle GET requests properly
                if(method === 'GET') delete options.body;

                const res = await fetch(`?action=${action}`, options);
                return await res.json();
            } catch (e) {
                console.error("API Error", e);
                return { status: 'error', message: 'Connection Error' };
            }
        };

        // --- COMPONENTS & RENDERING ---

        function renderIcons() {
            lucide.createIcons();
        }

        function renderStatusBar() {
            const date = new Date();
            const time = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            return `
                <div class="flex justify-between items-center px-6 py-3 text-slate-900 text-xs font-semibold z-50 absolute top-0 w-full bg-white/50 backdrop-blur-sm">
                    <span class="w-12 tracking-wide">${time}</span>
                    <div class="absolute left-1/2 transform -translate-x-1/2 w-28 h-7 bg-black rounded-full -top-4 flex items-center justify-center z-50"></div>
                    <div class="flex items-center gap-1.5 w-12 justify-end text-slate-900">
                        <i data-lucide="signal" class="w-3 h-3"></i>
                        <i data-lucide="wifi" class="w-3 h-3"></i>
                        <i data-lucide="battery" class="w-4 h-4"></i>
                    </div>
                </div>
            `;
        }

        // 1. LOGIN SCREEN
        function renderLogin() {
            return `
                <div class="h-full flex flex-col items-center justify-center p-6 bg-slate-50 relative animate-fade-in">
                    <div class="absolute inset-0 bg-[url(' https://images.unsplash.com/photo-1550989460-0adf9ea622e2?q=80&w=600')] bg-cover opacity-10"></div>
                    <div class="z-10 w-full max-w-xs space-y-8">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-3xl mx-auto flex items-center justify-center shadow-2xl shadow-blue-500/30 mb-6 relative overflow-hidden">
                                <i data-lucide="wind" class="text-white w-12 h-12 relative z-10"></i>
                            </div>
                            <h1 class="text-3xl font-bold text-slate-800 tracking-tight">Citra Susu</h1>
                            <p class="text-slate-500 text-sm">Enterprise HRIS (PHP Native)</p>
                        </div>
                        
                        <div class="space-y-3">
                            <input type="text" id="username" placeholder="Username (putri/admin/toko)" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <input type="password" id="password" placeholder="Password (staff123/admin123/store123)" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            
                            <button onclick="handleLogin()" class="w-full py-4 bg-slate-800 text-white rounded-2xl font-bold shadow-lg hover:bg-slate-700 active:scale-95 transition-all">
                                Masuk Sistem
                            </button>
                        </div>
                        <p class="text-center text-xs text-slate-400 mt-8">Versi 3.5.0 (SQL Integrated)</p>
                    </div>
                </div>
            `;
        }

        // 2. MAIN LAYOUT WRAPPER
        function renderLayout(content) {
            const nav = renderNavigation();
            return `
                <div class="relative w-full h-full flex flex-col bg-slate-50">
                    ${renderStatusBar()}
                    <div class="flex-1 overflow-y-auto no-scrollbar scroll-smooth pt-12 pb-24">
                        ${content}
                    </div>
                    ${nav}
                </div>
            `;
        }

        // 3. NAVIGATION
        function renderNavigation() {
            if (!state.user) return '';
            
            const isAdmin = state.user.role === 'admin';
            const isStoreAdmin = state.user.role === 'store_admin';
            const tabs = isAdmin 
                ? [
                    { id: 'admin', icon: 'bar-chart-3', label: 'Recap', main: true },
                    { id: 'manage_users', icon: 'users', label: 'Pengguna' },
                    { id: 'profile', icon: 'user', label: 'Profile' }
                  ]
                : isStoreAdmin
                ? [
                    { id: 'daily_sales', icon: 'bar-chart-2', label: 'Laporan', main: true },
                    { id: 'profile', icon: 'user', label: 'Profile' }
                  ]
                : [
                    { id: 'home', icon: 'home', label: 'Home' },
                    { id: 'scan', icon: 'qr-code', label: 'Absen', main: true },
                    { id: 'mart', icon: 'shopping-bag', label: 'Kantin' },
                    { id: 'finance', icon: 'wallet', label: 'Dompet' },
                    { id: 'profile', icon: 'user', label: 'Profil' },
                  ];

            let navHtml = tabs.map(t => {
                const isActive = state.page === t.id;
                const activeColor = isActive ? 'text-blue-600' : 'text-slate-400';
                
                if (t.main) {
                    return `
                    <button onclick="navigate('${t.id}')" class="-mt-8 group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center shadow-lg shadow-blue-500/40 text-white transform group-hover:scale-105 active:scale-95 transition-all ring-4 ring-white">
                            <i data-lucide="${t.icon}" class="w-6 h-6"></i>
                        </div>
                    </button>`;
                }

                return `
                <button onclick="navigate('${t.id}')" class="flex flex-col items-center gap-1 group w-12">
                    <i data-lucide="${t.icon}" class="w-6 h-6 ${activeColor} transition-colors"></i>
                    <span class="text-[10px] font-medium ${activeColor}">${t.label}</span>
                </button>`;
            }).join('');

            return `
                <div class="absolute bottom-0 w-full px-6 pb-8 pt-4 bg-white/90 backdrop-blur-2xl border-t border-slate-200/50 z-40 md:rounded-b-[3rem]">
                    <div class="flex justify-around items-end">
                        ${navHtml}
                    </div>
                </div>
            `;
        }

        // 4. HOME VIEW
        function renderHome() {
            const u = state.user;
            const att = state.attendance || {};
            const isCheckedIn = att.status === 'present' || att.status === 'late';
            const checkInTime = att.check_in_time ? att.check_in_time.split(' ')[1].substring(0,5) : '-';

            return `
                <div class="p-6 space-y-6 animate-fade-in">
                    <div class="flex justify-between items-center pt-2">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Halo, ${u.full_name.split(' ')[0]}</h1>
                            <p class="text-slate-500 text-sm">Semangat Pagi!</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center relative">
                            <i data-lucide="bell" class="text-slate-600 w-5 h-5"></i>
                            <div class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl p-6 text-white shadow-xl relative overflow-hidden">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10 blur-2xl"></div>
                        <p class="text-blue-100 text-xs font-medium mb-1">Status Kehadiran Hari Ini</p>
                        <h2 class="text-3xl font-bold tracking-tight mb-4">${isCheckedIn ? 'Sudah Hadir' : 'Belum Absen'}</h2>
                        ${isCheckedIn 
                            ? `<div class="inline-flex items-center gap-2 bg-white/20 px-3 py-1.5 rounded-full text-xs font-medium backdrop-blur-md">
                                <i data-lucide="check-circle-2" class="w-3 h-3 text-emerald-300"></i>
                                <span>Masuk Pukul ${checkInTime}</span>
                               </div>`
                            : `<button onclick="navigate('scan')" class="bg-white text-blue-600 px-4 py-2 rounded-xl text-xs font-bold shadow-lg active:scale-95 transition-transform flex items-center gap-2">
                                <i data-lucide="qr-code" class="w-3 h-3"></i> Scan Absen
                               </button>`
                        }
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800 mb-3 text-sm">Akses Cepat</h3>
                        <div class="flex justify-between px-2">
                            <button onclick="navigate('mart')" class="flex flex-col items-center gap-2 group">
                                <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600 active:scale-90 transition-transform"><i data-lucide="shopping-bag" class="w-6 h-6"></i></div>
                                <span class="text-[10px] font-bold text-slate-600">Kantin</span>
                            </button>
                            <button onclick="navigate('finance')" class="flex flex-col items-center gap-2 group">
                                <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 active:scale-90 transition-transform"><i data-lucide="wallet" class="w-6 h-6"></i></div>
                                <span class="text-[10px] font-bold text-slate-600">Gaji</span>
                            </button>
                            <button class="flex flex-col items-center gap-2 group">
                                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600 active:scale-90 transition-transform"><i data-lucide="gift" class="w-6 h-6"></i></div>
                                <span class="text-[10px] font-bold text-slate-600">Reward</span>
                            </button>
                             <button class="flex flex-col items-center gap-2 group">
                                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-600 active:scale-90 transition-transform"><i data-lucide="menu" class="w-6 h-6"></i></div>
                                <span class="text-[10px] font-bold text-slate-600">Lainnya</span>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }

        // 5. MART VIEW
        function renderMart() {
            let productsHtml = state.products.map(p => `
                <div class="glass-card p-4 rounded-3xl flex flex-col items-center text-center active:scale-[0.98] transition-transform">
                    <div class="text-4xl mb-3">${p.icon}</div>
                    <h4 class="font-bold text-slate-700 text-sm leading-tight mb-1 line-clamp-1">${p.name}</h4>
                    <p class="text-xs text-slate-500 font-medium mb-3">${formatRupiah(p.price)}</p>
                    <button onclick="addToCart(${p.id})" class="w-full py-2 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-blue-100 hover:text-blue-600 transition-colors flex items-center justify-center gap-1">
                        <i data-lucide="plus" class="w-3 h-3"></i> Tambah
                    </button>
                </div>
            `).join('');

            const total = state.cart.reduce((a, b) => a + parseFloat(b.price), 0);

            return `
                <div class="p-6 pb-32 animate-fade-in">
                    <div class="flex justify-between items-center mb-6 pt-2">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">Kantin & Mart</h2>
                            <p class="text-slate-500 text-xs">Sistem Bon Pegawai</p>
                        </div>
                        <div class="relative">
                            <i data-lucide="shopping-bag" class="text-slate-800 w-6 h-6"></i>
                            ${state.cart.length > 0 ? `<span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] flex items-center justify-center rounded-full font-bold">${state.cart.length}</span>` : ''}
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-24">
                        ${productsHtml}
                    </div>
                    ${state.cart.length > 0 ? `
                    <div class="absolute bottom-24 left-6 right-6 z-30">
                        <div class="bg-slate-900 text-white p-4 rounded-2xl shadow-xl shadow-slate-900/20 flex justify-between items-center">
                            <div>
                                <p class="text-xs text-slate-400">Total Bon</p>
                                <p class="font-bold text-lg">${formatRupiah(total)}</p>
                            </div>
                            <button onclick="handleCheckout()" class="bg-blue-600 px-6 py-2 rounded-xl text-sm font-bold shadow-lg active:scale-95 transition-transform">
                                Bayar Nanti
                            </button>
                        </div>
                    </div>` : ''}
                </div>
            `;
        }

        // 6. SCANNER SCREEN
        function renderScan() {
            setTimeout(() => {
                // Simulate scan success
                handleScanSuccess();
            }, 3000);

            return `
                <div class="absolute inset-0 bg-black z-[60] flex flex-col animate-fade-in">
                     <div class="pt-14 pb-4 px-6 flex justify-between items-center bg-gradient-to-b from-black/80 to-transparent z-10">
                        <button onclick="navigate('home')" class="p-2 bg-white/20 backdrop-blur-md rounded-full text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
                        <span class="text-white font-medium text-sm bg-black/30 px-3 py-1 rounded-full backdrop-blur-md">Scanner Absensi</span>
                        <div class="w-9"></div>
                    </div>
                    <div class="flex-1 relative overflow-hidden flex items-center justify-center">
                        <div class="w-64 h-64 border-2 border-white/50 rounded-3xl relative overflow-hidden shadow-[0_0_100px_rgba(0,0,0,0.5)]">
                             <div class="absolute top-0 left-0 w-full h-1 bg-blue-400 shadow-[0_0_20px_rgba(59,130,246,1)] animate-scan-y"></div>
                        </div>
                        <p class="absolute bottom-32 text-white font-medium bg-black/40 px-6 py-2 rounded-full backdrop-blur-md text-sm animate-pulse">Mencari QR Code...</p>
                    </div>
                </div>
            `;
        }

        // 7. FINANCE SCREEN
        function renderFinance() {
            const u = state.user;
            const bon = state.bon_total || 0;
            const salary = 5500000; // Mock Base
            const takeHome = salary - bon + (u.points * 100);

            return `
                 <div class="p-6 space-y-6 pb-32 animate-fade-in">
                    <h2 class="text-2xl font-bold text-slate-800 mt-4">Dompet & Gaji</h2>
                    <div class="bg-slate-900 rounded-[2rem] p-6 text-white shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
                        <p class="text-slate-400 text-xs font-medium mb-1">Estimasi Take Home Pay</p>
                        <h3 class="text-3xl font-bold tracking-tight mb-6">${formatRupiah(takeHome)}</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-md">
                                <div class="flex items-center gap-2 mb-1 text-emerald-300">
                                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i> <span class="text-[10px] uppercase font-bold">Gaji Pokok</span>
                                </div>
                                <p class="font-semibold text-sm">${formatRupiah(salary)}</p>
                            </div>
                            <div class="bg-white/10 p-3 rounded-2xl backdrop-blur-md">
                                <div class="flex items-center gap-2 mb-1 text-red-300">
                                    <i data-lucide="arrow-down-right" class="w-4 h-4"></i> <span class="text-[10px] uppercase font-bold">Potongan</span>
                                </div>
                                <p class="font-semibold text-sm">${formatRupiah(bon)}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="glass-card p-4 rounded-2xl border-l-4 border-l-orange-500 bg-orange-50/50 flex justify-between items-center">
                         <div class="flex items-center gap-3">
                            <div class="bg-orange-100 p-2 rounded-lg text-orange-600"><i data-lucide="shopping-bag" class="w-4 h-4"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm">Hutang Kantin</h4>
                                <p class="text-xs text-slate-500">Bulan Ini</p>
                            </div>
                         </div>
                         <span class="font-bold text-red-500">- ${formatRupiah(bon)}</span>
                    </div>
                </div>
            `;
        }

        // 8. PROFILE SCREEN
        function renderProfile() {
            const u = state.user;
            return `
                 <div class="p-6 space-y-6 pb-32 animate-fade-in">
                    <div class="flex flex-col items-center pt-8">
                        <div class="relative">
                             <div class="w-24 h-24 rounded-full p-1 bg-gradient-to-tr from-blue-500 to-purple-500 shadow-xl">
                                <img src="${u.avatar_url}" class="w-full h-full rounded-full border-4 border-white object-cover">
                             </div>
                             <div class="absolute bottom-0 right-0 bg-slate-800 text-white text-[10px] font-bold px-2 py-1 rounded-full border-2 border-white uppercase">${u.role}</div>
                        </div>
                        <h2 class="text-xl font-bold text-slate-800 mt-4">${u.full_name}</h2>
                        <p class="text-sm text-slate-500">${u.position}</p>
                         <div class="flex gap-2 mt-4">
                             <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold border border-blue-100">${u.department}</span>
                             <span class="px-3 py-1 bg-slate-50 text-slate-600 rounded-full text-xs font-semibold border border-slate-100">${u.employee_id}</span>
                         </div>
                    </div>
                    
                    <button onclick="handleLogout()" class="w-full py-4 text-red-500 font-medium text-sm bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center gap-2 hover:bg-red-50 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Keluar Aplikasi
                    </button>
                </div>
            `;
        }

        // 9. ADMIN DASHBOARD
        function renderAdmin() {
             const stats = state.adminStats || { total_employees:0, present_today:0, late_today:0, total_bon:0, feed:[] };
             
             const feedHtml = stats.feed.map(f => `
                <div class="glass-card p-3 rounded-2xl flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-500">U</div>
                    <div class="flex-1">
                        <p class="text-xs font-bold text-slate-700">${f.full_name}</p>
                        <p class="text-[10px] text-slate-500">${f.type} via Scanner</p>
                    </div>
                    <span class="text-[10px] text-slate-400">${f.time.split(' ')[1]}</span>
                </div>
             `).join('');

             return `
                <div class="p-6 pb-32 animate-fade-in">
                    <div class="flex justify-between items-center mb-6 pt-2">
                        <div>
                             <h2 class="text-2xl font-bold text-slate-800">Admin Recap</h2>
                             <p class="text-slate-500 text-xs">HR Executive View</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs">HR</div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="glass-card p-4 rounded-3xl bg-slate-800 text-white border-none relative overflow-hidden">
                             <h3 class="text-2xl font-bold">${stats.present_today}<span class="text-sm text-slate-400 font-normal">/${stats.total_employees}</span></h3>
                             <p class="text-xs text-slate-400 mt-1">Hadir Hari Ini</p>
                        </div>
                        <div class="glass-card p-4 rounded-3xl bg-white border border-slate-200">
                             <h3 class="text-2xl font-bold text-slate-800">${stats.late_today}</h3>
                             <p class="text-xs text-slate-500 mt-1">Terlambat</p>
                        </div>
                    </div>

                    <div class="mb-6">
                       <h3 class="font-bold text-slate-800 mb-3 text-sm">Finansial Karyawan</h3>
                       <div class="glass-card p-5 rounded-3xl border-l-4 border-l-blue-500 bg-blue-50/50">
                            <p class="text-xs text-slate-500 font-bold uppercase mb-1">Total Bon (Hutang)</p>
                            <h3 class="text-2xl font-bold text-slate-800 tracking-tight">${formatRupiah(stats.total_bon)}</h3>
                       </div>
                    </div>
                    
                    <h3 class="font-bold text-slate-800 mb-3 text-sm">Aktivitas Real-time</h3>
                    ${feedHtml}
                </div>
             `;
        }
        
        // 10. MANAGE USERS SCREEN (Admin)
        function renderManageUsers() {
            const usersHtml = state.users.map(user => `
                <div class="glass-card p-3 rounded-2xl flex items-center gap-3 mb-2">
                    <img src="${user.avatar_url}" class="w-8 h-8 rounded-full object-cover">
                    <div class="flex-1">
                        <p class="text-xs font-bold text-slate-700">${user.full_name}</p>
                        <p class="text-[10px] text-slate-500">${user.employee_id} - ${user.role}</p>
                    </div>
                    <button onclick="deleteUser(${user.id})" class="text-red-500 text-[10px] font-bold px-2 py-1 rounded border border-red-200">Hapus</button>
                </div>
            `).join('');
            
            return `
                <div class="p-6 pb-32 animate-fade-in">
                    <div class="flex justify-between items-center mb-6 pt-2">
                        <div>
                             <h2 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h2>
                             <p class="text-slate-500 text-xs">Tambah atau hapus pengguna</p>
                        </div>
                        <button onclick="openAddUserModal()" class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold">+ Tambah</button>
                    </div>
                    ${usersHtml}
                </div>
            `;
        }
        
        // 11. DAILY SALES REPORT SCREEN (Store Admin)
        function renderDailySales() {
            if (!state.dailySales) {
                return `
                    <div class="p-6 pb-32 animate-fade-in">
                        <h2 class="text-2xl font-bold text-slate-800 mt-4">Laporan Penjualan</h2>
                        <p class="text-slate-500 text-sm mb-6">Pilih tanggal untuk melihat laporan</p>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                            <input type="date" id="salesDate" class="w-full px-3 py-2 border border-slate-300 rounded-lg" value="<?php echo date('Y-m-d'); ?>">
                            <button onclick="loadDailySales()" class="mt-2 w-full py-2 bg-blue-600 text-white rounded-lg">Muat Laporan</button>
                        </div>
                    </div>
                `;
            }
            
            const salesHtml = state.dailySales.sales.map(sale => `
                <div class="glass-card p-3 rounded-2xl flex items-center gap-3 mb-2">
                    <div class="text-2xl">${sale.icon}</div>
                    <div class="flex-1">
                        <p class="text-xs font-bold text-slate-700">${sale.name}</p>
                        <p class="text-[10px] text-slate-500">${sale.customer_name} - ${sale.quantity}x</p>
                    </div>
                    <span class="text-xs font-bold text-slate-800">${formatRupiah(sale.total_price)}</span>
                </div>
            `).join('');
            
            return `
                <div class="p-6 pb-32 animate-fade-in">
                    <div class="flex justify-between items-center mb-6 pt-2">
                        <div>
                             <h2 class="text-2xl font-bold text-slate-800">Laporan Penjualan</h2>
                             <p class="text-slate-500 text-xs">Tanggal: ${state.dailySales.date}</p>
                        </div>
                        <button onclick="sendSalesReport()" class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold">Kirim ke Admin</button>
                    </div>
                    
                    <div class="glass-card p-4 rounded-2xl mb-6">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-slate-600">Total Penjualan</span>
                            <span class="font-bold text-slate-800">${formatRupiah(state.dailySales.total_sales)}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-slate-600">Jumlah Item Terjual</span>
                            <span class="font-bold text-slate-800">${state.dailySales.total_items}</span>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        ${salesHtml}
                    </div>
                </div>
            `;
        }


        // --- CONTROLLERS ---

        async function init() {
            // Check session by trying to get user data
            const res = await apiCall('get_user_data', null, 'GET');
            if (res.user) {
                state.user = res.user;
                state.bon_total = res.bon_total;
                state.attendance = res.attendance;
                state.page = res.user.role === 'admin' ? 'admin' : 
                             res.user.role === 'store_admin' ? 'daily_sales' : 'home';
                if(state.page === 'admin') loadAdminStats();
                if(state.page === 'admin') loadUsers();
            } else {
                state.page = 'login';
            }
            render();
        }

        async function handleLogin() {
            const u = document.getElementById('username').value;
            const p = document.getElementById('password').value;
            
            const res = await apiCall('login', { username: u, password: p });
            if (res.status === 'success') {
                init(); // Reload state
            } else {
                alert(res.message);
            }
        }

        async function handleLogout() {
            await apiCall('logout', {}, 'GET');
            state.user = null;
            state.page = 'login';
            render();
        }

        function navigate(pageId) {
            state.page = pageId;
            if (pageId === 'mart' && state.products.length === 0) loadProducts();
            if (pageId === 'admin') loadAdminStats();
            if (pageId === 'manage_users') loadUsers();
            render();
        }

        async function loadProducts() {
            const prods = await apiCall('get_products', null, 'GET');
            state.products = prods;
            render();
        }

        async function loadAdminStats() {
            const stats = await apiCall('admin_stats', null, 'GET');
            state.adminStats = stats;
            render();
        }
        
        async function loadUsers() {
            const users = await apiCall('get_users', null, 'GET');
            state.users = users;
            render();
        }
        
        async function loadDailySales() {
            const date = document.getElementById('salesDate').value;
            const sales = await apiCall('get_daily_sales', null, 'GET');
            state.dailySales = sales;
            render();
        }
        
        async function sendSalesReport() {
            if (!state.dailySales) return;
            
            const res = await apiCall('send_sales_report', { date: state.dailySales.date });
            if (res.status === 'success') {
                alert('Laporan penjualan berhasil dikirim ke admin!');
            } else {
                alert('Gagal mengirim laporan: ' + res.message);
            }
        }

        function addToCart(id) {
            const prod = state.products.find(p => p.id === id);
            state.cart.push(prod);
            render();
        }

        async function handleCheckout() {
            const res = await apiCall('checkout', { cart: state.cart });
            if (res.status === 'success') {
                state.cart = [];
                // Refresh debt data
                const userRes = await apiCall('get_user_data', null, 'GET');
                state.bon_total = userRes.bon_total;
                state.page = 'finance';
                render();
            }
        }

        async function handleScanSuccess() {
             const res = await apiCall('checkin', {});
             if (res.status === 'success') {
                 // Refresh Data
                 const userRes = await apiCall('get_user_data', null, 'GET');
                 state.attendance = userRes.attendance;
             } else {
                 alert(res.message);
             }
             state.page = 'home';
             render();
        }
        
        function openAddUserModal() {
            document.getElementById('addUserModal').classList.add('active');
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }
        
        function openManageUsersModal() {
            document.getElementById('manageUsersModal').classList.add('active');
        }
        
        function openDailySalesModal() {
            document.getElementById('dailySalesModal').classList.add('active');
        }
        
        async function addUser() {
            const userData = {
                employee_id: document.getElementById('employee_id').value,
                username: document.getElementById('username').value,
                password: document.getElementById('password').value,
                full_name: document.getElementById('full_name').value,
                role: document.getElementById('role').value,
                position: document.getElementById('position').value,
                department: document.getElementById('department').value
            };
            
            const res = await apiCall('add_user', userData);
            if (res.status === 'success') {
                alert('Pengguna berhasil ditambahkan!');
                closeModal('addUserModal');
                document.getElementById('addUserForm').reset();
                loadUsers(); // Refresh user list
            } else {
                alert('Gagal menambahkan pengguna: ' + res.message);
            }
        }
        
        async function deleteUser(userId) {
            if (confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) {
                const res = await apiCall('delete_user', { user_id: userId });
                if (res.status === 'success') {
                    alert('Pengguna berhasil dihapus!');
                    loadUsers(); // Refresh user list
                } else {
                    alert('Gagal menghapus pengguna: ' + res.message);
                }
            }
        }

        // --- MAIN RENDER LOOP ---
        function render() {
            const app = document.getElementById('app');
            let content = '';

            switch(state.page) {
                case 'login': content = renderLogin(); break;
                case 'home': content = renderLayout(renderHome()); break;
                case 'mart': content = renderLayout(renderMart()); break;
                case 'finance': content = renderLayout(renderFinance()); break;
                case 'profile': content = renderLayout(renderProfile()); break;
                case 'scan': content = renderLayout(renderScan()); break;
                case 'admin': content = renderLayout(renderAdmin()); break;
                case 'manage_users': content = renderLayout(renderManageUsers()); break;
                case 'daily_sales': content = renderLayout(renderDailySales()); break;
            }

            app.innerHTML = content;
            renderIcons(); // Re-init icons
        }

        // Event Listeners
        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            addUser();
        });

        // Start App
        init();

    </script>
</body>
</html>