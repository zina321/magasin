<?php
session_start();
require "connect_mysql.php";

// Vérifier si admin connecté
if(!isset($_SESSION['admin'])){
    die("Accès refusé ! <a href='login_admin.php'>Connexion admin</a>");
}

// Récupérer tous les utilisateurs
$clients = $conn->query("SELECT id, nom, email FROM utilisateur ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des clients</title>
    <style>body {
    font-family: 'Inter', sans-serif;
    background: #f7f9fc;
    padding: 20px;
}

table {
    border-collapse: collapse;
    width: 80%;
    margin: auto;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #1f8ef1;
    color: white;
}

tr:hover {
    background: #f0f8ff;
}
</style>
</head>
<body>
<h1>Liste des clients inscrits</h1>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Email</th>
    </tr>
    <?php foreach($clients as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['nom']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
