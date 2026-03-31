<?php
require_once 'config.php';
require_once 'auth.php';
function formaterTelephoneFrancais($telephone) {
    $telephone = preg_replace('/\D+/', '', $telephone);

    if (preg_match('/^33([67]\d{8})$/', $telephone, $matches)) {
        $telephone = '0' . $matches[1];
    }

    if (!preg_match('/^0[1-9]\d{8}$/', $telephone)) {
        return false;
    }

    return trim(chunk_split($telephone, 2, ' '));
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: clients.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    header("Location: clients.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);

    if (!empty($telephone)) {
        $telephone = formaterTelephoneFrancais($telephone);

        if ($telephone === false) {
            $message = "Numéro invalide. Exemples acceptés : 06 12 34 56 78 ou +33 6 12 34 56 78.";
        }
    }

    if (empty($message)) {
        $sql = "UPDATE clients SET nom = ?, prenom = ?, telephone = ?, email = ?, adresse = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $telephone ?: null, $email, $adresse, $id]);

        header("Location: clients.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un client</title>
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
    <h1>Modifier un client</h1>
    <a href="clients.php" class="btn btn-secondary mb-3">Retour</a>

    <?php if ($message): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($client['nom']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($client['prenom']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($client['telephone']) ?>" placeholder="Ex. 06 12 34 56 78 ou +33 6 12 34 56 78">
            <div class="form-text">Tu peux écrire avec ou sans espaces. Le numéro sera mis au bon format automatiquement.</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($client['email']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Adresse</label>
            <textarea name="adresse" class="form-control"><?= htmlspecialchars($client['adresse']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
</div>
</body>
</html>