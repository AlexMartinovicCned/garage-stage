<?php
require_once 'config.php';
require_once 'auth.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM interventions WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: interventions.php");
exit;