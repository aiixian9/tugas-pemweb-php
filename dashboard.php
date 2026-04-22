<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();

$stmtAll = $pdo->query("SELECT * FROM users");
$allUsers = $stmtAll->fetchAll(); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Profil Saya</h2>
    <p>Nama: <?= htmlspecialchars($currentUser['name']) ?></p>
    <p>Email: <?= htmlspecialchars($currentUser['email']) ?></p>
    <p>Bio: <?= htmlspecialchars($currentUser['biography']) ?></p>
    <a href="edit_profile.php">Edit Profil</a> | <a href="logout.php">Logout</a>

    <hr>

    <h3>Daftar Seluruh User</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama</th>
            <th>Email</th>
        </tr>
        <?php foreach ($allUsers as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>