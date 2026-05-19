<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db_connect.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$queryStr = "
    SELECT products.*, categories.category_name
    FROM products
    JOIN categories ON products.category_id = categories.category_id
";

if ($search !== '') {
    $queryStr .= " WHERE products.product_name LIKE ? OR categories.category_name LIKE ? ";
    $stmt = $pdo->prepare($queryStr . " ORDER BY products.product_name ASC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->prepare($queryStr . " ORDER BY products.created_at DESC");
    $stmt->execute();
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zelle’s Zephyr Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#f8f0e3] p-6 md:p-10 min-h-screen text-slate-800">

<div class="max-w-7xl mx-auto">
    
    <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b-2 border-[#eee2d5] pb-6 mb-8 gap-4">
        <div>
            <h1 class="brand-font text-4xl md:text-5xl text-[#5d4037] font-bold italic">Zelle’s Zephyr Cosmetics</h1>
            <p class="text-[#8d775f] mt-1 text-sm font-medium">
                Active Session Operator: <span class="bg-[#f4e7e7] text-[#5d4037] px-2.5 py-1 rounded-md font-bold text-xs border border-[#e2d2d2] ml-1 shadow-sm"><?= htmlspecialchars($_SESSION['username']) ?></span>
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="category_insertion.php" class="bg-[#8d775f] hover:bg-[#5d4037] text-white px-5 py-3 rounded-xl font-bold text-sm shadow-md transition-all">
                + Manage Categories
            </a>
            <a href="activity_logs.php" class="bg-[#d4a373] hover:bg-[#c69260] text-white px-5 py-3 rounded-xl font-bold text-sm shadow-md transition-all">
                📜 Operational Logs
            </a>
            <a href="logout.php" class="bg-rose-400 hover:bg-rose-500 text-white px-5 py-3 rounded-xl font-bold text-sm shadow-md transition-all">
                Disconnect Account
            </a>
        </div>
    </div>

    <form method="GET" class="mb-8 flex flex-col sm:flex-row gap-3 bg-[#fffcf9] p-4 rounded-2xl border border-[#eee2d5] shadow-sm">
        <input type="text" name="search" placeholder="Query standard category collections or targeted cosmetic assets..." 
               value="<?= htmlspecialchars($search) ?>" 
               class="p-4 rounded-xl border-2 border-[#eee2d5] w-full focus:outline-none focus:border-[#8d775f] bg-white transition">
        <button class="bg-[#5d4037] hover:bg-[#3e2a24] text-white px-8 py-4 sm:py-0 rounded-xl font-bold shadow transition-colors">
            Search
        </button>
        <?php if ($search !== ''): ?>
            <a href="index.php" class="bg-gray-200 hover:bg-gray-300 text-gray-700 flex items-center justify-center px-4 rounded-xl font-bold text-sm transition">Clear</a>
        <?php endif; ?>
    </form>

    <div class="bg-[#fffcf9] border border-[#f3e9dc] shadow-xl rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f4e7e7] text-[#5d4037] font-bold text-xs tracking-wider uppercase border-b border-[#e8ded2]">
                        <th class="p-5">Cosmetic Class Cluster</th>
                        <th class="p-5">Premium Asset Label</th>
                        <th class="p-5 text-right">Unit Valuations</th>
                        <th class="p-5 text-center">Stock Reserves</th>
                        <th class="p-5 text-center">Operational Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f3e9dc]">
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $row): ?>
                            <tr class="hover:bg-[#fdf8f5] transition-colors group">
                                <td class="p-5">
                                    <span class="bg-[#eee2d5] text-[#5d4037] px-3 py-1 rounded-full text-xs font-bold font-mono border border-white"><?= htmlspecialchars($row['category_name']) ?></span>
                                </td>
                                <td class="p-5 font-bold text-[#5d4037] text-base group-hover:text-amber-950 transition-colors">
                                    <?= htmlspecialchars($row['product_name']) ?>
                                </td>
                                <td class="p-5 font-bold text-right font-mono text-emerald-700">
                                    ₱<?= number_format($row['price'], 2) ?>
                                </td>
                                <td class="p-5 text-center">
                                    <span class="inline-block px-3 py-1 font-bold rounded-lg text-sm <?= $row['stock_quantity'] < 10 ? 'bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-800' ?>">
                                        <?= $row['stock_quantity'] ?> units
                                    </span>
                                </td>
                                <td class="p-5 text-center">
                                    <div class="inline-flex gap-2">
                                        <a href="updating.php?id=<?= $row['product_id'] ?>" class="bg-amber-50 text-[#b08968] font-bold px-3 py-1.5 rounded-lg border border-[#eee2d5] hover:bg-[#b08968] hover:text-white text-xs uppercase transition-all">
                                            Modify
                                        </a>
                                        <a href="deletion.php?id=<?= $row['product_id'] ?>&reason=Discontinued" class="bg-rose-50 text-rose-500 font-bold px-3 py-1.5 rounded-lg border border-rose-100 hover:bg-rose-500 hover:text-white text-xs uppercase transition-all">
                                            Purge
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-10 text-center text-gray-400 font-medium">
                                No verified items matched your requested target parameter search constraints.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">
        <a href="insertion.php" class="inline-block bg-[#8d775f] hover:bg-[#5d4037] text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-[#8d775f]/20 transition transform active:scale-95">
            + Provision New Asset Stock
        </a>
    </div>
</div>

</body>
</html>