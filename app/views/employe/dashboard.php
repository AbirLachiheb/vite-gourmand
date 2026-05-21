<?php
$title = 'Dashboard Employé';

ob_start();
?>

<div class="container py-5">

    <h1 class="text-center mb-5">
        Dashboard Employé 👨‍🍳
    </h1>

    <div class="row g-4">

        <!-- PROFIL -->

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h3 class="mb-4">
                        Mon profil
                    </h3>

                    <p>
                        <strong>Prénom :</strong>
                        <?= htmlspecialchars($_SESSION['utilisateur']['prenom']); ?>
                    </p>

                    <p>
                        <strong>Email :</strong>
                        <?= htmlspecialchars($_SESSION['utilisateur']['email']); ?>
                    </p>

                    <p class="mb-0">
                        <strong>Rôle :</strong>
                        Employé
                    </p>

                </div>

            </div>

        </div>

        <!-- ACTIONS -->

        <div class="col-md-8">

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="card shadow-sm border-0 h-100">

                        <div class="card-body text-center">

                            <h2 class="display-5">
                                📦
                            </h2>

                            <h3 class="mt-3">
                                Gestion commandes
                            </h3>

                            <p>
                                Gérer les commandes clients.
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

                <div class="col-md-6">

                    <div class="card shadow-sm border-0 h-100">

                        <div class="card-body text-center">

                            <h2 class="display-5">
                                🍽
                            </h2>

                            <h3 class="mt-3">
                                Gestion menus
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

                <div class="col-md-6">

                    <div class="card shadow-sm border-0 h-100">

                        <div class="card-body text-center">

                            <h2 class="display-5">
                                ⭐
                            </h2>

                            <h3 class="mt-3">
                                Gestion avis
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

    </div>

</div>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>