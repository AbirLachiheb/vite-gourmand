# 🍽️ Vite & Gourmand

Application web développée dans le cadre de l’ECF du titre professionnel Développeur Web et Web Mobile.

Le projet permet à l’entreprise “Vite & Gourmand” de gérer ses menus, ses commandes clients et son espace d’administration grâce à une architecture MVC en PHP.

---

# 🚀 Fonctionnalités

## 👤 Authentification
- Inscription utilisateur
- Connexion sécurisée
- Déconnexion
- Gestion des sessions
- Mot de passe oublié
- Validation des mots de passe forts
- Email de bienvenue

---

## 🔐 Gestion des rôles
- Utilisateur
- Employé
- Administrateur

---

## 🍽️ Gestion des menus
- Affichage des menus
- CRUD complet des menus
- Gestion des thèmes
- Gestion des régimes
- Relations menus/plats

---

## 🛒 Gestion des commandes
- Création de commandes
- Historique des commandes
- Gestion des statuts
- Validation employé
- Réduction automatique selon conditions

---

## ⭐ Avis clients
- Création d’avis
- Validation des avis
- Stockage MongoDB
- Affichage des avis validés

---

## 📊 Administration
- Dashboard administrateur
- Dashboard employé
- Statistiques
- Gestion des commandes

---

## 📞 Contact
- Formulaire de contact
- Informations entreprise

---

# 🛠️ Technologies utilisées

## Front-end
- HTML5
- CSS3
- Bootstrap 5
- JavaScript

## Back-end
- PHP 8
- Architecture MVC

## Bases de données
- MySQL
- MongoDB

## Serveur local
- XAMPP

## Gestion dépendances
- Composer

---

# 📂 Structure du projet

```bash
vite-gourmand/
│
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
│
├── config/
├── database/
├── docs/
├── public/
├── routes/
├── src/
├── vendor/
│
├── composer.json
├── composer.lock
├── README.md
```

# ⚙️ Installation du projet
1. Cloner le dépôt
```bash
git clone https://github.com/AbirLachiheb/vite-gourmand.git
```

2. Installer le projet dans XAMPP
Placer le dossier dans :
```bash
C:\xampp\htdocs\
```

3. Démarrer XAMPP
Activer :
    Apache
    MySQL


# 🗄️ Base de données MySQL
Créer une base de données : 

```sql
vite_gourmand
```

Puis importer le fichier SQL présent dans le dossier :
database/


# 🍃 MongoDB
MongoDB est utilisé pour :
- les avis clients
- certaines statistiques
Vérifier que MongoDB est installé et lancé.


# ▶️ Lancer le projet
Accéder à :
```bash
http://localhost/vite-gourmand/public
```


# 👥 Comptes de test
⚠️ Les comptes de test ont été créés avant la mise en place de la validation des mots de passe forts.

Administrateur
Email : jose@admin.com
Mot de passe : azerty

Employé
Email : julie@employe.com
Mot de passe : azerty

Utilisateur
Email : abir@user.com
Mot de passe : azerty

# 🔒 Sécurité
Le projet intègre :
- Sessions PHP
- Gestion des rôles
- Protection des routes
- Requêtes préparées PDO
- Hash des mots de passe
- Validation des mots de passe forts
- Protection XSS avec htmlspecialchars()


# 📱 Responsive Design
L’application est responsive grâce à Bootstrap 5 et compatible :
- mobile
- tablette
- desktop

# 📌 Auteur
Projet réalisé par Abir CHIBANI dans le cadre de l’ECF Studi – TP Développeur Web et Web Mobile.