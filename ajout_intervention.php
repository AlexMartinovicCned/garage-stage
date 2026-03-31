<?php
require_once 'config.php';
require_once 'auth.php';
$message = "";

$clientsStmt = $pdo->query("SELECT id, nom, prenom FROM clients ORDER BY nom ASC");
$clients = $clientsStmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $client_id = $_POST["client_id"];
    $vehicule = trim($_POST["vehicule"]);
    $immatriculation = trim($_POST["immatriculation"]);
    $description = trim($_POST["description"]);
    $date_intervention = $_POST["date_intervention"];
    $statut = trim($_POST["statut"]);

    if (!empty($client_id) && !empty($vehicule) && !empty($description) && !empty($date_intervention)) {
        $sql = "INSERT INTO interventions (client_id, vehicule, immatriculation, description, date_intervention, statut)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$client_id, $vehicule, $immatriculation, $description, $date_intervention, $statut]);
        $message = "Intervention ajoutée avec succès.";
    } else {
        $message = "Tous les champs obligatoires doivent être remplis.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une intervention</title>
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
    <h1>Ajouter une intervention</h1>
    <a href="index.php" class="btn btn-secondary mb-3">Retour</a>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Client</label>
            <select name="client_id" class="form-select" required>
                <option value="">Choisir un client</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= $client['id'] ?>">
                        <?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Véhicule</label>
            <input type="text" name="vehicule" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Immatriculation</label>
            <input type="text" name="immatriculation" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Description de l’intervention</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Date de l’intervention</label>
            <input type="date" name="date_intervention" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Prix (€)</label>
            <input type="number" step="0.01" name="prix" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
                <option value="En attente">En attente</option>
                <option value="En cours">En cours</option>
                <option value="Terminée">Terminée</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</div>
</body>
</html>