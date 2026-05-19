<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db_connect.php';
require 'activity_logger.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: index.php");
    exit();
}

$showModal = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_name = trim($_POST['product_name']);
    $new_price = $_POST['price'];
    $new_stock = $_POST['stock'];

    $changeLogDesc = "Modified Child Product Entry ID #{$id}. Modifications: Name: [{$product['product_name']}] -> [{$new_name}], Valuation: [{$product['price']}] -> [{$new_price}], Inventory Reserve: [{$product['stock_quantity']}] -> [{$new_stock}].";

    $update = $pdo->prepare("
        UPDATE products
        SET product_name = ?, price = ?, stock_quantity = ?
        WHERE product_id = ?
    ");
    $update->execute([$new_name, $new_price, $new_stock, $id]);

    logActivity($pdo, $_SESSION['username'], 'UPDATE', $changeLogDesc);

    $showModal = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen p-4">

<form method="POST" class="bg-[#fffcf9] p-10 md:p-12 rounded-[2.5rem] shadow-2xl border border-[#f3e9dc] w-full max-w-[500px]">
    <h1 class="brand-font text-4xl text-[#5d4037] text-center mb-6 font-bold italic">Update Product Matrix</h1>

    <div class="space-y-4 text-left">
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold px-1">Cosmetic Identifier Label</label>
            <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" class="w-full p-4 mt-1 border rounded-xl bg-white" required>
        </div>
        
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold px-1">Price Allocation</label>
            <input type="number" name="price" value="<?= $product['price'] ?>" step="0.01" class="w-full p-4 mt-1 border rounded-xl bg-white" required>
        </div>
        
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold px-1">Active Quantities Vault</label>
            <input type="number" name="stock" value="<?= $product['stock_quantity'] ?>" class="w-full p-4 mt-1 border rounded-xl bg-white" required>
        </div>
    </div>

    <button class="w-full mt-6 bg-[#8d775f] text-white py-4 rounded-xl font-bold hover:bg-[#5d4037] transition shadow-md">
        Commit Modification Vector
    </button>

    <a href="index.php" class="block text-center mt-4 text-xs uppercase text-[#b08968] font-bold tracking-wider hover:text-[#5d4037]">
        Cancel Modifications
    </a>
</form>

<?php if ($showModal): ?>
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-3xl text-center shadow-2xl max-w-sm w-full border border-gray-100 animate-bounce-short">
        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
            ✓
        </div>
        <h2 class="text-2xl font-bold text-[#5d4037]">Update Successful</h2>
        <p class="mt-2 text-sm text-gray-500">Operation has been recorded inside central architecture frameworks.</p>
        <a href="index.php" class="block mt-6 bg-[#8d775f] text-white py-3 rounded-xl font-bold hover:bg-[#5d4037] transition">
            Continue Context Workspace
        </a>
    </div>
</div>
<?php endif; ?>

</body>
</html>