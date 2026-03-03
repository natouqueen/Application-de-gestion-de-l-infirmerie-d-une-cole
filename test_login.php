<?php
// Script de test pour vérifier la connexion à la base de données et la connexion

require_once 'config/db.php';

echo "<h2>Test de connexion</h2>";

// Test de connexion à la base
echo "<h3>1. Test de connexion à la base de données</h3>";
try {
    echo "Connexion OK<br>";
    echo "Base de données: " . DB_NAME . "<br>";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "<br>";
}

// Test de recherche de l'infirmière
echo "<h3>2. Recherche de l'infirmière ABENA</h3>";
$stmt = $pdo->prepare("SELECT * FROM infirmiere WHERE nom = ?");
$stmt->execute(['ABENA']);
$infirmiere = $stmt->fetch();

if ($infirmiere) {
    echo "Infirmière trouvée!<br>";
    echo "ID: " . $infirmiere['idInfirmiere'] . "<br>";
    echo "Nom: " . $infirmiere['nom'] . "<br>";
    echo "Prénom: " . $infirmiere['prenom'] . "<br>";
    echo "Mot de passe dans la DB: " . $infirmiere['mot_de_passe'] . "<br>";
    
    // Test de mot de passe
    $mdp_test = '123456';
    echo "<h3>3. Test du mot de passe</h3>";
    echo "Mot de passe entré: $mdp_test<br>";
    
    // Vérifier si hashé
    $info = password_get_info($infirmiere['mot_de_passe']);
    echo "Algo du hash: " . $info['algo'] . " (0 = non hashé)<br>";
    
    if (password_verify($mdp_test, $infirmiere['mot_de_passe'])) {
        echo "<strong style='color:green'>✓ Mot de passe correct (hash vérifié)</strong><br>";
    } else {
        echo "Hash échoué, essais en texte brut...<br>";
        if ($mdp_test === $infirmiere['mot_de_passe']) {
            echo "<strong style='color:green'>✓ Mot de passe correct (texte brut)</strong><br>";
        } else {
            echo "<strong style='color:red'>✗ Mot de passe incorrect</strong><br>";
        }
    }
} else {
    echo "Infirmière ABENA non trouvée!<br>";
    
    // Lister toutes les infirmières
    echo "<h3>Liste des infirmières dans la base:</h3>";
    $stmt = $pdo->query("SELECT * FROM infirmiere");
    while ($row = $stmt->fetch()) {
        echo "- " . $row['nom'] . " " . $row['prenom'] . "<br>";
    }
}
?>
