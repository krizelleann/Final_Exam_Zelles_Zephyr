<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db_connect.php';
require 'activity_logger.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
$reason = isset($_GET['reason']) ? trim($_GET['reason']) : 'No reason provided';

if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT product_name FROM products WHERE product_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

$productName = $product['product_name'] ?? 'Unknown Asset';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reason = trim($_POST['deletion_reason']);
    
    $delete = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    $delete->execute([$id]);

    logActivity($pdo, $_SESSION['username'], 'DELETE', "Purged Child Product Entity Record \"$productName\" (ID #$id). Core Declared Cause: $reason");

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Purge Verification - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght=500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100 p-4">

<div class="bg-white p-8 md:p-10 rounded-[2rem] shadow-2xl text-center w-full max-w-[450px] border border-gray-100">
    <div class="w-16 h-16 bg-rose-100 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
        ⚠
    </div>
    <h1 class="text-2xl font-bold text-gray-800">Confirm Deletion Action</h1>
    <p class="mt-2 text-sm text-gray-500">You are requesting to remove the following data row trace:</p>
    
    <div class="my-4 p-4 bg-rose-50 rounded-2xl border border-rose-100">
        <p class="font-bold text-rose-700 text-lg"><?= htmlspecialchars($productName) ?></p>
        <p class="text-xs text-gray-400 mt-1">Product System Reference Pointer Vector: #<?= htmlspecialchars($id) ?></p>
    </div>

    <form method="POST" class="text-left mt-4">
        <label class="text-xs uppercase text-gray-400 font-bold block mb-2">Required Core Reason For File Removal Log</label>
        <input type="text" name="deletion_reason" value="<?= htmlspecialchars($reason) ?>" required
               class="w-full p-4 rounded-xl border border-gray-300 focus:outline-none focus:border-rose-400 mb-6 bg-white transition">

        <div class="flex gap-3">
            <a href="index.php" class="w-1/2 text-center bg-gray-100 text-gray-600 py-4 rounded-xl font-bold hover:bg-gray-200 transition text-sm">
                Cancel Structural Shift
            </a>
            <button type="submit" class="w-1/2 bg-rose-500 text-white py-4 rounded-xl font-bold hover:bg-rose-600 transition shadow-md shadow-rose-500/10 text-sm">
                Authorize Purge
            </button>
        </div>
    </form>
</div>

</body>
</html>