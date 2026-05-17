<h1>Mes commandes</h1>

<?php foreach ($commandes as $commande): ?>

    <h2><?= $commande['titre']; ?></h2>

    <p>
        Nombre de personnes :
        <?= $commande['nombre_personnes']; ?>
    </p>

    <p>
        Prix total :
        <?= $commande['prix_total']; ?> €
    </p>

    <p>
        Statut :
        <?= $commande['statut']; ?>
    </p>

    <hr>

<?php endforeach; ?>