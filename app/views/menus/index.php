<?php
$title = 'Menus';

ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h1>
        Nos Menus 🍽️
    </h1>

    <?php if (
        isset($_SESSION['utilisateur'])
        &&
        (
            $_SESSION['utilisateur']['role'] === 'admin'
            ||
            $_SESSION['utilisateur']['role'] === 'employe'
        )
    ) : ?>

        <a href="/vite-gourmand/public/menus/creation"
           class="btn btn-primary">

            Ajouter un menu

        </a>

    <?php endif; ?>

</div>

<div class="row">

<?php foreach ($menus as $menu): ?>

    <div class="col-md-4 mb-4">

        <div class="card h-100 shadow-sm">

            <div class="card-body d-flex flex-column">

                <h3 class="card-title mb-3">
                    <?= htmlspecialchars($menu['titre']); ?>
                </h3>

                <p class="card-text">
                    <?= htmlspecialchars($menu['description']); ?>
                </p>

                <p class="fw-bold mt-3">
                    Prix :
                    <?= htmlspecialchars($menu['prix']); ?> €
                </p>

                <p>
                    Minimum :
                    <?= htmlspecialchars($menu['nombre_personnes_minimum']); ?>
                    personnes
                </p>

                <div class="mt-auto">

                    <!-- UTILISATEUR -->

                    <?php if (
                        isset($_SESSION['utilisateur'])
                        &&
                        $_SESSION['utilisateur']['role'] === 'utilisateur'
                    ) : ?>

                        <a href="/vite-gourmand/public/commandes/creation?menu_id=<?= $menu['id']; ?>"
                           class="btn btn-primary w-100 mb-2">

                            Commander

                        </a>

                    <?php endif; ?>

                    <!-- EMPLOYE / ADMIN -->

                    <?php if (
                        isset($_SESSION['utilisateur'])
                        &&
                        (
                            $_SESSION['utilisateur']['role'] === 'admin'
                            ||
                            $_SESSION['utilisateur']['role'] === 'employe'
                        )
                    ) : ?>

                        <a href="/vite-gourmand/public/menus/modification?id=<?= $menu['id']; ?>"
                           class="btn btn-outline-dark w-100 mb-2">

                            Modifier

                        </a>

                       <a href="/vite-gourmand/public/menus/suppression?id=<?= $menu['id']; ?>"
   class="btn btn-outline-danger w-100"
   onclick="return confirm('Confirmer la suppression du menu ?');">

    Supprimer

</a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

<?php endforeach; ?>

</div>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>