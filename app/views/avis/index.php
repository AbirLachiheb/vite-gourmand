<?php
$title = 'Avis clients';

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>
        Mes avis ⭐
    </h1>

    <?php if (
        isset($_SESSION['utilisateur'])
        &&
        $_SESSION['utilisateur']['role'] === 'utilisateur'
    ) : ?>

        <a href="/vite-gourmand/public/avis/creation"
           class="btn btn-primary">

            Laisser un avis

        </a>

    <?php endif; ?>

</div>

<?php if (!empty($avisClients)) : ?>

    <?php foreach ($avisClients as $avis) : ?>

        <div class="card mb-4 shadow-sm">

            <div class="card-body">

                <h3 class="card-title mb-3">
                    <?= htmlspecialchars($avis['menu']); ?>
                </h3>

                <p class="mb-2">

                    <strong>
                        Client :
                    </strong>

                    <?= htmlspecialchars($avis['utilisateur']); ?>

                </p>

                <p class="mb-2">

                    <strong>
                        Note :
                    </strong>

                    ⭐ <?= htmlspecialchars($avis['note']); ?>/5

                </p>

                <p class="mb-3">

                    <?= htmlspecialchars($avis['commentaire']); ?>

                </p>

                <?php if ($avis['valide']) : ?>

                    <span class="badge bg-success mb-3">

                        Avis validé

                    </span>

                <?php else : ?>

                    <span class="badge bg-warning text-dark mb-3">

                        En attente de validation

                    </span>

                <?php endif; ?>

                <br>

                <?php if (
                    isset($_SESSION['utilisateur'])
                    &&
                    (
                        $_SESSION['utilisateur']['role'] === 'admin'
                        ||
                        $_SESSION['utilisateur']['role'] === 'employe'
                    )
                ) : ?>

                    <?php if (!$avis['valide']) : ?>

                        <a
                            href="/vite-gourmand/public/avis/valider?id=<?= $avis['_id']; ?>"
                            class="btn btn-success mt-2"
                        >

                            Valider l'avis

                        </a>

                    <?php endif; ?>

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