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

    <a href="/vite-gourmand/public/commandes/creation?menu_id=<?= $menu['id']; ?>">
        Commander
    </a>

    <br><br>

    <a href="/vite-gourmand/public/menus/modification?id=<?= $menu['id']; ?>">
        Modifier
    </a>

    <br><br>

    <a href="/vite-gourmand/public/menus/suppression?id=<?= $menu['id']; ?>">
        Supprimer
    </a>

    <hr>

<?php endforeach; ?>