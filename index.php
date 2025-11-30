<?php
session_start();
require "connect_mysql.php";

/* -------------------- FETCH PRODUITS -------------------- */
$req = $conn->query("SELECT * FROM produit ORDER BY id_pdt DESC");
$productsDB = $req->fetchAll(PDO::FETCH_ASSOC);

$products = [];
foreach ($productsDB as $p) {
    $image = (!empty($p['image'])) ? "uploads/" . $p['image'] : "uploads/default.png";

    $products[$p['id_pdt']] = [
        "name" => $p['nom_pdt'],
        "price" => $p['prix'],
        "image" => $image,
        "description" => $p['description_pdt']
    ];
}

/* -------------------- PANIER -------------------- */
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
$cart =& $_SESSION['cart'];

/* -------------------- AJOUT AU PANIER -------------------- */
$message_cart = "";
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user'])) {
        // Utilisateur non connecté
        $message_cart = "Vous devez être connecté pour ajouter au panier !";
    } else {
        $id = intval($_POST['product_id']);
        $qty = max(1, intval($_POST['qty']));
        if (isset($products[$id])) {
            if (!isset($cart[$id])) $cart[$id] = 0;
            $cart[$id] += $qty;
        }
    }
}

/* -------------------- SUPPRESSION -------------------- */
if (isset($_POST['remove_from_cart'])) {
    if (isset($_SESSION['user'])) {
        $id = intval($_POST['product_id']);
        unset($cart[$id]);
    } else {
        $message_cart = "Vous devez être connecté pour modifier le panier !";
    }
}

/* -------------------- VIDER -------------------- */
if (isset($_POST['clear_cart'])) {
    if (isset($_SESSION['user'])) {
        $cart = [];
    } else {
        $message_cart = "Vous devez être connecté pour vider le panier !";
    }
}

/* -------------------- RECHERCHE -------------------- */
$search = isset($_GET['q']) ? trim($_GET['q']) : "";
$filtered = array_filter($products, function($p) use ($search) {
    return $search === "" || stripos($p["name"], $search) !== false;
});

/* -------------------- TOTAL -------------------- */
$total = 0;
foreach ($cart as $id => $qty) {
    if (isset($products[$id])) {
        $total += $products[$id]['price'] * $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Accueil - Magasin</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Magasin</h1>

    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Recherche..." value="<?= htmlspecialchars($search) ?>">
        <button>🔍</button>
    </form>

    <div class="cart-info">
        🛒 <?= array_sum($cart) ?> article(s) — <strong><?= $total ?> DT</strong>
    </div>

    <?php if (isset($_SESSION['user'])): ?>
        <div class="user-box">
            Bonjour, <strong><?= $_SESSION['user']['nom'] ?></strong> |
            <a href="logout.php" class="logout-btn">Déconnexion</a>
        </div>
    <?php else: ?>
        <div class="user-box">
            <a href="login.php" class="login-btn" style="margin-right:10px;">Se connecter</a>
            <a href="register.php" class="register-btn">S'inscrire</a>
        </div>
    <?php endif; ?>
</header>


<?php if (!empty($message_cart)): ?>
    <p class="error" style="text-align:center; margin:15px 0; color:red;"><?= $message_cart ?></p>
<?php endif; ?>

<!-- ---------------- PRODUITS ---------------- -->
<div class="products">
<?php foreach ($filtered as $id => $p): ?>
    <div class="product-card">

        <img src="<?= $p['image'] ?>" alt="produit">

        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p><?= $p['price'] ?> DT</p>

        <button onclick="showDetails(<?= $id ?>)" class="btn-view">Voir</button>

        <?php if (isset($_SESSION['user'])): ?>
            <form method="POST" class="add-form">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <input type="number" name="qty" value="1" min="1">
                <button name="add_to_cart" class="btn-add">Ajouter</button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn-add" style="text-decoration:none;">Se connecter pour acheter</a>
        <?php endif; ?>

    </div>
<?php endforeach; ?>
</div>

<!-- -------------------- MODAL -------------------- -->
<div id="modal" class="modal hidden">
    <div class="modal-content" id="modal-content"></div>
    <button onclick="closeModal()" class="close-btn">Fermer</button>
</div>

<!-- -------------------- PANIER -------------------- -->
<div class="cart">
    <h2>🛒 Mon Panier</h2>

    <?php if (empty($cart)): ?>
        <p>Panier vide.</p>
    <?php else: ?>
        <?php foreach ($cart as $id => $qty): ?>
            <div class="cart-item">
                <img src="<?= $products[$id]['image'] ?>" width="50">
                <span><?= $products[$id]['name'] ?> — <?= $products[$id]['price'] ?> DT × <?= $qty ?></span>

                <?php if (isset($_SESSION['user'])): ?>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <button name="remove_from_cart" class="remove-btn">X</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <p><strong>Total : <?= $total ?> DT</strong></p>

        <?php if (isset($_SESSION['user'])): ?>
            <form method="POST">
                <button name="clear_cart" class="clear-btn">Vider</button>
            </form>
            <form action="checkout.php" method="GET">
                <button class="btn-checkout">Passer au paiement</button>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>


<script>
const PRODUCTS = <?= json_encode($products, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="script.js"></script>

</body>
</html>
