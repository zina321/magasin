<?php
session_start();
require "connect_mysql.php";

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$email || !$password) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $conn->prepare("SELECT id, nom, mot_de_pass, role FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_pass'])) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_role'] = $user['role'];

            // Redirection selon rôle
            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 style="text-align:center;">Connexion</h1>

<div style="max-width:400px;margin:auto;padding:20px;background:white;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">

<?php if ($error) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

<form method="POST">
    <label>Email :</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe :</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Se connecter</button>
</form>

<p style="text-align:center;margin-top:15px;">Pas de compte ? <a href="register.php">S'inscrire</a></p>

</div>
</body>
</html>
