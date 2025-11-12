# Mon Projet Laravel 11 Complet

### Ce projet comprend:


**Front Office** : Les utilisateurs peuvent consulter les articles, s'inscrire, se connecter et commenter.
**Back Office** : Les administrateurs peuvent créer, éditer et gérer des articles, utilisateurs (auteurs), catégories, réseaux sociaux, et commentaires. Les auteurs gèrent leurs propres articles et commentaires, et ont accès aux statistiques (nombre d'articles publiés, de commentaires, de vues, etc.).


## Prérequis

Avant de commencer, assurez-vous d'avoir les éléments suivants installés :

-   **Laravel 10/11**
-   **MySQL**
-   **Composer**

## Installation et Configuration

1. **Clonez le repository**  
   [`git clone https://github.com/Penantchionron/MonPortailWeb`](https://github.com/Penantchionron/MonPortailWeb)

    `cd MonPortailWeb`

2. **Installez les dépendances**  
   `composer install`

    `npm install`

3. **Configuration de l'environnement**  
   Copiez le fichier `.env.example` en `.env` et configurez vos informations de connexion à la base de données.

    `cp .env.example .env`

4. **Génération de la clé d'application**  
   `php artisan key:generate`

5. **Migration de la base de données**  
   `php artisan migrate`

## Lancer le Projet

Pour démarrer le serveur local :
`php artisan serve`

Accédez ensuite au projet via `http://localhost:8000`.

## Structure du Projet

-   **/app** : Logique principale de l'application.
-   **/config** : Fichiers de configuration.
-   **/public** : Fichiers accessibles publiquement (CSS, JS, images).
-   **/resources** : Vues et ressources front-end.
-   **/routes** : Définition des routes.
-   **/tests** : Tests unitaires et fonctionnels.

## Contribution

Les contributions sont les bienvenues ! Soumettez une `issue` ou une `pull request` pour des améliorations.

## Licence

Ce projet est sous licence libre. Consultez le fichier LICENSE pour plus de détails.
## Resultat

![alt text](image.png)
![alt text](image-1.png)
![alt text](image-2.png)
