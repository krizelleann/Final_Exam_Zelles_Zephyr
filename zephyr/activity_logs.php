<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'db_connect.php';

$stmt = $pdo->query("SELECT * FROM activity_logs ORDER BY created_at DESC");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Operational Logs Archive Workspace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Quicksand', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f0e3] p-6 md:p-10 min-h-screen text-slate-800">

<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between border-b-2 border-[#eee2d5] pb-6 mb-8 gap-4">
        <div>
            <h1 class="text-4xl font-bold text-[#5d4037]">Central Activity Log Auditing Architecture</h1>
            <p class="text-sm text-gray-500 mt-1">Immutable execution history traces mapped against explicit system operators.</p>
        </div>
        <a href="index.php" class="inline-flex items-center justify-center bg-[#8d775f] hover:bg-[#5d4037] text-white px-6 py-3 rounded-xl font-bold text-sm shadow transition-colors">
            ← Return to Control Console
        </a>
    </div>

    <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-2xl mb-6 text-sm flex items-center gap-3">
        <span class="text-base">🔒</span>
        <p><strong>System Policy Compliance Warning Vector:</strong> Operations logged into this archive ledger workspace are completely immutable. Modifying, correcting, editing, or truncating log arrays is restricted across all protocol boundaries.</p>
    </div>

    <div class="bg-white border border-[#f3e9dc] shadow-xl rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f4e7e7] text-[#5d4037] font-bold text-xs uppercase tracking-wider border-b border-[#e8ded2]">
                        <th class="p-4">Execution Operator Identity</th>
                        <th class="p-4 text-center">Operation Type Flag</th>
                        <th class="p-4 w-1/2">Descriptive Activity Metadata Context Trace</th>
                        <th class="p-4 text-right">Chronological Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-gray-50/70 transition-colors">
                                <td class="p-4 font-bold text-gray-700">
                                    <span class="inline-block bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md border text-xs font-mono font-bold">@<?= htmlspecialchars($log['username']) ?></span>
                                </td>
                                <td class="p-4 text-center">
                                    <?php 
                                    $tagClass = 'bg-gray-100 text-gray-700';
                                    if ($log['action_type'] === 'CREATE') $tagClass = 'bg-emerald-100 text-emerald-800 border-emerald-200';
                                    if ($log['action_type'] === 'UPDATE') $tagClass = 'bg-amber-100 text-amber-800 border-amber-200';
                                    if ($log['action_type'] === 'DELETE') $tagClass = 'bg-rose-100 text-rose-800 border-rose-200';
                                    if ($log['action_type'] === 'READ') $tagClass = 'bg-blue-100 text-blue-800 border-blue-200';
                                    ?>
                                    <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-md border <?= $tagClass ?>">
                                        <?= htmlspecialchars($log['action_type']) ?>
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600 font-medium leading-relaxed">
                                    <?= htmlspecialchars($log['description']) ?>
                                </td>
                                <td class="p-4 text-right font-mono text-xs text-gray-400 font-bold">
                                    <?= $log['created_at'] ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="p-10 text-center text-gray-400 font-medium">
                                Database telemetry log matrices contain no historical data row history elements.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>