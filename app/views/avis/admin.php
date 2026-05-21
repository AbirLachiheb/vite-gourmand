<?php
$title = 'Gestion des avis';

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>
        Gestion des avis ⭐
    </h1>

</div>

<?php if (!empty($avisClients)) : ?>

    <?php foreach ($avisClients as $avis) : ?>

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <h3 class="card-title">
                    <?= htmlspecialchars($avis['menu']); ?>
                </h3>

                <p class="mb-1">

                    <strong>Client :</strong>

                    <?= htmlspecialchars($avis['utilisateur']); ?>

                </p>

                <p class="mb-3">

                    <strong>Note :</strong>

                    ⭐ <?= htmlspecialchars($avis['note']); ?>/5

                </p>

                <p class="mb-4">

                    <?= htmlspecialchars($avis['commentaire']); ?>

                </p>

                <?php if (!$avis['valide']) : ?>

                    <a
                        href="/vite-gourmand/public/avis/valider?id=<?= $avis['_id']; ?>"
                        class="btn btn-success"
                    >

                        Valider l'avis

                    </a>

                <?php else : ?>

                    <span class="badge bg-success">

                        Avis validé

                    </span>

                <?php endif; ?>

            </div>

        </div>

    <?php endforeach; ?>

<?php else : ?>

    <div class="alert alert-info">

        Aucun avis disponible.

    </div>

<?php endif; ?>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>