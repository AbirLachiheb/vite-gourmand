<h1>Liste des menus</h1>

<a href="/vite-gourmand/public/menus/creation">
    Ajouter un menu
</a>

<hr>

<?php foreach ($menus as $menu): ?>

    <h2><?= $menu['titre']; ?></h2>

    <p><?= $menu['description']; ?></p>

    <p>
        Prix :
        <?= $menu['prix']; ?> €
    </p>

    <p>
        Minimum :
        <?= $menu['nombre_personnes_minimum']; ?> personnes
    </p>

    <hr>

<?php endforeach; ?>