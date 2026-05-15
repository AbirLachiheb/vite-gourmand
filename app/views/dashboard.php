<h1>Dashboard</h1>

<p>
    Bienvenue
    <?= $_SESSION['utilisateur']['prenom']; ?>
</p>

<p>
    Email :
    <?= $_SESSION['utilisateur']['email']; ?>
</p>

<p>
    Rôle ID :
    <?= $_SESSION['utilisateur']['role_id']; ?>
</p>

<a href="/vite-gourmand/public/deconnexion">
    Se déconnecter
</a>