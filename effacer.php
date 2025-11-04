<?php
$fichier = 'evenements.txt';

// Vérifie si le fichier existe
if (file_exists($fichier)) {
    // Efface le contenu (en écrivant une chaîne vide)
    if (file_put_contents($fichier, '') !== false) {
        echo "✅ Le fichier a été effacé avec succès.";
    } else {
        http_response_code(500);
        echo "❌ Erreur : impossible d’effacer le fichier.";
    }
} else {
    echo "ℹ️ Le fichier n’existe pas encore.";
}
?>