<?php
require_once 'config.php';
require_once 'auth.php';
$sql = "SELECT interventions.*, clients.nom, clients.prenom
        FROM interventions
        INNER JOIN clients ON interventions.client_id = clients.id
        ORDER BY interventions.id DESC";

$stmt = $pdo->query($sql);
$interventions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des interventions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Centre Auto des Cloys</span>
        <a href="index.php" class="btn btn-outline-light btn-sm">Accueil</a>
    </div>
</nav>
<div class="container py-5">
    <h1>Liste des interventions</h1>
    <a href="index.php" class="btn btn-secondary mb-3">Retour</a>
    <a href="ajout_intervention.php" class="btn btn-success mb-3">Ajouter une intervention</a>

    <div class="card p-3 shadow-sm">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Véhicule</th>
                    <th>Immatriculation</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($interventions): ?>
                    <?php foreach ($interventions as $intervention): ?>
                        <tr>
                            <td><?= $intervention['id'] ?></td>
                            <td><?= htmlspecialchars($intervention['nom'] . ' ' . $intervention['prenom']) ?></td>
                            <td><?= htmlspecialchars($intervention['vehicule']) ?></td>
                            <td><?= htmlspecialchars($intervention['immatriculation']) ?></td>
                            <td><?= htmlspecialchars($intervention['description']) ?></td>
                            <td><?= htmlspecialchars($intervention['date_intervention']) ?></td>
                            <td><?= htmlspecialchars($intervention['statut']) ?></td>
                            <td>
                                <a href="edit_intervention.php?id=<?= $intervention['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                                <a href="delete_intervention.php?id=<?= $intervention['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer cette intervention ?')">Supprimer</a>
                                <a href="facture.php?id=<?= $intervention['id'] ?>" class="btn btn-info btn-sm">Facture</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Aucune intervention trouvée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>