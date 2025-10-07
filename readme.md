# Projet Symfony - Gestion de Joueurs et Reviews

## Description
Cette application Symfony permet de gérer des **joueurs**, leurs **reviews**, ainsi que les **catégories** et **niveaux** associés.  
Elle inclut des fixtures pour peupler la base de données avec des exemples.

---

## 1. Installation

1. Cloner le projet :

git clone <votre-repo.git>
cd <nom-du-projet>
Installer les dépendances avec Composer :

composer install
Copier le fichier .env.example et créer un fichier .env.local pour votre configuration locale :

cp .env.example .env.local
Modifier .env.local avec vos identifiants MariaDB, Mailer, et autres variables nécessaires.

2. Création de la base de données
Créer la base de données avec Doctrine :


php bin/console doctrine:database:create
Mettre à jour le schéma :


php bin/console doctrine:schema:update --force
ou, si vous utilisez les migrations :


php bin/console doctrine:migrations:migrate
3. Chargement des fixtures
Pour charger les données initiales (catégories, niveaux, joueurs, utilisateurs, reviews) :


php bin/console doctrine:fixtures:load
⚠️ Cette commande supprime les données existantes et les remplace par les fixtures.

4. Comptes de test
Rôle	Email	Mot de passe
Admin	admin@example.com	admin123
User	user@example.com	user123

Ces comptes sont créés via les fixtures UserFixtures.
Les mots de passe sont hashés via Symfony PasswordHasher.

5. Commandes utiles
Lancer le serveur Symfony :


symfony server:start

Vider le cache :
php bin/console cache:clear

Voir les routes disponibles :
php bin/console debug:router

6. Remarques
.env.example contient uniquement des valeurs d’exemple, jamais de mots de passe réels.

.env.local est utilisé pour la configuration locale et ne doit pas être commité.

Tous les Levels et Categories sont utilisés dans les fixtures pour les joueurs.

Les Reviews sont liées à des joueurs et à des utilisateurs existants.

---

