<?php
// Informations de connexion
$username = "hr";        // utilisateur Oracle
$password = "hr";        // mot de passe Oracle
$connection_string = "localhost"; 
// Exemple : "localhost:1521/ORCL" ou "192.168.1.10:1521/XE"

// Tentative de connexion
$conn = oci_connect($username, $password, $connection_string);

if (!$conn) {
    $e = oci_error();
    echo "❌ Erreur connexion : " . $e['message'];
    exit();
}

echo "✅ Connexion Oracle réussie !<br>";

// Exemple requête
$sql = "SELECT * FROM employees";
$stid = oci_parse($conn, $sql);
oci_execute($stid);

while (($row = oci_fetch_assoc($stid)) != false) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}

// Libération
oci_free_statement($stid);
oci_close($conn);
?>
