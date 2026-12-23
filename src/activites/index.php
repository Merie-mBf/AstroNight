<?php
session_start();
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT * FROM types_activite ORDER BY nom ASC');
$types_activite = $stmt->fetchAll();

// Message flash (confirmation après ajout, modification, suppression)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Types d'activité | AstroNight</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="dashboard">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="logo">
                <span class="logo-icon">✦</span>
                <div>
                    <h2>AstroNight</h2>
                    <small>Observatoire</small>
                </div>
            </div>

            <div class="sidebar-menu">
                <p class="menu-label">MENU PRINCIPAL</p>

                <nav>
                    <a href="#" class="nav-link">
                        <span>⌂</span> Dashboard
                    </a>

                    <a href="#" class="nav-link">
                        <span>◷</span> Séances
                    </a>

                    <a href="#" class="nav-link active">
                        <span>✧</span> Types d'activité
                    </a>

                    <a href="#" class="nav-link">
                        <span>◇</span> Tags
                    </a>

                    <a href="#" class="nav-link">
                        <span>▤</span> Réservations
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <div class="admin-avatar">AD</div>
                <div class="admin-info">
                    <strong>Administrateur</strong>
                    <small>Gestionnaire</small>
                </div>
                <span class="logout">↗</span>
            </div>

        </aside>


        <!-- Main content -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <span class="breadcrumb">Gestion / Types d'activité</span>
                </div>

                <div class="topbar-right">
                    <span class="notification">♧</span>
                    <span class="status-dot"></span>
                    <span class="online-text">En ligne</span>
                </div>
            </header>


            <section class="page-content">

                <div class="page-heading">
                    <div>
                        <span class="eyebrow">ESPACE ADMINISTRATION</span>
                        <h1>Types d'activité</h1>
                        <p>
                            Organisez et gérez les différentes activités
                            proposées par votre observatoire.
                        </p>
                    </div>

                    <a href="create.php" class="primary-btn">
                        <span>＋</span> Ajouter un type
                    </a>
                </div>


                <!-- Statistics -->
                <section class="stats">

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Total des types</span>
                            <span class="stat-icon purple">✧</span>
                        </div>
                        <h2>05</h2>
                        <small>Types enregistrés</small>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Catégories scientifiques</span>
                            <span class="stat-icon blue">☄</span>
                        </div>
                        <h2>05</h2>
                        <small>Catégories disponibles</small>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Gestion</span>
                            <span class="stat-icon green">✓</span>
                        </div>
                        <h2>Active</h2>
                        <small>Module opérationnel</small>
                    </article>

                </section>


                <!-- Activities -->
                <section class="activities-section">

                    <div class="section-heading">
                        <div>
                            <h2>Liste des activités</h2>
                            <p>Consultez et gérez vos catégories.</p>
                        </div>

                        <span class="total-badge">05 types</span>
                    </div>


                    <div class="activities-list">
                        <?php if ($flash): ?>
                            <p class="message"><?= htmlspecialchars($flash) ?></p>
                        <?php endif; ?>
                        <?php if (empty($types_activite)): ?>
                            <p>Aucune activite pour le moment.</p>
                        <?php else: ?>
                            <?php foreach ($types_activite as $activite): ?>
                                <article class="activity-card">
                                    <div class="activity-symbol purple">✦</div>

                                    <div class="activity-details">
                                        <h3><?= htmlspecialchars($activite['nom']) ?></h3>
                                        <p><?= htmlspecialchars($activite['description']) ?></p>
                                    </div>

                                    <div class="actions">
                                        <a href="edit.php?id=<?= (int) $activite['id'] ?>" class="edit-btn">Modifier</a>
                                        <a href="delete.php" class="delete-btn">Supprimer</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>

                </section>

                <footer class="footer">
                    <p>© 2026 AstroNight — Tous droits réservés.</p>
                    <span>Explorer l'univers, autrement ✦</span>
                </footer>

            </section>

        </main>

    </div>
</body>

</html>