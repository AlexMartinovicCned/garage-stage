<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Garage - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Centre Auto des Cloys</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
    </div>
</nav>
<div class="container py-5">
<h1 class="mb-1">Centre Auto des Cloys</h1>
<p class="text-muted">Système de gestion des clients et interventions</p>

    <div class="list-group">
        <a href="clients.php" class="list-group-item list-group-item-action">Voir les clients</a>
        <a href="ajout_client.php" class="list-group-item list-group-item-action">Ajouter un client</a>
        <a href="interventions.php" class="list-group-item list-group-item-action">Voir les interventions</a>
        <a href="ajout_intervention.php" class="list-group-item list-group-item-action">Ajouter une intervention</a>
    </div>
</div>
</body>
</html>