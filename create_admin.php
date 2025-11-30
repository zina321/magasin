<?php
require "connect_mysql.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom   = trim($_POST["nom"]);
    $email = trim($_POST["email"]);
    $pass  = trim($_POST["password"]);

    // Vérifier si email existe
    $check = $conn->prepare("SELECT id FROM utilisateur WHERE email = :email");
    $check->execute([":email" => $email]);

    if ($check->fetch()) {
        $message = "<span style='color:red;'>❌ Cet email existe déjà</span>";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilisateur (nom, email, mot_de_pass, role) 
                VALUES (:nom, :email, :pass, 'admin')";

        $stmt = $conn->prepare($sql);

        if ($stmt->execute([
            ":nom" => $nom,
            ":email" => $email,
            ":pass" => $hashed
        ])) {
            $message = "<span style='color:green;'>✔ Admin créé avec succès</span>";
        } else {
            $message = "<span style='color:red;'>❌ Erreur lors de la création</span>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Admin</title>
</head>
<body>

<h1>➕ Créer un Administrateur</h1>

<?php if ($message) echo "<p>$message</p>"; ?>

<form method="POST">
    <label>Nom :</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Créer Admin</button>
</form>

</body>
</html>
