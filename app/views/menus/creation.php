<h1>Créer un menu</h1>

<form method="POST" action="/vite-gourmand/public/menus/creation">

    <input type="text" name="titre" placeholder="Titre" required>
    <br><br>

    <textarea name="description" placeholder="Description"></textarea>
    <br><br>

    <input type="number" step="0.01" name="prix" placeholder="Prix" required>
    <br><br>

    <input type="number" name="nombre_personnes_minimum" placeholder="Nombre minimum de personnes" required>
    <br><br>

    <button type="submit">
        Créer le menu
    </button>

</form>