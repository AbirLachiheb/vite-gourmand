<h1>Gestion des commandes</h1>

<?php foreach ($commandes as $commande): ?>

    <h2><?= $commande['titre']; ?></h2>

    <p>
        Client :
        <?= $commande['prenom']; ?>
        <?= $commande['nom']; ?>
    </p>

    <p>
        Nombre de personnes :
        <?= $commande['nombre_personnes']; ?>
    </p>

    <p>
        Prix total :
        <?= $commande['prix_total']; ?> €
    </p>

    <p>
        Statut actuel :
        <?= $commande['statut']; ?>
    </p>

    <form method="POST" action="/vite-gourmand/public/modifier-statut">

        <input
            type="hidden"
            name="commande_id"
            value="<?= $commande['id']; ?>"
        >

        <select name="statut_id">

            <option value="1">acceptée</option>
            <option value="2">en préparation</option>
            <option value="3">en cours de livraison</option>
            <option value="4">livrée</option>
            <option value="5">en attente retour matériel</option>
            <option value="6">terminée</option>

        </select>

        <button type="submit">
            Modifier le statut
        </button>

    </form>

    <hr>

<?php endforeach; ?>