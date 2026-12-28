<?php
session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/validation.php';

$arrErrors = [];

if (!isset($_POST['id']) || ($_SERVER['REQUEST_METHOD'] !== 'POST') ) {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'];

try {
    $sql = "SELECT * FROM types_activite WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $activite = $stmt->fetch();

    if (!$activite) {
        $_SESSION['flash'] = 'Type d’activité introuvable.';
        header('Location: index.php');
        exit;
    }

    $old = [
        'nom' => $activite['nom'],
        'description' => $activite['description'],
    ];

    if (isset($_POST['edit_submit'])) {
        foreach (array_keys($old) as $champ) {
            $old[$champ] = trim($_POST[$champ] ?? '');
        }

        $arrErrors = validerActivite($old);

        if (empty($arrErrors)) {
            $sql = 'UPDATE types_activite SET nom = :nom, description = :description WHERE id = :id';
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'nom' => $old['nom'],
                'description' => $old['description'],
                'id' => $id
            ]);
            $_SESSION['flash'] = 'Le type d’activité a été modifié avec succes.';
            header('Location: index.php');
            exit;
        };
    }
} catch (PDOException $e) {
    die('Une erreur est survenue lors de la modification.');
};

$titreFormulaire = "Modifier un type d'activité";
$submitBtn = 'Modifier';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un type d'activité - AstroNight</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <main class="form-center-page">
        <div class="page-heading">
            <div>
                <span class="eyebrow">ESPACE ADMINISTRATION</span>

            </div>
        </div>

        <?php require __DIR__ . '/form.php'; ?>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>