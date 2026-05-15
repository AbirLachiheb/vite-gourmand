<h1>Modifier un menu</h1>

<form method="POST" action="/vite-gourmand/public/menus/modification">

    <input type="hidden" name="id" value="<?= $menu['id']; ?>">

    <input
        type="text"
        name="titre"
        value="<?= $menu['titre']; ?>"
        required
    >
    <br><br>

    <textarea name="description"><?= $menu['description']; ?></textarea>
    <br><br>

    <input
        type="number"
        step="0.01"
        name="prix"
        value="<?= $menu['prix']; ?>"
        required
    >
    <br><br>

    <input
        type="number"
        name="nombre_personnes_minimum"
        value="<?= $menu['nombre_personnes_minimum']; ?>"
        required
    >
    <br><br>

    <button type="submit">
        Modifier le menu
    </button>

</form>