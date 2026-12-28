<div class="form-shell">
    <div class="form-card">
        <div class="form-header">
            <div class="form-header-icon">
                <i data-lucide="sparkles"></i>
            </div>
            <div>
                <h2><?= htmlspecialchars($titreFormulaire) ?></h2>
                <p>Renseignez les informations de la catégorie.</p>
            </div>
        </div>

        <?php if (!empty($arrErrors)): ?>
            <div class="error-list">
                <?php foreach ($arrErrors as $error): ?>
                    <div class="error-message">
                        <i data-lucide="alert-circle"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="astro-form">
            <div class="form-group">
                <label for="nom">Nom de l'activité</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    required
                    maxlength="100"
                    placeholder="Ex. Observation des étoiles"
                    value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
                <span class="form-hint">Maximum 100 caractères.</span>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    required
                    maxlength="500"
                    placeholder="Décrivez brièvement ce type d'activité..."><?= htmlspecialchars(trim($old['description'] ?? '')) ?></textarea>
                <span class="form-hint">Maximum 500 caractères.</span>
            </div>

            <div class="form-actions">
                <button type="submit" class="primary-btn">
                    <i data-lucide="check"></i> <?= htmlspecialchars($submitBtn ?? 'Enregistrer') ?>
                </button>
                <a href="index.php" class="cancel-btn">Annuler</a>
            </div>
            <?php if (isset($id)): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id) ?>">
                <input type="hidden" name="edit_submit" value="1">
            <?php endif; ?>
        </form>
    </div>
</div>