<?php
include 'controller.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contoh aplikasi Northwind menggunakan PHP dan PostgreSQL">
    <title>Northwind PHP & PostgreSQL</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="logo">
                <i class="ph-fill ph-database"></i>
                <h2>Northwind</h2>
            </div>
            <nav class="nav-menu">
                <a href="index.php" class="nav-item active">
                    <i class="ph ph-users"></i>
                    <span>Customers</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="ph ph-package"></i>
                    <span>Products</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="ph ph-shopping-cart"></i>
                    <span>Orders</span>
                </a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <div>
                    <h1>Customer Directory</h1>
                    <p class="subtitle">Kelola dan lihat data pelanggan dari database Northwind.</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">
                        <i class="ph ph-user"></i>
                    </div>
                </div>
            </header>

            <div class="content-body">
                <?php if ($error): ?>
                    <div class="alert error">
                        <div class="alert-icon"><i class="ph ph-warning-circle"></i></div>
                        <div class="alert-content">
                            <h3>Error</h3>
                            <p><?= htmlspecialchars($error) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert success">
                        <div class="alert-icon"><i class="ph ph-check-circle"></i></div>
                        <div class="alert-content">
                            <h3>Berhasil</h3>
                            <p><?= htmlspecialchars($success) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($action === 'create' || $action === 'edit'): ?>
                    <div class="card data-card form-card">
                        <div class="card-header">
                            <h2><?= $action === 'create' ? 'Tambah Pelanggan Baru' : 'Edit Pelanggan' ?></h2>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="ph ph-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="?action=<?= $action ?>">
                                <?php if($action === 'edit'): ?>
                                    <input type="hidden" name="old_id" value="<?= htmlspecialchars($customer['customer_id'] ?? '') ?>">
                                <?php endif; ?>
                                
                                <div class="form-group">
                                    <label>Customer ID <span style="color:red">*</span></label>
                                    <input type="text" name="customer_id" class="form-control" maxlength="5" required 
                                        value="<?= htmlspecialchars($customer['customer_id'] ?? '') ?>">
                                    <small>Maksimal 5 karakter (contoh: ALFKI). Menjadi Primary Key.</small>
                                </div>
                                <div class="form-group">
                                    <label>Company Name <span style="color:red">*</span></label>
                                    <input type="text" name="company_name" class="form-control" required
                                        value="<?= htmlspecialchars($customer['company_name'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label>Contact Name</label>
                                    <input type="text" name="contact_name" class="form-control" 
                                        value="<?= htmlspecialchars($customer['contact_name'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label>Contact Title</label>
                                    <input type="text" name="contact_title" class="form-control" 
                                        value="<?= htmlspecialchars($customer['contact_title'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label>Country</label>
                                    <input type="text" name="country" class="form-control" 
                                        value="<?= htmlspecialchars($customer['country'] ?? '') ?>">
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ph ph-floppy-disk"></i> Simpan Data
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <?php if ($pdo): ?>
                    <div class="card data-card">
                        <div class="card-header">
                            <h2>Daftar Pelanggan (Terbaru)</h2>
                            <a href="?action=create" class="btn btn-primary">
                                <i class="ph ph-plus"></i> Tambah Baru
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Company Name</th>
                                        <th>Contact Name</th>
                                        <th>Title</th>
                                        <th>Country</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($customers) > 0): ?>
                                        <?php foreach ($customers as $row): ?>
                                            <tr>
                                                <td class="font-mono"><?= htmlspecialchars($row['customer_id'] ?? '') ?></td>
                                                <td class="fw-500"><?= htmlspecialchars($row['company_name'] ?? '') ?></td>
                                                <td><?= htmlspecialchars($row['contact_name'] ?? '') ?></td>
                                                <td class="text-muted"><?= htmlspecialchars($row['contact_title'] ?? '') ?></td>
                                                <td>
                                                    <span class="badge">
                                                        <?= htmlspecialchars($row['country'] ?? '') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <a href="?action=edit&id=<?= urlencode($row['customer_id']) ?>" class="btn-icon" title="Edit"><i class="ph ph-pencil-simple"></i></a>
                                                        <a href="?action=delete&id=<?= urlencode($row['customer_id']) ?>" class="btn-icon delete" title="Delete" onclick="return confirm('Yakin ingin menghapus pelanggan <?= htmlspecialchars($row['company_name']) ?>?');"><i class="ph ph-trash"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="empty-state">
                                                <div class="empty-state-content">
                                                    <i class="ph ph-folder-open"></i>
                                                    <p>Tidak ada data pelanggan yang ditemukan.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
