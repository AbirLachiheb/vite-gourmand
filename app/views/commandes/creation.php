<?php
$title = 'Commander un menu';

ob_start();
?>

<h1 class="mb-5">
    Commander un menu 🍽️
</h1>

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-body">

                <h2 class="mb-3">
                    <?= htmlspecialchars($menu['titre']); ?>
                </h2>

                <p class="mb-4">
                    <?= htmlspecialchars($menu['description']); ?>
                </p>

                <div class="alert alert-info">

                    <strong>
                        Prix :
                    </strong>

                    <?= htmlspecialchars($menu['prix']); ?> €
                    par personne

                </div>

                <form
                    method="POST"
                    action="/vite-gourmand/public/commandes/creation"
                >

                    <input
                        type="hidden"
                        name="menu_id"
                        value="<?= $menu['id']; ?>"
                    >

                    <div class="mb-3">

                        <label class="form-label">
                            Nombre de personnes
                        </label>

                        <input
                            type="number"
                            name="nombre_personnes"
                            class="form-control"
                            min="<?= $menu['nombre_personnes_minimum']; ?>"
                            required
                        >

                        <small class="text-muted">

                            Minimum :
                            <?= htmlspecialchars($menu['nombre_personnes_minimum']); ?>
                            personnes

                        </small>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Ville de livraison
                        </label>

                        <input
                            type="text"
                            name="ville_livraison"
                            class="form-control"
                            placeholder="Ex : Bordeaux"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        Commander

                    </button>

                </form>

                <hr class="my-4">

                <div class="row text-center">

                    <div class="col-md-6 mb-3">

                        <div class="alert alert-success">

                            🚚 Livraison gratuite à Bordeaux

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="alert alert-warning">

                            🎉 Réduction de 10%
                            à partir de 10 personnes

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