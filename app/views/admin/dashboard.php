<?php
$title = 'Dashboard Admin';

ob_start();
?>

<div class="container py-5">

    <h1 class="text-center mb-5">
        Dashboard Administrateur 👑
    </h1>

    <div class="row g-4 mb-5">

        <div class="col-md-3">

            <div class="card shadow border-0 text-center h-100">

                <div class="card-body">

                    <h2 class="display-5">
                        👥
                    </h2>

                    <h3 class="mt-3">

                        <?= $totalUtilisateurs; ?>

                    </h3>

                    <p class="text-muted mb-0">
                        Utilisateurs
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 text-center h-100">

                <div class="card-body">

                    <h2 class="display-5">
                        📦
                    </h2>

                    <h3 class="mt-3">

                        <?= $totalCommandes; ?>

                    </h3>

                    <p class="text-muted mb-0">
                        Commandes
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 text-center h-100">

                <div class="card-body">

                    <h2 class="display-5">
                        🍽
                    </h2>

                    <h3 class="mt-3">

                        <?= $totalMenus; ?>

                    </h3>

                    <p class="text-muted mb-0">
                        Menus
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card shadow border-0 text-center h-100">

                <div class="card-body">

                    <h2 class="display-5">
                        ⭐
                    </h2>

                    <h3 class="mt-3">

                        <?= $totalAvis; ?>

                    </h3>

                    <p class="text-muted mb-0">
                        Avis clients
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h3>
                        Gestion des menus
                    </h3>

                    <p>
                        Ajouter, modifier ou supprimer les menus.
                    </p>

                    <a
                        href="/vite-gourmand/public/menus"
                        class="btn btn-dark"
                    >

                        Accéder

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h3>
                        Gestion des commandes
                    </h3>

                    <p>
                        Suivre et modifier les commandes clients.
                    </p>

                    <a
                        href="/vite-gourmand/public/admin-commandes"
                        class="btn btn-primary"
                    >

                        Accéder

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h3>
                        Gestion des avis
                    </h3>

                    <p>
                        Valider les avis des clients.
                    </p>

                    <a
                        href="/vite-gourmand/public/admin/avis"
                        class="btn btn-success"
                    >

                        Accéder

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>