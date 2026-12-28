<?php
session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/validation.php';

$arrErrors = [];
$old = [
    'nom' => '',
    'description' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    $arrErrors = validerActivite($old);

    if (empty($arrErrors)) {
        $sql = 'INSERT INTO types_activite (nom, description) VALUES (:nom, :description)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $old['nom'],
            ':description' => $old['description'],
        ]);

        $_SESSION['flash'] = "Le type d'activité a été ajouté avec succès.";
        header('Location: index.php');
        exit;
    }
}

$titreFormulaire = "Ajouter un type d'activité";
$submitBtn = 'Enregistrer';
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