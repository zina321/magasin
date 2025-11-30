<?php
session_start();
if (!isset($_SESSION["admin"])) { header("Location: admin_login.php"); exit; }
require "connect_mysql.php";

// Liste commandes
$cmds = $conn->query("SELECT c.*, u.nom AS client_nom FROM commande c JOIN utilisateur u ON c.id_client = u.id ORDER BY c.date_cmd DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Gestion Commandes</title></head>
<body>
<h1>Commandes</h1>
<a href="dashboard.php">← Retour</a><br><br>

<table border="1" cellpadding="6">
<tr><th>ID</th><th>Client</th><th>Date</th><th>Total</th><th>Actions</th></tr>
<?php foreach($cmds as $c): ?>
<tr>
  <td><?= $c['id_cmd'] ?></td>
  <td><?= htmlspecialchars($c['client_nom']) ?></td>
  <td><?= $c['date_cmd'] ?></td>
  <td><?= $c['total'] ?> DT</td>
  <td>
    <a href="order_view.php?id_cmd=<?= $c['id_cmd'] ?>">Voir</a> |
    <a href="invoice.php?id_cmd=<?= $c['id_cmd'] ?>" target="_blank">Imprimer</a>
  </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
