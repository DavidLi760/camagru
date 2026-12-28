# Camagru

Application web de montage photo : webcam ou image envoyée, superposition côté serveur, galerie publique avec likes et commentaires.

PHP 8.4 sans framework ni librairie externe, MariaDB, Apache, JavaScript natif.

## Installation

```bash
cp .env.example .env          # puis changer les mots de passe
docker compose up --build -d
```

- Site : http://localhost:8080
- Emails envoyés par le site (Mailpit) : http://localhost:8025

Les tables sont créées au premier démarrage.

## Commandes utiles

```bash
docker compose logs -f web    # erreurs PHP
docker compose down           # arrêter, en gardant les données
docker compose down -v        # arrêter et tout effacer (base et photos)
```

## Organisation

- `public/` : seul dossier exposé, avec le routeur (`index.php`), le CSS, le JavaScript et les images à superposer
- `src/controllers/` : une fonction par action
- `src/models/` : les requêtes SQL
- `src/views/` : le HTML
- `src/Montage.php` : la fabrication de l'image finale
- `public/fonts/` : police de titre Bricolage Grotesque (licence libre OFL)
- `docker/` : configuration d'Apache et de PHP, tables de la base
