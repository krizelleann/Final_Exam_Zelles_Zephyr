<?php
session_start();
require 'db_connect.php';
require 'activity_logger.php';

$message = '';
$successMessage = isset($_GET['registered']) ? 'Account created successfully! Please log in.' : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        
        // Log user successful login operation
        logActivity($pdo, $user['username'], 'READ', "User logged into the system successfully.");

        header("Location: index.php");
        exit();
    } else {
        $message = "Invalid username or password configuration.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Zelle’s Zephyr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
        .brand-font { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-[#f8f0e3] via-[#f4e7e7] to-[#e8ded2] flex items-center justify-center min-h-screen p-4">

<form method="POST" class="bg-[#fffcf9] p-10 md:p-12 rounded-[2.5rem] shadow-2xl border border-[#f3e9dc] w-full max-w-[450px] text-center transition-all">
    <h1 class="brand-font text-5xl text-[#5d4037] mb-2 italic">Zelle’s Zephyr</h1>
    <p class="text-sm uppercase tracking-[0.2em] text-[#b08968] mb-8 font-bold">Welcome Back</p>

    <?php if ($successMessage): ?>
        <p class="mb-4 text-emerald-600 font-bold text-sm bg-emerald-50 p-3 rounded-xl border border-emerald-100"><?= $successMessage ?></p>
    <?php endif; ?>

    <div class="space-y-5 text-left">
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold px-1">Username</label>
            <input type="text" name="username" placeholder="Username" required 
                   class="w-full mt-1.5 p-4 rounded-2xl border-2 border-[#eee2d5] focus:outline-none focus:border-[#8d775f] transition">
        </div>
        <div>
            <label class="text-xs uppercase text-[#8d775f] font-bold px-1">Password</label>
            <input type="password" name="password" placeholder="Password" required 
                   class="w-full mt-1.5 p-4 rounded-2xl border-2 border-[#eee2d5] focus:outline-none focus:border-[#8d775f] transition">
        </div>
    </div>

    <button type="submit" class="w-full mt-8 bg-[#8d775f] text-white py-4 rounded-2xl font-bold hover:bg-[#5d4037] transform active:scale-[0.98] transition shadow-lg">
        Log In
    </button>

    <?php if ($message): ?>
        <p class="text-rose-500 font-bold mt-4 text-sm bg-rose-50 p-3 rounded-xl"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <a href="register.php" class="block mt-6 text-xs uppercase tracking-widest text-[#b08968] font-bold hover:text-[#5d4037] transition">
        Create Account
    </a>
</form>

</body>
</html>