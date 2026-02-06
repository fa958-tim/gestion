<?php
// Emplacement du fichier de données
$file = "data.json";

/**
 * Fonction pour charger les tâches depuis le fichier JSON
 */
function chargerTaches($file) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
        return [];
    }
    $json = file_get_contents($file);
    return json_decode($json, true) ?? [];
}

/**
 * Fonction pour sauvegarder les tâches dans le fichier JSON
 */
function sauvegarderTaches($file, $data) {
    // array_values permet de réindexer le tableau après une suppression
    file_put_contents($file, json_encode(array_values($data), JSON_PRETTY_PRINT));
}

// Initialisation des données pour l'utiliser dans les autres fichiers
$data = chargerTaches($file);
?>