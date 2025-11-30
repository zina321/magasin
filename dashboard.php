<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}
require "connect_mysql.php";

// Statistiques
$low_stock = $conn->query("SELECT * FROM produit WHERE quantite < 5")->fetchAll();
$cmd_count = $conn->query("SELECT COUNT(*) FROM commande")->fetchColumn();
$prod_count = $conn->query("SELECT COUNT(*) FROM produit")->fetchColumn();

// Liste des clients
$clients = $conn->query("SELECT id, nom, email FROM utilisateur ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f7f9fc;
    color: #0f1724;
    margin: 0;
    padding: 20px;
}
h1, h2 {
    text-align: center;
}
.stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    margin-bottom: 30px;
}
.stats p {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}
.low-stock p {
    color: red;
    text-align: center;
}
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}
table th, table td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #eee;
}
table th {
    background: #1f8ef1;
    color: white;
}
a {
    display: inline-block;
    margin: 10px;
    text-decoration: none;
    padding: 8px 12px;
    background: #1f8ef1;
    color: #fff;
    border-radius: 6px;
}
a:hover {
    background: #1669c1;
}
</style>
</head>
<body>

<h1>Dashboard Admin</h1>

<div class="stats">
    <p>Total Produits : <?= $prod_count ?></p>
    <p>Total Commandes : <?= $cmd_count ?></p>
</div>

<h2>⚠ Produits en stock faible</h2>
<div class="low-stock">
<?php foreach ($low_stock as $p): ?>
    <p><?= htmlspecialchars($p["nom_pdt"]) ?> — Stock: <?= (int)$p["quantite"] ?></p>
<?php endforeach; ?>
</div>

<h2>Liste des clients inscrits</h2>
<table>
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

<div style="text-align:center; margin-top:20px;">
    <a href="products.php">📦 Gestion produits</a>
    <a href="orders.php">🧾 Commandes</a>
    <a href="logout.php">🚪 Déconnexion</a>
</div>

</body>
</html>
