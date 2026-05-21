<?php

if (!isset($_SESSION['utilisateur'])) {

    header('Location: /vite-gourmand/public/connexion');
    exit;
}

$title = 'Dashboard';

ob_start();
?>

<div class="container py-5">

    <h1 class="text-center mb-5">
        Mon compte 👤
    </h1>

    <div class="row g-4">

        <!-- PROFIL -->

        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h3 class="mb-4">
                        Profil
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

                        <?php
                        if ($_SESSION['utilisateur']['role'] === 'admin') {

                            echo 'Administrateur';

                        } elseif ($_SESSION['utilisateur']['role'] === 'employe') {

                            echo 'Employé';

                        } else {

                            echo 'Utilisateur';
                        }
                        ?>
                    </p>

                </div>

            </div>

        </div>

        <!-- ACTIONS -->

        <div class="col-md-8">

            <div class="row g-4">

                <?php if ($_SESSION['utilisateur']['role'] === 'utilisateur') : ?>

                    <div class="col-md-6">

                        <div class="card shadow-sm border-0 h-100">

                            <div class="card-body text-center">

                                <h2 class="display-5">
                                    📦
                                </h2>

                                <h3 class="mt-3">
                                    Commandes
                                </h3>

                                <p>
                                    Consulter et suivre vos commandes.
                                </p>

                                <a
                                    href="/vite-gourmand/public/mes-commandes"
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
                                    ⭐
                                </h2>

                                <h3 class="mt-3">
                                    Avis
                                </h3>

                                <p>
                                    Donner votre avis sur les menus.
                                </p>

                                <a
                                    href="/vite-gourmand/public/avis"
                                    class="btn btn-warning"
                                >

                                    Accéder

                                </a>

                            </div>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php
$content = ob_get_clean();

require_once 'layouts/layout.php';
?>