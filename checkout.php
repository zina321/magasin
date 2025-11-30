<?php
session_start();
require "connect_mysql.php";

/* ----------------- Vérifier connexion ----------------- */
if (!isset($_SESSION['user'])) {
    die("Vous devez être connecté pour passer commande. <a href='login.php'>Se connecter</a>");
}

/* ----------------- Vérifier panier ----------------- */
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    die("Votre panier est vide. <a href='index.php'>Retour au magasin</a>");
}

/* ----------------- Charger les produits ----------------- */
$productsDB = $conn->query("SELECT * FROM produit")->fetchAll(PDO::FETCH_ASSOC);
$products = [];
foreach ($productsDB as $p) {
    $products[$p['id_pdt']] = $p;
}

/* ----------------- Pré-remplir infos utilisateur ----------------- */
$nom_user = $_SESSION['user']['nom'] ?? '';
$email_user = $_SESSION['user']['email'] ?? '';

/* ----------------- Soumission du formulaire ----------------- */
$error = "";
$success = "";

if (isset($_POST['valider'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    $tel = trim($_POST['tel']);

    if (!$nom || !$email || !$adresse || !$tel) {
        $error = "Tous les champs sont obligatoires !";
    } else {
        // Récupérer id_client depuis session
        $stmt = $conn->prepare("SELECT id FROM client WHERE email = ?");
        $stmt->execute([$email]);
        $client = $stmt->fetch();
        if (!$client) {
            $error = "Client non trouvé ! <a href='register.php'>Créez un compte d'abord</a>.";
        } else {
            $id_client = $client['id'];

            // Calcul total + vérifier stock
            $total = 0;
            $items = [];
            foreach ($cart as $id => $q) {
                if (!isset($products[$id])) continue;
                $p = $products[$id];
                if ($p['quantite'] < $q) {
                    $error = "Stock insuffisant pour {$p['nom_pdt']} !";
                    break;
                }
                $subtotal = $p['prix'] * $q;
                $total += $subtotal;
                $items[] = [
                    'id_pdt' => $id,
                    'nom' => $p['nom_pdt'],
                    'prix' => $p['prix'],
                    'qte' => $q,
                    'subtotal' => $subtotal
                ];
            }

            // Enregistrement commande
            if ($error === "") {
                try {
                    $conn->beginTransaction();

                    // Insérer commande
                    $stmt = $conn->prepare("INSERT INTO commande (id_client, nom, adresse, tel, date_cmd, total) 
                                            VALUES (?, ?, ?, ?, NOW(), ?)");
                    $stmt->execute([$id_client, $nom, $adresse, $tel, $total]);
                    $id_cmd = $conn->lastInsertId();

                    // Insérer lignes commande et mettre à jour stock
                    $line = $conn->prepare("INSERT INTO ligne_commande (id_cmd, id_pdt, quantite) VALUES (?, ?, ?)");
                    $updateStock = $conn->prepare("UPDATE produit SET quantite = quantite - ? WHERE id_pdt = ?");

                    foreach ($items as $it) {
                        $line->execute([$id_cmd, $it['id_pdt'], $it['qte']]);
                        $updateStock->execute([$it['qte'], $it['id_pdt']]);
                    }

                    $conn->commit();
                    $_SESSION['cart'] = []; // Vider le panier
                    $success = "Commande validée ✔ Numéro : $id_cmd — Total : $total DT";

                } catch (Exception $e) {
                    $conn->rollBack();
                    $error = "Erreur lors de la validation : " . $e->getMessage();
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Paiement</title>
<style>
body { font-family: 'Inter', sans-serif; background: #f7f9fc; color: #0f1724; margin:0; padding:20px; }
h1 { text-align:center; margin-bottom:30px; }
form { background:#fff; padding:20px; border-radius:12px; max-width:500px; margin:auto; box-shadow:0 6px 18px rgba(18,38,63,0.08); }
form label { font-weight:600; display:block; margin-top:10px; }
form input { width:100%; padding:10px; margin-top:5px; border-radius:8px; border:1px solid #ccc; box-sizing:border-box; }
form button { width:100%; padding:12px; margin-top:20px; background:#1f8ef1; color:#fff; border:none; border-radius:8px; font-weight:700; cursor:pointer; transition:0.3s; }
form button:hover { background:#1669c1; }
ul { list-style:none; padding-left:0; margin-top:10px; }
ul li { padding:8px 0; border-bottom:1px solid #eee; }
ul li:last-child { border-bottom:none; }
p strong { font-weight:700; }
p[style*="color:green"] { text-align:center; font-size:18px; margin-bottom:20px; }
p[style*="color:red"] { text-align:center; font-size:16px; margin-bottom:20px; color:#e74c3c; }
@media (max-width:600px){ form{width:90%; padding:15px;} }
</style>
</head>
<body>

<h1>Finaliser votre commande</h1>

<?php if ($success !== ""): ?>
    <p style="color:green"><?= $success ?></p>
    <a href="index.php" style="display:block;text-align:center;margin-top:20px;">Retour au magasin</a>
<?php endif; ?>

<?php if ($error !== ""): ?>
    <p style="color:red"><?= $error ?></p>
<?php endif; ?>

<?php if ($success === ""): ?>
<form method="POST">

    <label>Nom complet :</label>
    <input type="text" name="nom" required value="<?= htmlspecialchars($nom_user) ?>">

    <label>Email :</label>
    <input type="email" name="email" required value="<?= htmlspecialchars($email_user) ?>">

    <label>Adresse :</label>
    <input type="text" name="adresse" required>

    <label>Téléphone :</label>
    <input type="text" name="tel" required>

    <h3>Résumé du panier :</h3>
    <ul>
        <?php 
        $total = 0;
        foreach ($cart as $id => $q) {
            $p = $products[$id];
            $prix = $p['prix'] * $q;
            $total += $prix;
            echo "<li>" . htmlspecialchars($p['nom_pdt']) . " — Qté : $q — $prix DT</li>";
        }
        ?>
    </ul>

    <p><strong>Total : <?= $total ?> DT</strong></p>

    <button type="submit" name="valider">Valider la commande</button>
</form>
<?php endif; ?>

</body>
</html>
