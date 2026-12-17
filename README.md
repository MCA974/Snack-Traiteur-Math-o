# Snack Traiteur « Le p'tit Payet »

Application web **mobile-first** de commande de repas en ligne pour le snack traiteur **Le p'tit Payet** (La Réunion).

Les clients consultent la carte du jour sans créer de compte, préparent leur panier en session et valident leur commande pour un retrait sur place (paiement uniquement en espèces au comptoir). Un espace gérant protégé permet à M. Payet de suivre les commandes du jour et de gérer la carte et les fiches repas.

---

## Stack technique

- **Backend :** PHP 8.4 / CakePHP 5.4 (`cakephp/cakephp: 5.4.*`)
- **Base de données :** PostgreSQL
- **Authentification :** `cakephp/authentication` (`^4.2`)
- **Migrations & seeds :** `cakephp/migrations` (`^5.0`)
- **Tests & qualité :** PHPUnit 13 & CakePHP CodeSniffer (`phpcs`)
- **Déploiement :** Docker (`php:8.4-apache`) sur **Render** (`render.yaml`)
- **Fuseau horaire & locale :** `Indian/Reunion` / `fr_FR`

---

## Fonctionnalités

### Espace client (public)
- **Carte du jour (`/`) :** affichage des plats proposés le jour même, prix, description, liste des allergènes présents et badge **« Épuisé »** si un plat n'est plus disponible.
- **Fiche plat (`/plats/view/{id}`) :** détails complets, avertissement allergènes et ajout au panier (bloqué si le plat est épuisé ou hors carte).
- **Panier en session (`/panier`) :** ajout, incrémentation/décrémentation, suppression et recalcul automatique du total côté serveur.
- **Passage de commande (`/commandes/passer` & `/commandes/confirmation/{id}`) :** formulaire client (nom, téléphone, heure de retrait souhaitée, notice RGPD), génération du numéro de commande et récapitulatif.

### Espace gérant (`/gestion`, authentification requise)
- **Connexion (`/gestion/connexion`) :** accès réservé au gérant.
- **Commandes du jour (`/gestion/commandes`) :** liste des commandes en cours avec rafraîchissement automatique toutes les 15 secondes et bouton **« Valider / Remise au client »**.
- **Gestion de la carte (`/gestion/carte`) :** activation/retrait des plats au menu du jour et bascule du statut **« Épuisé / Remettre en stock »**.
- **Fiches repas (`/gestion/plats/ajouter`, `/gestion/plats/modifier/{id}`) :** création/édition des plats, sélection des allergènes et upload de photo (compressée en WebP via GD si disponible et stockée en base PostgreSQL pour résister au redémarrage des conteneurs éphémères).

---

## Installation en local

### Prérequis
- PHP >= 8.2 (testé avec PHP 8.4) avec les extensions `intl`, `pdo_pgsql`, `fileinfo` (et `gd` avec support WebP pour la compression d'images)
- Composer
- PostgreSQL (avec une base dédiée, ex. `p_tit_payet`)

### Étapes

1. **Installer les dépendances PHP :**
   ```bash
   composer install
   ```

2. **Configurer la base de données locale :**
   Copier `config/app_local.example.php` vers `config/app_local.php` et renseigner les accès PostgreSQL dans `'Datasources' => ['default' => ...]` ainsi que `'Security' => ['salt' => ...]`.

3. **Appliquer les migrations et charger les données initiales :**
   ```bash
   php bin/cake.php migrations migrate
   php bin/cake.php seeds run
   ```

4. **Lancer le serveur de développement CakePHP :**
   ```bash
   php bin/cake.php server -p 8765
   ```
   L'application est accessible sur `http://localhost:8765`.

### Compte gérant de démonstration
Créé par `config/Seeds/UsersSeed.php` :
- **URL :** `/gestion/connexion`
- **Email :** `payet@leptitpayet.re`
- **Mot de passe :** `Payet2026!`

---

## Tests et qualité de code

- **Lancer la suite de tests PHPUnit :**
  ```bash
  composer test
  ```
- **Vérifier le respect des conventions CakePHP (PHPCS) :**
  ```bash
  composer cs-check
  ```
- **Exécuter les deux vérifications :**
  ```bash
  composer check
  ```

---

## Déploiement (Render)

Le déploiement est configuré via `render.yaml` et `Dockerfile` :
- Une base PostgreSQL managée (`le-ptit-payet-db`) et un service web Docker (`le-ptit-payet`).
- Au démarrage du conteneur, `docker/entrypoint.sh` injecte `docker/app_local.prod.php` (lecture de `DATABASE_URL`, `SECURITY_SALT`, `RENDER_EXTERNAL_URL`), exécute les migrations (`migrations migrate --no-lock`) puis les seeds idempotents (`seeds run --yes`).
- Les photos uploadées des plats sont stockées dans PostgreSQL (`photo_mime`, `photo_data`) et servies via `/plats/photo/{id}` avec en-têtes de cache HTTP (`ETag`, `Cache-Control`).

---

## Documentation du projet (`/docs`)

- [01 — Cadrage](docs/01-cadrage.md)
- [02 — Compte rendu](docs/02-compte-rendu.md)
- [03 — Utilisateurs](docs/03-utilisateurs.md)
- [04 — Utilisation](docs/04-utilisation.md) & [Diagramme de cas d'utilisation](docs/04-diagramme-cas-utilisation.png)
- [05 — Spécifications techniques](docs/05-specs-techniques.md) & [Schéma d'architecture](docs/05-schema-architecture.png)
- [06 — Maquette](docs/06-maquette.md), [Maquette écrans](docs/06-maquette-ecrans.png) & [Schéma d'enchaînement](docs/06-schema-enchainement.png)
- [07 — Cahier de recette](docs/07-cahier-de-recette.md)
