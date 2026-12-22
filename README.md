# Art Gallery : galerie d'art en ligne

Site d'une galerie d'art fictive : les visiteurs parcourent les œuvres et les commentent, l'administrateur gère le catalogue et modère les commentaires.

Projet réalisé par **Simon Van Geel** pendant sa formation Webdeveloper (EAFC Namur-Cadets, 2025).

## Aperçu

![Accueil avec carrousel d'œuvres](docs/captures/home.webp)

| Catalogue paginé | Fiche d'une œuvre |
|---|---|
| ![Catalogue des œuvres](docs/captures/collection.webp) | ![Fiche détaillée d'une œuvre](docs/captures/detail.webp) |

## Fonctionnalités

**Côté visiteur**
- Accueil avec un carrousel des dernières œuvres
- Catalogue paginé, six œuvres par page
- Fiche détaillée : description, catégorie, technique et dimensions
- Inscription et connexion
- Commentaires avec une note, réservés aux utilisateurs connectés
- Formulaire de contact protégé par reCAPTCHA

**Côté administrateur**
- Ajout, modification et suppression des œuvres, avec envoi d'image
- Choix des œuvres publiées ou non dans le catalogue
- Modération : chaque commentaire peut être masqué ou republié

## Technologies

| Partie | Outils |
|---|---|
| Back-end | PHP 8.2+, Symfony 7.4, Doctrine ORM |
| Front-end | Twig, Bootstrap 5, Stimulus, Turbo, AssetMapper |
| Base de données | MySQL 8 |
| Bundles | KnpPaginator (pagination), VichUploader (images), EWZRecaptcha (anti-spam) |

## Points techniques

- **Accès par rôle** : tout ce qui commence par `/admin` est réservé à `ROLE_ADMIN`, dans [`security.yaml`](config/packages/security.yaml).
- **Connexion limitée** : trois tentatives par quart d'heure, grâce au `login_throttling` de Symfony.
- **Relations Doctrine** : une œuvre appartient à une catégorie et peut avoir une technique ; un commentaire est lié à une œuvre et à son auteur.
- **Données de démonstration** : des fixtures créent les catégories, les techniques, dix œuvres et deux comptes.

## Installation

Prérequis : PHP 8.2 ou plus, Composer, MySQL 8 et [Symfony CLI](https://symfony.com/download).

```bash
git clone https://github.com/Simon-Van-Geel/gallery-symfony.git
cd gallery-symfony
composer install
```

Créez un fichier `.env.local` avec vos propres valeurs :

```dotenv
APP_SECRET=une_chaine_aleatoire
DATABASE_URL="mysql://utilisateur:mot_de_passe@127.0.0.1:3306/gallery?serverVersion=8.0.32&charset=utf8mb4"
MAILER_DSN=smtp://localhost:1025
EWZ_RECAPTCHA_SITE_KEY=votre_cle_de_site
EWZ_RECAPTCHA_SECRET=votre_cle_secrete
```

Les clés reCAPTCHA se créent sur [la console Google](https://www.google.com/recaptcha/admin). En local, un outil comme [Mailpit](https://mailpit.axllent.org) permet de lire les e-mails du formulaire de contact.

Puis créez la base, chargez les données de démonstration et lancez le site :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
symfony serve
```

Les comptes de démonstration, un administrateur et un utilisateur, sont définis dans [`UserFixtures`](src/DataFixtures/UserFixtures.php).

## Auteur

**Simon Van Geel**, développeur web : [portfolio](https://simon-van-geel.github.io) · [LinkedIn](https://www.linkedin.com/in/simon-van-geel-4288a1433/)
