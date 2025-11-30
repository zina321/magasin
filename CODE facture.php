<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

session_start();
require "connect_mysql.php";   // ✔ MySQL au lieu de Oracle

/* 1. Vérifier id_cmd */
if (!isset($_GET['id_cmd'])) {
    die("Commande non trouvée");
}

$id_cmd = intval($_GET['id_cmd']);

/* 2. Charger la commande */
$req = $conn->prepare("
    SELECT c.id_cmd, c.date_cmd, u.nom AS client_nom, u.email AS client_email
    FROM commande c
    JOIN utilisateur u ON c.id_client = u.id
    WHERE c.id_cmd = :id
");
$req->execute([":id" => $id_cmd]);
$cmd = $req->fetch();

if (!$cmd) die("Commande introuvable");

/* 3. Récupérer les lignes */
$req = $conn->prepare("
    SELECT l.quantite, p.nom_pdt, p.prix
    FROM ligne_commande l
    JOIN produit p ON l.id_pdt = p.id_pdt
    WHERE l.id_cmd = :id
");
$req->execute([":id" => $id_cmd]);
$lines = $req->fetchAll();

/* ----- TEMPLATE FACTURE HTML ----- */
$html = "
<h1 style='text-align:center;'>FACTURE</h1>
<p>
<strong>Client :</strong> {$cmd['client_nom']}<br>
<strong>Email :</strong> {$cmd['client_email']}<br>
<strong>Date :</strong> {$cmd['date_cmd']}<br>
<strong>N° Commande :</strong> {$cmd['id_cmd']}
</p>

<table width='100%' border='1' cellspacing='0' cellpadding='8'>
<tr>
    <th>Produit</th>
    <th>Prix (DT)</th>
    <th>Quantité</th>
    <th>Total</th>
</tr>";

$total = 0;

foreach ($lines as $l) {
    $sous_total = $l['prix'] * $l['quantite'];
    $total += $sous_total;

    $html .= "
    <tr>
        <td>{$l['nom_pdt']}</td>
        <td>{$l['prix']}</td>
        <td>{$l['quantite']}</td>
        <td>$sous_total</td>
    </tr>";
}

$html .= "
</table>
<h2>Total général : $total DT</h2>";

/* ----- DOMPDF ----- */
$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4');
$dompdf->render();

/* Télécharger PDF */
$dompdf->stream("facture_$id_cmd.pdf", ["Attachment" => 1]);
?>
