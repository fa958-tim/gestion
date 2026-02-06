<?php
// On inclut impérativement config.php pour avoir accès à $file, $data et sauvegarderTaches
include 'config.php';

// On vérifie que le formulaire a bien été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération des données avec valeurs par défaut
    $titre = $_POST['titre'] ?? 'Sans titre';
    $description = $_POST['description'] ?? '';
    $priorite = $_POST['priorite'] ?? 'basse';
    $date_limite = $_POST['date_limite'] ?? '';

    // Création de la nouvelle tâche
    $nouvelleTache = [
        "id" => uniqid(), 
        "titre" => htmlspecialchars($titre), // Sécurité contre les scripts malveillants
        "description" => htmlspecialchars($description),
        "priorite" => $priorite,
        "statut" => "à faire",
        "date_limite" => $date_limite
    ];

    // On ajoute la tâche au tableau global $data (qui vient de config.php)
    $data[] = $nouvelleTache;

    // Enregistrement dans data.json
    // Note : Pas d'espace entre le nom de la fonction et la parenthèse
    sauvegarderTaches($file, $data);
}

// Redirection immédiate vers l'accueil
header("Location: index.php");
exit();
?>