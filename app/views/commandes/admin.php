<?php
$title = 'Gestion des commandes';

ob_start();
?>

<h1 class="mb-5">
    Gestion des commandes 📦
</h1>

<form method="GET" class="row mb-4">

    <div class="col-md-4">

        <input
            type="text"
            name="client"
            class="form-control"
            placeholder="Rechercher un client"
        >

    </div>

    <div class="col-md-4">

        <select
            name="statut"
            class="form-select"
        >

            <option value="">
                Tous les statuts
            </option>

            <option value="acceptée">
                Acceptée
            </option>

            <option value="en préparation">
                En préparation
            </option>

            <option value="en cours de livraison">
                En cours de livraison
            </option>

            <option value="livrée">
                Livrée
            </option>

            <option value="en attente retour matériel">
                En attente retour matériel
            </option>

            <option value="terminée">
                Terminée
            </option>

        </select>

    </div>

    <div class="col-md-4">

        <button
            type="submit"
            class="btn btn-dark w-100"
        >

            Filtrer

        </button>

    </div>

</form>

<?php if (!empty($commandes)) : ?>

    <div class="row">

        <?php foreach ($commandes as $commande): ?>

            <div class="col-md-6 mb-4">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <h3 class="card-title mb-3">

                            <?= htmlspecialchars($commande['titre']); ?>

                        </h3>

                        <p>

                            <strong>Client :</strong>

                            <?= htmlspecialchars($commande['prenom']); ?>

                            <?= htmlspecialchars($commande['nom']); ?>

                        </p>

                        <p>

                            <strong>Nombre de personnes :</strong>

                            <?= htmlspecialchars($commande['nombre_personnes']); ?>

                        </p>

                        <p>

                            <strong>Prix total :</strong>

                            <?= htmlspecialchars($commande['prix_total']); ?> €

                        </p>

                        <p>

                            <strong>Statut actuel :</strong>

                            <span class="badge bg-primary">

                                <?= htmlspecialchars($commande['statut']); ?>

                            </span>

                        </p>

                        <form
                            method="POST"
                            action="/vite-gourmand/public/modifier-statut"
                        >

                            <input
                                type="hidden"
                                name="commande_id"
                                value="<?= $commande['id']; ?>"
                            >

                            <div class="mb-3">

                                <label class="form-label">

                                    Modifier le statut

                                </label>

                                <select
                                    name="statut_id"
                                    class="form-select"
                                >

                                    <option value="1">
                                        acceptée
                                    </option>

                                    <option value="2">
                                        en préparation
                                    </option>

                                    <option value="3">
                                        en cours de livraison
                                    </option>

                                    <option value="4">
                                        livrée
                                    </option>

                                    <option value="5">
                                        en attente retour matériel
                                    </option>

                                    <option value="6">
                                        terminée
                                    </option>

                                </select>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-success w-100"
                            >

                                Modifier le statut

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php else : ?>

    <div class="alert alert-info">

        Aucune commande disponible.

    </div>

<?php endif; ?>

<?php
$content = ob_get_clean();

require_once '../app/views/layouts/layout.php';
?>