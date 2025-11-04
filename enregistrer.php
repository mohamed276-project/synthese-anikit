<?php
// Récupération des données du formulaire
$heure = $_POST['heure'] ?? '';
$evenement = $_POST['evenement'] ?? '';
$remarque = $_POST['remarque'] ?? '';

// Vérification des champs obligatoires
if (empty($heure) || empty($evenement)) {
    http_response_code(400);
    echo "Les champs 'heure' et 'événement' sont obligatoires.";
    exit;
}

// Construction de la ligne à écrire
$ligne = "$heure;$evenement";
if (!empty($remarque)) {
    $ligne .= ";$remarque";
}
$ligne .= "\n";

// Chemin du fichier (dans le même dossier que le script)
$fichier = 'evenements.txt';

// Tentative d’écriture (ajout à la fin du fichier)
if (file_put_contents($fichier, $ligne, FILE_APPEND | LOCK_EX)) {
    echo "Événement ajouté avec succès !";
} else {
    http_response_code(500);
    echo "Erreur : impossible d’écrire dans le fichier.";
}
?>
