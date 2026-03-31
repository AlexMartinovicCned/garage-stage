<?php
require_once 'config.php';
require_once 'auth.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM interventions WHERE id = ?");
$stmt->execute([$id]);
$intervention = $stmt->fetch(PDO::FETCH_ASSOC);

$clients = $pdo->query("SELECT id, nom, prenom FROM clients")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $client_id = $_POST["client_id"];
    $vehicule = $_POST["vehicule"];
    $immatriculation = $_POST["immatriculation"];
    $description = $_POST["description"];
    $date = $_POST["date_intervention"];
    $statut = $_POST["statut"];

    $sql = "UPDATE interventions SET client_id=?, vehicule=?, immatriculation=?, description=?, date_intervention=?, statut=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$client_id, $vehicule, $immatriculation, $description, $date, $statut, $id]);

    header("Location: interventions.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier intervention</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Centre Auto des Cloys</span>
        <a href="index.php" class="btn btn-outline-light btn-sm">Accueil</a>
    </div>
</nav>
<h2>Modifier intervention</h2>

<form method="POST">
    <select name="client_id" class="form-control mb-2">
        <?php foreach ($clients as $client): ?>
            <option value="<?= $client['id'] ?>" <?= $client['id'] == $intervention['client_id'] ? 'selected' : '' ?>>
                <?= $client['nom'] . ' ' . $client['prenom'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="text" name="vehicule" value="<?= $intervention['vehicule'] ?>" class="form-control mb-2">
    <input type="text" name="immatriculation" value="<?= $intervention['immatriculation'] ?>" class="form-control mb-2">
    <textarea name="description" class="form-control mb-2"><?= $intervention['description'] ?></textarea>
    <input type="date" name="date_intervention" value="<?= $intervention['date_intervention'] ?>" class="form-control mb-2">

    <select name="statut" class="form-control mb-2">
        <option <?= $intervention['statut']=="En attente"?"selected":"" ?>>En attente</option>
        <option <?= $intervention['statut']=="En cours"?"selected":"" ?>>En cours</option>
        <option <?= $intervention['statut']=="Terminée"?"selected":"" ?>>Terminée</option>
    </select>

    <button class="btn btn-primary">Modifier</button>
</form>

</body>
</html>