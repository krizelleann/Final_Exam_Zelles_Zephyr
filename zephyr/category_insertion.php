<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db_connect.php';
require 'activity_logger.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $category_name = trim($_POST['category_name']);

    if ($category_name !== '') {
        $check = $pdo->prepare("SELECT * FROM categories WHERE category_name = ?");
        $check->execute([$category_name]);

        if ($check->rowCount() > 0) {
            $message = "Category duplicate detected inside system configuration layers.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->execute([$category_name]);

            // Track into Activity Log Database
            logActivity($pdo, $_SESSION['username'], 'CREATE', "Created Category Record Entry: \"$category_name\"");

            header("Location: index.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Provision Category - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen p-4">

<form method="POST" class="bg-[#fffcf9] p-10 rounded-[2.5rem] shadow-2xl border border-[#f3e9dc] w-full max-w-[500px]">
    <h1 class="brand-font text-4xl text-[#5d4037] mb-2 text-center italic">Zelle’s Zephyr</h1>
    <p class="text-xs uppercase tracking-[0.15em] text-[#b08968] mb-8 text-center font-bold">Add Category Product</p>

    <div class="space-y-4">
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold block mb-1.5">New Category Label</label>
            <input type="text" name="category_name" placeholder="e.g., Organic Eye Palettes" required
                   class="w-full p-4 rounded-xl border-2 border-[#eee2d5] bg-white focus:outline-none focus:border-[#8d775f] transition">
        </div>
    </div>

    <button type="submit" class="w-full mt-6 bg-[#8d775f] hover:bg-[#5d4037] text-white py-4 rounded-xl font-bold transition">
        Confirm Base Category Record
    </button>
    
    <?php if ($message): ?>
        <p class="text-rose-500 font-bold mt-3 text-center text-sm"><?= $message ?></p>
    <?php endif; ?>

    <a href="index.php" class="block text-center mt-4 text-xs uppercase text-[#b08968] font-bold tracking-wider hover:text-[#5d4037]">
        Return Back
    </a>
</form>

</body>
</html>