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
![Schéma des tables et champs](./Voiture.png)

Commande Entity (pour crée les champs et tables de données)<br>





