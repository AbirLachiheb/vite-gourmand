<?php
$title = 'Mes commandes';

ob_start();
?>

<h1 class="mb-5">
    Mes commandes 📦
</h1>

<?php if (!empty($commandes)) : ?>

    <?php foreach ($commandes as $commande): ?>

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <div class="d-flex
                            justify-content-between
                            align-items-center
                            mb-4">

                    <h3 class="mb-0">

                        <?= htmlspecialchars($commande['titre']); ?>

                    </h3>

                    <span class="badge bg-primary fs-6">

                        <?= htmlspecialchars($commande['statut']); ?>

                    </span>

                </div>

                <p class="mb-3">

                    <strong>
                        Nombre de personnes :
                    </strong>

                    <?= htmlspecialchars($commande['nombre_personnes']); ?>

                </p>

                <p class="mb-0">

                    <strong>
                        Prix total :
                    </strong>

                    <?= htmlspecialchars($commande['prix_total']); ?> €

                </p>

            </div>

        </div>

    <?php endforeach; ?>

<?php else : ?>

    <div class="alert alert-info">

        Vous n'avez aucune commande.

    </div>

<?php endif; ?>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>