<?php
session_start();
include 'config.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// PROSES TAMBAH PRODUK
if (isset($_POST['add'])) {
    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    // Logika Upload Gambar
    $target_dir = "assets/products/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_path = $target_file;
    } else {
        $image_path = "assets/products/default.jpg"; // Gambar default jika upload gagal
    }

    if ($name != '' && $price > 0 && $stock >= 0) {
        mysqli_query($conn, "INSERT INTO products (name, price, stock, image) VALUES ('$name', '$price', '$stock', '$image_path')");
    }
}

$data = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Product Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #eef2ff, #f8fafc); min-height: 100vh; }
        .ai-card { border-radius: 18px; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.06); }
        .ai-title { font-weight: 600; background: linear-gradient(90deg, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .btn-ai { background: linear-gradient(90deg, #6366f1, #8b5cf6); color: white; border: none; border-radius: 12px; transition: 0.3s; }
        .btn-ai:hover { opacity: 0.9; transform: translateY(-2px); color: white; }
        .badge-ai { background: #eef2ff; color: #4338ca; }
        .prod-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="ai-title mb-4">🤖 AI Product Management</h2>
    <p class="text-muted mb-4">Buyers are King • Dashboard Admin</p>

    <div class="ai-card p-4 mb-4">
        <h5 class="mb-3">➕ Add New Product</h5>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Product name" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="price" class="form-control" placeholder="Price" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="stock" class="form-control" placeholder="Stock" required>
            </div>
            <div class="col-md-3">
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-2 d-grid">
                <button name="add" class="btn btn-ai">Add Product</button>
            </div>
        </form>
    </div>

    <div class="ai-card p-4">
        <h5 class="mb-3">📦 Inventory List</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted">
                        <th>Preview</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($r = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td>
                            <img src="<?= $r['image']; ?>" class="prod-img" onerror="this.src='https://via.placeholder.com/50'">
                        </td>
                        <td><strong><?= $r['name']; ?></strong></td>
                        <td>Rp <?= number_format($r['price']); ?></td>
                        <td><span class="badge badge-ai"><?= $r['stock']; ?></span></td>
                        <td>
                            <a href="product_edit.php?id=<?= $r['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="product_delete.php?id=<?= $r['id']; ?>" 
                               onclick="return confirm('Delete this product?')" 
                               class="btn btn-sm btn-outline-danger">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="dashboard.php" class="text-decoration-none text-muted">← Back to Dashboard System</a>
    </div>
</div>

</body>
</html>