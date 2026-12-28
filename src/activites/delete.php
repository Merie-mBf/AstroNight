<?php
session_start();

require __DIR__ . '/../config/database.php';

$arrErrors = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'];

try {
    $sql = "DELETE FROM types_activite WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $_SESSION['flash'] = "Le type d’activité a été supprimé avec succes.";
} catch (PDOException $e) {
    die('Une erreur est survenue lors de la suppression.');
}

header('Location: index.php');
exit;
