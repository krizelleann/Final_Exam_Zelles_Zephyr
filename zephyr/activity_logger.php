<?php
function logActivity($pdo, $username, $action, $description)
{
    if (!$username) {
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO activity_logs (username, action_type, description)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $username,
        $action,
        $description
    ]);
}
?>