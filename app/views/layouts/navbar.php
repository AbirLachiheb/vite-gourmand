<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="/vite-gourmand/public/">

            Vite & Gourmand

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link"
                       href="/vite-gourmand/public/">

                        Accueil

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="/vite-gourmand/public/menus">

                        Menus

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="/vite-gourmand/public/avis">

                        Avis

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="/vite-gourmand/public/contact">

                        Contact

                    </a>

                </li>

                <?php if (isset($_SESSION['utilisateur'])) : ?>

                    <!-- UTILISATEUR -->

                    <?php if (
                        $_SESSION['utilisateur']['role'] === 'utilisateur'
                    ) : ?>

                        <li class="nav-item">

                            <a class="nav-link"
                               href="/vite-gourmand/public/mes-commandes">

                                Mes commandes

                            </a>

                        </li>

                    <?php endif; ?>

                    <!-- EMPLOYE / ADMIN -->

                    <?php if (
                        $_SESSION['utilisateur']['role'] === 'employe'
                        ||
                        $_SESSION['utilisateur']['role'] === 'admin'
                    ) : ?>

                        <li class="nav-item">

                            <a class="nav-link"
                               href="/vite-gourmand/public/admin-commandes">

                                Gestion commandes

                            </a>

                        </li>

                    <?php endif; ?>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="/vite-gourmand/public/dashboard">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link text-danger"
                           href="/vite-gourmand/public/deconnexion">

                            Déconnexion

                        </a>

                    </li>

                <?php else : ?>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="/vite-gourmand/public/connexion">

                            Connexion

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="/vite-gourmand/public/inscription">

                            Inscription

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>