<?php
// On inclut la configuration pour charger $data et le fichier JSON
include 'config.php';

// --- LOGIQUE DES FILTRES ---
$search = $_GET['search'] ?? '';
$filtreStatut = $_GET['statut'] ?? '';
$filtrePriorite = $_GET['priorite'] ?? '';

$tachesFiltrees = array_filter($data, function ($tache) use ($search, $filtreStatut, $filtrePriorite) {
    if ($search && !str_contains(strtolower($tache['titre'] . $tache['description']), strtolower($search))) return false;
    if ($filtreStatut && $tache['statut'] !== $filtreStatut) return false;
    if ($filtrePriorite && $tache['priorite'] !== $filtrePriorite) return false;
    return true;
});

// --- LOGIQUE DES STATISTIQUES ---
$total = count($data);
$terminees = count(array_filter($data, fn($t) => ($t['statut'] ?? '') === 'terminée'));
$retard = count(array_filter($data, fn($t) => 
    ($t['statut'] ?? '') !== 'terminée' && isset($t['date_limite']) && strtotime($t['date_limite']) < time()
));
$pourcentage = $total ? round(($terminees / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <style>
        /* Styles Généraux */
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f8f9fa; color: #333; margin: 0; padding: 20px; }
        h1 { text-align: center; color: #222; margin-bottom: 30px; }
        h2 { font-size: 1.4rem; margin-top: 40px; border-bottom: 2px solid #dee2e6; padding-bottom: 10px; }

        /* Formulaire d'Ajout (Le bloc bleu de l'image) */
        .container-form { max-width: 800px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .form-header { background: #0033cc; color: #fff; padding: 15px 20px; font-weight: bold; font-size: 1.1rem; }
        .form-body { padding: 25px; }
        
        label { display: block; margin-bottom: 5px; font-weight: 500; color: #555; }
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 1rem; }
        
        .btn-add { background: #006400; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-add:hover { background: #004d00; }

        /* Filtres */
        .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 20px; }
        .filter-bar input, .filter-bar select { margin-bottom: 0; width: auto; min-width: 180px; }

        /* Grille des Cartes */
        .task-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-top: 20px; }
        .task-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; border: 1px solid #eee; }
        .task-card h3 { margin: 0 0 10px 0; font-size: 1.2rem; }
        .task-card p { color: #666; font-size: 0.95rem; margin-bottom: 20px; flex-grow: 1; }

        /* Badges de Statut */
        .badge { display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; margin-bottom: 10px; width: fit-content; }
        .st-afaire { background: #e9ecef; color: #495057; }
        .st-cours { background: #ffc107; color: #856404; }
        .st-terminee { background: #198754; color: #fff; }
        .retard { color: #d63031; font-weight: bold; font-size: 0.8rem; }

        /* Actions */
        .card-actions { border-top: 1px solid #eee; padding-top: 15px; display: flex; gap: 10px; }
        .btn-edit { background: #0033cc; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-size: 0.9rem; font-weight: 500; }
        .btn-del { background: #d63031; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; font-size: 0.9rem; font-weight: 500; }

        /* Statistiques (Section du bas) */
        .stats-section { background: #fff; padding: 30px; border-radius: 12px; margin-top: 50px; box-shadow: 0 -5px 20px rgba(0,0,0,0.03); }
        .stats-grid { display: flex; justify-content: space-around; text-align: center; }
        .stat-box h4 { margin: 0; color: #777; font-size: 0.9rem; text-transform: uppercase; }
        .stat-box div { font-size: 2rem; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>

    <h1>Gestion des Tâches</h1>

    <div class="container-form">
        <div class="form-header">Ajouter une tâche</div>
        <div class="form-body">
            <form action="add.php" method="POST">
                <label>Titre</label>
                <input type="text" name="titre" placeholder="Entrez le titre" required>
                
                <label>Description</label>
                <textarea name="description" placeholder="Détails de la tâche..." rows="3"></textarea>
                
                <div style="display: flex; gap: 20px;">
                    <div style="flex: 1;">
                        <label>Priorité</label>
                        <select name="priorite">
                            <option value="basse">Priorité Basse</option>
                            <option value="moyenne">Priorité Moyenne</option>
                            <option value="haute">Priorité Haute</option>
                        </select>
                    </div>
                    <div style="flex: 1;">
                        <label>Date limite</label>
                        <input type="date" name="date_limite" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-add">Ajouter la tâche</button>
            </form>
        </div>
    </div>

    <h2>Recherche & filtres</h2>
    <form method="GET" class="filter-bar">
        <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
        <select name="statut">
            <option value="">Tous les statuts</option>
            <option value="à faire" <?= $filtreStatut == 'à faire' ? 'selected' : '' ?>>À faire</option>
            <option value="en cours" <?= $filtreStatut == 'en cours' ? 'selected' : '' ?>>En cours</option>
            <option value="terminée" <?= $filtreStatut == 'terminée' ? 'selected' : '' ?>>Terminée</option>
        </select>
        <button type="submit" class="btn-edit" style="border:none; cursor:pointer;">Filtrer</button>
        <a href="index.php" style="font-size: 0.9rem; color: #0033cc;">Réinitialiser</a>
    </form>

    <h2>Liste des tâches</h2>
    <div class="task-grid">
        <?php foreach ($tachesFiltrees as $t): ?>
            <div class="task-card">
                <h3><?= htmlspecialchars($t['titre']) ?></h3>
                <p><?= htmlspecialchars($t['description']) ?></p>
                
                <?php 
                    $classeStatut = 'st-afaire';
                    if ($t['statut'] == 'en cours') $classeStatut = 'st-cours';
                    if ($t['statut'] == 'terminée') $classeStatut = 'st-terminee';
                ?>
                <span class="badge <?= $classeStatut ?>"><?= ucfirst($t['statut']) ?></span>

                <div style="font-size: 0.85rem; color: #888; margin-bottom: 15px;">
                    Échéance : <?= $t['date_limite'] ?>
                    <?php if ($t['statut'] !== 'terminée' && strtotime($t['date_limite']) < time()): ?>
                        <span class="retard"> | ⚠ En retard</span>
                    <?php endif; ?>
                </div>

                <div class="card-actions">
                    <a href="update.php?id=<?= $t['id'] ?>" class="btn-edit">Modifier</a>
                    <a href="delete.php?id=<?= $t['id'] ?>" class="btn-del" onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="stats-section">
        <div class="stats-grid">
            <div class="stat-box"><h4>Total</h4><div><?= $total ?></div></div>
            <div class="stat-box"><h4>Terminées</h4><div style="color: #198754;"><?= $terminees ?></div></div>
            <div class="stat-box"><h4>Progression</h4><div style="color: #0033cc;"><?= $pourcentage ?>%</div></div>
            <div class="stat-box"><h4>En retard</h4><div style="color: #d63031;"><?= $retard ?></div></div>
        </div>
    </div>

</body>
</html>