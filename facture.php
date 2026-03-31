<?php
require_once 'auth.php';
require_once 'config.php';

$id = $_GET['id'];

$sql = "SELECT interventions.*, clients.nom, clients.prenom
        FROM interventions
        JOIN clients ON interventions.client_id = clients.id
        WHERE interventions.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$data = $stmt->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Facture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Centre Auto des Cloys</span>
        <a href="index.php" class="btn btn-outline-light btn-sm">Accueil</a>
    </div>
</nav>
<h2>Facture</h2>

<p><strong>Client :</strong> <?= $data['nom'] ?> <?= $data['prenom'] ?></p>
<p><strong>Véhicule :</strong> <?= $data['vehicule'] ?></p>
<p><strong>Description :</strong> <?= $data['description'] ?></p>
<p><strong>Date :</strong> <?= $data['date_intervention'] ?></p>
<p><strong>Prix :</strong> <?= $data['prix'] ?> €</p>

<button onclick="window.print()" class="btn btn-primary">Imprimer</button>

</body>
</html>