<?php
// Konfigurasi Database
$host   = 'localhost'; // Jika gagal coba ganti 127.0.0.1
$port   = '5432';
$dbname = 'northwind';
$user   = 'postgres';
$pass   = 'root';

// Inisialisasi variabel untuk menyimpan pesan error, sukses, dan koneksi database
$error = $success = $pdo = null;

// Blok Try-Catch untuk menangani koneksi database
try {
    // DSN (Data Source Name) mendefinisikan tipe database, host, port, dan nama database
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    // Membuat instance PDO baru untuk koneksi ke PostgreSQL
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    // Menangkap error jika koneksi gagal dan menyimpannya ke variabel $error
    $error = "Koneksi Database Gagal: " . $e->getMessage();
}

// Mengambil parameter 'action' dari URL, jika tidak ada, gunakan nilai default 'list'
$action = $_GET['action'] ?? 'list';

// Handle POST request: Menangani proses form submit (Create dan Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    // Mengambil data dari form dan mencegah error jika input kosong
    $id       = $_POST['customer_id'] ?? '';
    $company  = $_POST['company_name'] ?? '';
    $contact  = $_POST['contact_name'] ?? '';
    $title    = $_POST['contact_title'] ?? '';
    $country  = $_POST['country'] ?? '';

    // Jika aksinya adalah 'create' (tambah data)
    if ($action === 'create') {
        try {
            // Menyiapkan query INSERT menggunakan Prepared Statement untuk mencegah SQL Injection
            $stmt = $pdo->prepare("INSERT INTO customers (customer_id, company_name, contact_name, contact_title, country) VALUES (?, ?, ?, ?, ?)");
            // Mengeksekusi query dengan mengirimkan nilai parameter
            $stmt->execute([$id, $company, $contact, $title, $country]);
            $success = "Data pelanggan berhasil ditambahkan!";
            // Setelah berhasil, kembalikan ke tampilan daftar ('list')
            $action = 'list';
        } catch (PDOException $e) {
            $error = "Gagal menambah data: " . $e->getMessage();
        }
    // Jika aksinya adalah 'edit' (perbarui data)
    } elseif ($action === 'edit') {
        // ID lama diperlukan untuk mencari data yang akan diupdate, karena customer_id (primary key) bisa saja diubah
        $old_id = $_POST['old_id'] ?? '';
        try {
            // Menyiapkan query UPDATE
            $stmt = $pdo->prepare("UPDATE customers SET customer_id=?, company_name=?, contact_name=?, contact_title=?, country=? WHERE customer_id=?");
            // Mengeksekusi query dengan parameter baru ditambah old_id
            $stmt->execute([$id, $company, $contact, $title, $country, $old_id]);
            $success = "Data pelanggan berhasil diperbarui!";
            $action  = 'list';
        } catch (PDOException $e) {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    }
}

// Handle GET Delete: Menangani proses penghapusan data berdasarkan ID di URL
if ($action === 'delete' && isset($_GET['id']) && $pdo) {
    try {
        // Menyiapkan query DELETE
        $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id=?");
        // Mengeksekusi penghapusan berdasarkan id dari parameter GET
        $stmt->execute([$_GET['id']]);
        $success = "Data pelanggan berhasil dihapus!";
    } catch (PDOException $e) {
        $error = "Gagal menghapus data: " . $e->getMessage();
    }
    // Kembali ke tampilan list setelah proses selesai
    $action = 'list';
}

// Inisialisasi variabel untuk menampung data dari database
$customers = [];
$customer  = null;

// Jika koneksi database berhasil ($pdo tidak null)
if ($pdo) {
    // Menampilkan daftar pelanggan
    if ($action === 'list') {
        // Query untuk mengambil data pelanggan berdasarkan customer_id secara ascending
        $query = 'SELECT customer_id, company_name, contact_name, contact_title, country FROM customers ORDER BY customer_id ASC';
        $stmt = $pdo->query($query);
        // Mengambil semua hasil query dan mengubahnya menjadi array asosiatif (key-value)
        $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // Mengambil data pelanggan spesifik untuk form edit
    } elseif ($action === 'edit' && isset($_GET['id'])) {
        // Mengambil satu baris data berdasarkan ID
        $stmt = $pdo->prepare('SELECT customer_id, company_name, contact_name, contact_title, country FROM customers WHERE customer_id=?');
        $stmt->execute([$_GET['id']]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        // Jika data tidak ditemukan di database
        if (!$customer) {
            $error = "Data pelanggan tidak ditemukan!";
            $action = 'list';
        }
    }
}
?>