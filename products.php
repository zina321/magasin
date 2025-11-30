<?php
session_start();
if (!isset($_SESSION["admin"])) { header("Location: admin_login.php"); exit; }
require "connect_mysql.php";

/* -------------------------
   UPLOAD FUNCTION
-------------------------- */
function uploadImage($file){
    if (!empty($file['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $imageName = time() . "_" . basename($file['name']);
        $targetPath = $targetDir . $imageName;

        move_uploaded_file($file['tmp_name'], $targetPath);
        return $imageName;
    }
    return null;
}

/* -------------------------
   ADD PRODUCT
-------------------------- */
if (isset($_POST['add'])) {
    $nom = trim($_POST['nom_pdt']);
    $desc = trim($_POST['description_pdt']);
    $prix = floatval($_POST['prix']);
    $qte = intval($_POST['quantite']);

    // upload
    $image = uploadImage($_FILES['image']);

    $stmt = $conn->prepare("INSERT INTO produit (nom_pdt, description_pdt, prix, quantite, image)
                           VALUES (:nom, :desc, :prix, :qte, :img)");
    $stmt->execute([
        ":nom"=>$nom, 
        ":desc"=>$desc,
        ":prix"=>$prix,
        ":qte"=>$qte,
        ":img"=>$image
    ]);

    header("Location: products.php");
    exit;
}

/* -------------------------
   DELETE PRODUCT
-------------------------- */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    // نحذف الصورة من الجهاز
    $get = $conn->prepare("SELECT image FROM produit WHERE id_pdt = ?");
    $get->execute([$id]);
    $old = $get->fetch();

    if ($old && $old['image'] && file_exists("uploads/".$old['image'])) {
        unlink("uploads/".$old['image']);
    }

    $stmt = $conn->prepare("DELETE FROM produit WHERE id_pdt = :id");
    $stmt->execute([":id"=>$id]);
    header("Location: products.php");
    exit;
}

/* -------------------------
   EDIT PRODUCT
-------------------------- */
if (isset($_POST['edit'])) {

    $id = intval($_POST['id_pdt']);
    $nom = trim($_POST['nom_pdt']);
    $desc = trim($_POST['description_pdt']);
    $prix = floatval($_POST['prix']);
    $qte = intval($_POST['quantite']);

    // رفع صورة جديدة؟
    $newImage = uploadImage($_FILES['image']);

    if ($newImage) {
        // نحذف القديمة
        $get = $conn->prepare("SELECT image FROM produit WHERE id_pdt=?");
        $get->execute([$id]);
        $old = $get->fetch();

        if ($old && $old['image'] && file_exists("uploads/".$old['image'])) {
            unlink("uploads/".$old['image']);
        }

        $stmt = $conn->prepare("UPDATE produit 
            SET nom_pdt=:nom, description_pdt=:desc, prix=:prix, quantite=:qte, image=:img
            WHERE id_pdt=:id");

        $stmt->execute([
            ":nom"=>$nom,
            ":desc"=>$desc,
            ":prix"=>$prix,
            ":qte"=>$qte,
            ":img"=>$newImage,
            ":id"=>$id
        ]);

    } else {

        // تعديل بدون صورة
        $stmt = $conn->prepare("UPDATE produit 
            SET nom_pdt=:nom, description_pdt=:desc, prix=:prix, quantite=:qte
            WHERE id_pdt=:id");

        $stmt->execute([
            ":nom"=>$nom,
            ":desc"=>$desc,
            ":prix"=>$prix,
            ":qte"=>$qte,
            ":id"=>$id
        ]);
    }

    header("Location: products.php");
    exit;
}

/* -------------------------
   FETCH PRODUCTS
-------------------------- */
$produits = $conn->query("SELECT * FROM produit ORDER BY id_pdt DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Gestion Produits</title></head>
<body>

<h1>Gestion des produits</h1>
<a href="dashboard.php">← Retour</a><br><br>

<h2>Ajouter produit</h2>
<form method="POST" enctype="multipart/form-data">
    <input name="nom_pdt" placeholder="Nom" required><br>
    <textarea name="description_pdt" placeholder="Description"></textarea><br>
    <input name="prix" type="number" step="0.01" placeholder="Prix" required><br>
    <input name="quantite" type="number" placeholder="Quantité" required><br>
    <input type="file" name="image"><br>
    <button name="add" type="submit">Ajouter</button>
</form>

<hr>

<h2>Produits</h2>
<table border="1" cellpadding="6">
<tr>
    <th>ID</th><th>Nom</th><th>Prix</th><th>Quantité</th><th>Image</th><th>Actions</th>
</tr>

<?php foreach($produits as $p): ?>
<tr>
    <td><?= $p['id_pdt'] ?></td>
    <td><?= htmlspecialchars($p['nom_pdt']) ?></td>
    <td><?= $p['prix'] ?></td>
    <td><?= $p['quantite'] ?></td>
    <td>
        <?php if ($p['image']): ?>
            <img src="uploads/<?= $p['image'] ?>" width="70">
        <?php endif; ?>
    </td>
    <td>
        <a href="?delete=<?= $p['id_pdt'] ?>" onclick="return confirm('Supprimer?')">Supprimer</a> |
        <button onclick="populateEdit(
            <?= $p['id_pdt'] ?>,
            '<?= addslashes($p['nom_pdt']) ?>',
            '<?= addslashes($p['description_pdt']) ?>',
            <?= $p['prix'] ?>,
            <?= $p['quantite'] ?>
        )">Modifier</button>
    </td>
</tr>
<?php endforeach; ?>
</table>

<hr>

<h2>Modifier produit</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_pdt" id="e_id">
    <input name="nom_pdt" id="e_nom" placeholder="Nom" required><br>
    <textarea name="description_pdt" id="e_desc"></textarea><br>
    <input name="prix" id="e_prix" type="number" step="0.01" required><br>
    <input name="quantite" id="e_qte" type="number" required><br>
    <input type="file" name="image"><br>
    <button name="edit" type="submit">Enregistrer</button>
</form>

<script>
function populateEdit(id, nom, desc, prix, qte){
    document.getElementById('e_id').value = id;
    document.getElementById('e_nom').value = nom;
    document.getElementById('e_desc').value = desc;
    document.getElementById('e_prix').value = prix;
    document.getElementById('e_qte').value = qte;
    window.scrollTo(0, document.body.scrollHeight);
}
</script>

</body>
</html>
