<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db_connect.php';
require 'activity_logger.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_id = $_POST['category_id'];
    $product_name = trim($_POST['product_name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $pdo->prepare("
        INSERT INTO products (category_id, product_name, price, stock_quantity)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$category_id, $product_name, $price, $stock]);

    logActivity($pdo, $_SESSION['username'], 'CREATE', "Inserted Child Product Entity: \"$product_name\" evaluated at ₱$price with starting volume ($stock items).");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen p-4">

<form method="POST" class="bg-[#fffcf9] p-10 md:p-12 rounded-[2.5rem] shadow-2xl border border-[#f3e9dc] w-full max-w-[500px]">
    <h1 class="brand-font text-5xl text-[#5d4037] text-center mb-2 italic">Zelle’s Zephyr</h1>
    <p class="text-xs uppercase tracking-[0.2em] text-[#b08968] text-center mb-8 font-bold">Add New Product</p>

    <div class="space-y-5">
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold block mb-1">Parent Category Matrix Mapping</label>
            <select name="category_id" class="w-full p-4 rounded-xl border-2 border-[#eee2d5] bg-white focus:outline-none focus:border-[#8d775f]" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold block mb-1">Asset Nomenclature (Product Name)</label>
            <input type="text" name="product_name" placeholder="e.g., Silk Mineral Foundation" required
                   class="w-full p-4 rounded-xl border-2 border-[#eee2d5] bg-white focus:outline-none focus:border-[#8d775f]">
        </div>

        <div class="flex gap-4">
            <div class="w-1/2">
                <label class="text-xs uppercase text-[#8d775f] font-bold block mb-1">Price (PHP)</label>
                <input type="number" name="price" placeholder="0.00" step="0.01" min="0" required
                       class="w-full p-4 rounded-xl border-2 border-[#eee2d5] bg-white focus:outline-none focus:border-[#8d775f]">
            </div>
            <div class="w-1/2">
                <label class="text-xs uppercase text-[#8d775f] font-bold block mb-1">Stock Quantity</label>
                <input type="number" name="stock" placeholder="0" min="0" required
                       class="w-full p-4 rounded-xl border-2 border-[#eee2d5] bg-white focus:outline-none focus:border-[#8d775f]">
            </div>
        </div>
    </div>

    <button type="submit" class="w-full mt-8 bg-[#8d775f] text-white py-4 rounded-xl font-bold hover:bg-[#5d4037] transition duration-200">
        Deploy Product Record
    </button>

    <a href="index.php" class="block text-center mt-4 text-xs uppercase text-[#b08968] font-bold tracking-wider hover:text-[#5d4037]">
        Cancel Order Configuration
    </a>
</form>

</body>
</html>