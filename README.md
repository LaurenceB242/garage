<hr>
Commenter mes étapes symfony<br>

crée le projet web avec : symfony new garage --version="7.4.*" --webapp

cd garage et code . pour entrer dans le bon fichier de code
<hr>
Mes installations : <br>

composer require symfony/webpack-encore-bundle symfony/ux-turbo symfony/stimulus-bundle <br>
npm install <br>
npm install bootstrap@v5.3.9 <br>
npm install bootstrap-icons --save-dev <br>
composer install <br>
composer require symfony/rate-limiter <br> 
composer require --dev orm-fixtures fakerphp/faker <br>
composer require logger -> met à jour les fichiers composer.json et composer.lock, puis place le code dans le dossier vendor/<br>

<hr>
Commande Git<br>

git init (initialisé)<br>
git branch -M main (mettre sur la branche principale)<br>
git remote add origin lien du dépot.git<br>
git pull origin main --allow-unrelated-histories (MAJ récupérer en local pour la license et le readme)<br>
<hr>

Commande bdd symfo <br>

(avant dans .env donnée root et le nom projet et là en mysql -> DATABASE_URL="mysql://root:@127.0.0.1:3306/garage?serverVersion=8.0.32&charset=utf8mb4" ) <br>

php bin/console doctrine:database:create -> (ensuite pour crée la bdd)<br>

mettre sur shéma où papier l'idée des tables et champs<br>
![Schéma des tables et champs](./docs/Voiture.png)

Commande Entity (pour crée les champs et tables de données)<br>

php bin/console make:entity Voiture -> crée la table voiture avec un fichier entity Voiture.php et un répository pour VoitureRepository<br>

repository : C'est la classe chargée de faire les recherches et requêtes en base de données pour l'entité <br>

entity : C'est la représentation d'une voiture en code PHP. <br>

!!! Jamais mettre id dans les champs car symfo le met automatiquement

### Voiture
* `id` (integer, clé primaire auto)
* `marque` (string)
* `modele` (string)
* `imageCover` (string)
* `km` (integer)
* `prix` (integer)
* `nbProprietaires` (integer)
* `cylindre` (integer)
* `puissance` (integer)
* `carburant` (string)
* `anneeCirculation` (integer)
* `transmission` (string)
* `description` (text)
* `options` (text)

### Galerie
* `id` (integer, clé primaire auto)
* `path` (string)
* `voiture` (relation ManyToOne vers Voiture -> colonne `voiture_id`)

### User
* `id` (integer, clé primaire auto)
* `email` (string)
* `roles` (json)
* `password` (string)
* `nom` (string)
* `prénom` (string)

Entrer les tables et champs sur symfony<br>
![tables et champs symfo](./docs/entity.png)

Crée une relation entre 2 tables<br>
![relation symfo](./docs/relation.png)

Crée une table user<br>
![user symfo](./docs/user.png)

Générer une migration<br>
php bin/console make:migration <br>

Crée les tables dans mysql et wamp<br>
php bin/console doctrine:migrations:migrate<br>

Permet vérifier que mon mapping et la base de donnée fonctionne<br>
php bin/console doctrine:schema:validate<br>

Résultat après ses commandes<br>
(./docs/exportbdd.pnguser.png)<br>
![voiture vide](./docs/voiturevide.png)<br>
![galerie vide](./docs/galerievide.png)<br>
![user vide](./docs/uservide.png)<br>
<hr>

jeux de fausses données <br>
php bin/console make:fixtures -> crée <br>
php bin/console doctrine:fixtures:load -> chargé les fausses données en bdd <br>

modif pour crée les fausses données dans DataFixtures/AppFixtures <br>
![code fixtures](./docs/codeFixtures.png)<br>

la partie créations données voitures <br>
![fixtures voitures](./docs/fixturesVoitures.png)<br>

la partie créations données galerie <br>
![fixtures voitures](./docs/fixturesGalerie.png)<br>

la partie créations données users <br>
![fixtures voitures](./docs/fixturesUsers.png)<br>

la partie créations données admin <br>
![fixtures voitures](./docs/fixtureAdmin.png)<br>

Vérification de ce qe contient nôtre projet<br>
php bin/console about<br>
![about](./docs/about.png)<br>
Toute les commandes et debug<br>
php bin/console<br>
<hr>
Créations des pages<br>

d'abord on va crée un controller<br>
php bin/console make:controller HomeController<br>
Sa me crée le controller avec un router et une templates avec ma view<br>

Création de formulaire notament pour connexion où inscription <br>
php bin/console make:form -> pour crée un bête formulaire <br>
php bin/console make:registration-form -> pour crée un formulaire d'inscription préfait<br>
![inscription form](inscriptionForm.png)
php bin/console make:security:form-login -> crée un formulaire de connexion complet<br>
![connexion form](./docs/connexionForm.png)<br>

Comment marche un formulaire symfo<br>
On a le formulaire RegistrationFormType.php -> donne la structure du formulaire<br>
On a le controller RegistrationController.php -> traite le formulaire crée et lit ce qui s'envoie<br>
On a le template register.html.twig -> il va afficher le formulaire en HTML<br>
(Pour la connexion non, en préfait on a dossier Security et Controller sans le dossier Form. On sépare exprès pour une question de sécurité)<br>

Pour les formulaires, on a les twig form<br>
form_start/form_end début où fin d'un formulaire<br>
form_widget(RegistartionForm) permet d'afficher le code HTML d'un formulaire<br>
Pour RegistrationFormType on appel ApplicationType pour simplifier les champs à faire pour le formulaire notament pour réutilisé sous plusieurs formulaire pour les labels et attributs<br>









