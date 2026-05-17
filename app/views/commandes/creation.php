<h1>Commander un menu</h1>

<h2><?= $menu['titre']; ?></h2>

<p><?= $menu['description']; ?></p>

<p>
    Prix :
    <?= $menu['prix']; ?> € / personne
</p>

<form method="POST" action="/vite-gourmand/public/commandes/creation">

    <input
        type="hidden"
        name="menu_id"
        value="<?= $menu['id']; ?>"
    >

    <label>Nombre de personnes :</label>

    <input
        type="number"
        name="nombre_personnes"
        min="<?= $menu['nombre_personnes_minimum']; ?>"
        required
    >

    <br><br>

    <label>Ville de livraison :</label>

    <input
        type="text"
        name="ville_livraison"
        required
    >

    <br><br>

    <button type="submit">
        Commander
    </button>

</form>

<hr>

<p>
    Livraison gratuite à Bordeaux
</p>

<p>
    Réduction de 10% à partir de 10 personnes
</p>