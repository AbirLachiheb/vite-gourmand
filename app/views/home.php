<?php
$title = 'Accueil';

ob_start();
?>

<div class="text-center py-5">

    <h1 class="display-3 mb-4">
        Vite & Gourmand 🍽️
    </h1>

    <p class="lead mb-4">
        Des menus variés pour tous vos événements,
        livrés rapidement et simplement.
    </p>

    <a href="/vite-gourmand/public/menus"
       class="btn btn-primary btn-lg">
        Découvrir les menus
    </a>

</div>

<!-- PRESENTATION ENTREPRISE -->

<div class="card mb-5">

    <div class="card-body p-4">

        <h2 class="mb-4">
            Présentation de l’entreprise
        </h2>

        <p>
            Vite & Gourmand propose des menus adaptés
            aux événements et repas de groupe depuis plus de 25 ans.
        </p>

        <p>
            L’objectif de l’application est de permettre
            aux clients de consulter les menus et commander facilement en ligne.
        </p>

    </div>

</div>

<!-- PROFESSIONNALISME -->

<div class="row mb-5">

    <div class="col-md-4 mb-4">

        <div class="card h-100">

            <div class="card-body text-center">

                <h3>⚡ Rapide</h3>

                <p>
                    Commandes et livraisons rapides.
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-4">

        <div class="card h-100">

            <div class="card-body text-center">

                <h3>🍴 Varié</h3>

                <p>
                    Des menus pour tous les goûts.
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-4">

        <div class="card h-100">

            <div class="card-body text-center">

                <h3>🛡️ Sécurisé</h3>

                <p>
                    Gestion sécurisée des comptes et commandes.
                </p>

            </div>

        </div>

    </div>

</div>

<!-- AVIS -->

<div class="card">

    <div class="card-body p-4">

        <h2 class="mb-4">
            Avis clients
        </h2>

        <?php if (!empty($avis)) : ?>

            <?php foreach ($avis as $unAvis) : ?>

                <div class="border rounded p-3 mb-3">

                    <h5>
                        <?= htmlspecialchars($unAvis['utilisateur']) ?>
                    </h5>

                    <p class="mb-1">
                        Menu :
                        <?= htmlspecialchars($unAvis['menu']) ?>
                    </p>

                    <p class="mb-1">
                        Note :
                        ⭐ <?= htmlspecialchars($unAvis['note']) ?>/5
                    </p>

                    <p class="mb-0">
                        <?= htmlspecialchars($unAvis['commentaire']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else : ?>

            <p>
                Aucun avis validé pour le moment.
            </p>

        <?php endif; ?>

    </div>

</div>

</div>

<?php
$content = ob_get_clean();

require_once 'layouts/layout.php';
?>