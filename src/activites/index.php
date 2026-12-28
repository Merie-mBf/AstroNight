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
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="logo">
                <span class="logo-icon"><i data-lucide="sparkles"></i></span>
                <div>
                    <h2>AstroNight</h2>
                    <small>Observatoire</small>
                </div>
            </div>

            <div class="sidebar-menu">
                <p class="menu-label">MENU PRINCIPAL</p>
                <nav>
                    <a href="#" class="nav-link">
                        <i data-lucide="layout-dashboard"></i> Dashboard
                    </a>
                    <a href="#" class="nav-link">
                        <i data-lucide="telescope"></i> Séances
                    </a>
                    <a href="#" class="nav-link active">
                        <i data-lucide="orbit"></i> Types d'activité
                    </a>
                    <a href="#" class="nav-link">
                        <i data-lucide="tags"></i> Tags
                    </a>
                    <a href="#" class="nav-link">
                        <i data-lucide="calendar-check"></i> Réservations
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <div class="admin-avatar"><i data-lucide="user-round"></i></div>
                <div class="admin-info">
                    <strong>Administrateur</strong>
                    <small>Gestionnaire</small>
                </div>
                <a href="#" class="logout" title="Déconnexion">
                    <i data-lucide="log-out"></i>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <span class="breadcrumb">Gestion / Types d'activité</span>
                <div class="topbar-right">
                    <span class="status-dot"></span>
                    <span class="online-text">En ligne</span>
                </div>
            </header>

            <section class="page-content">
                <div class="page-heading">
                    <div>
                        <span class="eyebrow">ESPACE ADMINISTRATION</span>
                        <h1>Types d'activité</h1>
                        <p>Organisez les catégories d'observation de l'observatoire.</p>
                    </div>
                    <a href="create.php" class="primary-btn">
                        <i data-lucide="plus"></i> Ajouter un type
                    </a>
                </div>

                <section class="stats">
                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Total des types</span>
                            <span class="stat-icon purple"><i data-lucide="orbit"></i></span>
                        </div>
                        <h2><?= count($types_activite) ?></h2>
                        <small>Types enregistrés</small>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Module</span>
                            <span class="stat-icon green"><i data-lucide="check-circle-2"></i></span>
                        </div>
                        <h2>Actif</h2>
                        <small>CRUD opérationnel</small>
                    </article>
                </section>

                <section class="activities-section">
                    <div class="section-heading">
                        <div>
                            <h2>Liste des activités</h2>
                            <p>Lecture, modification et suppression.</p>
                        </div>
                        <span class="total-badge"><?= count($types_activite) ?> types</span>
                    </div>

                    <?php if ($flash): ?>
                        <div class="flash-message"><?= htmlspecialchars($flash) ?></div>
                    <?php endif; ?>

                    <div class="activities-list">
                        <?php if (empty($types_activite)): ?>
                            <div class="empty-state">
                                <i data-lucide="moon"></i>
                                <p>Aucune activité pour le moment.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($types_activite as $activite): ?>
                                <article class="activity-card">
                                    <div class="activity-symbol">
                                        <i data-lucide="sparkles"></i>
                                    </div>
                                    <div class="activity-details">
                                        <h3><?= htmlspecialchars($activite['nom']) ?></h3>
                                        <p><?= htmlspecialchars($activite['description']) ?></p>
                                    </div>
                                    <div class="actions">
                                        <form action="edit.php" method="POST">
                                            <button type="submit"
                                                value=<?= $activite['id'] ?>
                                                name="id"
                                                class="edit-btn">
                                                MODIFIER
                                            </button>
                                        </form>
                                        <form action="delete.php" method="POST" onsubmit="return confirm('Supprimer cette activite ?');">
                                            <button type="submit"
                                                value=<?= $activite['id'] ?>
                                                name="id"
                                                class="delete-btn">
                                                SUPPRIMER
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <footer class="footer">
                    <p>© 2026 AstroNight</p>
                    <span>Observatoire astronomique</span>
                </footer>
            </section>
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>