<!-- Pré requis  -->

Projet basé sur symfony-docker de Dunglas : https://github.com/dunglas/symfony-docker
Conteneurs démarrés avec : docker compose up -d

<!-- Installation des bundles  -->

Maker bundle : docker compose exec php composer require symfony/maker-bundle --dev
Doctrine : docker compose exec php composer require symfony/orm-pack
Doctrine migration : docker compose exec php composer require doctrine/migrations
API plateform : docker compose exec php composer require api

<!-- Commandes utiles pour la BDD  -->

Créer la base : docker compose exec php bin/console doctrine:database:create
Créer une migration : docker compose exec php bin/console make:migration
Appliquer une migration : docker compose exec php bin/console doctrine:migrations:migrate
Aller dans la base : docker exec -it edition-livres-database-1 psql -U ... -d ... database


<!-- API plateform -->

http://localhost:8000/api

<!-- Requête de base SQL (exemple avec une table user)-->

Lire donnée SELECT  
Tout récuperer : SELECT * FROM users;
Récuperer seulement certaines colonnes : SELECT id, name, email FROM users;
Avec une condition where : SELECT * FROM users WHERE id = 1;
Avec un tri : SELECT * FROM users ORDER BY name ASC;   -- Croissant
              SELECT * FROM users ORDER BY name DESC;  -- Décroissant
Limite résultat : SELECT * FROM users LIMIT 10;

Ajout donnée INSERT 
Insérer une ligne complète : INSERT INTO users (name, email) 
VALUES ('Alice', 'alice@example.com');
Plusieurs lignes : INSERT INTO users (name, email) 
VALUES ('Bob', 'bob@example.com'),
       ('Charlie', 'charlie@example.com');

Modifier données UPDATE 
Modif une ligne : UPDATE users 
SET email = 'newalice@example.com' 
WHERE id = 1;
<!-- Toujours mettre un WHERE, sinon ça mettra à jour toutes les lignes. -->

Supprimer données DELETE
Supp une ligne : DELETE FROM users WHERE id = 1;
Supprimer toutes les lignes :DELETE FROM users;

