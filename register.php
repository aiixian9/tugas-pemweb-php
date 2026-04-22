<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $biography = $_POST['biography'];

    $sql = "INSERT INTO users (name, email, password, biography) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $email, $password, $biography])) {
        header("Location: login.php");
    }
}
?>
<form method="POST">
    <input type="text" name="name" placeholder="Nama" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <textarea name="biography" placeholder="Biografi"></textarea><br>
    <button type="submit">Daftar</button>
</form>