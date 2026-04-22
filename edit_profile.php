<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $bio = $_POST['biography'];
    
    $stmt = $pdo->prepare("UPDATE users SET name = ?, biography = ? WHERE id = ?");
    $stmt->execute([$name, $bio, $_SESSION['user_id']]);
    header("Location: dashboard.php");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<form method="POST">
    <input type="text" name="name" value="<?= $user['name'] ?>"><br>
    <textarea name="biography"><?= $user['biography'] ?></textarea><br>
    <button type="submit">Simpan Perubahan</button>
</form>