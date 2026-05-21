<?php
$title = 'Modifier un menu';

ob_start();
?>

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-body p-4">

                <h1 class="mb-4">
                    Modifier un menu ✏️
                </h1>

                <form
                    method="POST"
                    action="/vite-gourmand/public/menus/modification"
                >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= $menu['id']; ?>"
                    >

                    <div class="mb-3">

                        <label class="form-label">
                            Nom du menu
                        </label>

                        <input
                            type="text"
                            name="titre"
                            class="form-control"
                            value="<?= htmlspecialchars($menu['titre']); ?>"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            required
                        ><?= htmlspecialchars($menu['description']); ?></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Prix (€)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="prix"
                            class="form-control"
                            value="<?= htmlspecialchars($menu['prix']); ?>"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Nombre minimum de personnes
                        </label>

                        <input
                            type="number"
                            name="nombre_personnes_minimum"
                            class="form-control"
                            value="<?= htmlspecialchars($menu['nombre_personnes_minimum']); ?>"
                            required
                        >

                    </div>

                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >

                            Enregistrer les modifications

                        </button>

                        <a
                            href="/vite-gourmand/public/menus"
                            class="btn btn-outline-secondary"
                        >

                            Annuler

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>