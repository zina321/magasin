<?php
session_start();
if (!isset($_SESSION["admin"])) { header("Location: admin_login.php"); exit; }
require "connect_mysql.php";
if (!isset($_GET['id_cmd'])) die("ID manquant");
$id = (int)$_GET['id_cmd'];

$cmd = $conn->prepare("SELECT c.*, u.nom, u.email FROM commande c JOIN utilisateur u ON c.id_client=u.id WHERE c.id_cmd = :id");
$cmd->execute([":id"=>$id]);
$c = $cmd->fetch();
if (!$c) die("Commande introuvable");

$lines = $conn->prepare("SELECT l.*, p.nom_pdt, p.prix FROM ligne_commande l JOIN produit p ON l.id_pdt=p.id_pdt WHERE l.id_cmd=:id");
$lines->execute([":id"=>$id]);
$items = $lines->fetchAll();
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Commande #<?= $c['id_cmd'] ?></title></head><body>
<h1>Commande #<?= $c['id_cmd'] ?></h1>
<p>Client: <?= htmlspecialchars($c['nom']) ?> (<?= $c['email'] ?>)</p>
<p>Date: <?= $c['date_cmd'] ?></p>
<table border="1" cellpadding="6">
<tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th></tr>
<?php $total=0; foreach($items as $it): $st = $it['prix']*$it['quantite']; $total += $st; ?>
<tr>
  <td><?= htmlspecialchars($it['nom_pdt']) ?></td>
  <td><?= $it['prix'] ?></td>
  <td><?= $it['quantite'] ?></td>
  <td><?= $st ?></td>
</tr>
<?php endforeach; ?>
</table>
<h3>Total: <?= $total ?> DT</h3>
<a href="orders.php">← Retour</a>
</body></html>
