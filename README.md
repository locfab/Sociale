# K-Sos (Sociale)

Petit réseau social : profils, mur, photos, vidéos, événements, réactions (likes), commentaires,
amitiés, messagerie privée (`cmgmyr/messenger`) et espace d'administration (middleware `super`).

Porté de Laravel 5.2 vers **Laravel 13** (PHP 8.4), exécuté dans Docker (PHP 8.4 + MySQL 8).

## Démarrage

Prérequis : Docker avec Docker Compose.

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

Le conteneur `app` s'initialise seul au démarrage : création de `.env` depuis `.env.example`,
`composer install` (si `vendor` est vide), génération de `APP_KEY`, attente de MySQL,
`storage:link` et `php artisan migrate`. Le premier démarrage prend donc quelques minutes.
La seconde commande ajoute les données de démonstration (elle est idempotente).

Application : <http://localhost:8082>

Comptes de démonstration (mot de passe : `password`) :

| Compte | Rôle |
|---|---|
| `admin@example.com` | super utilisateur (peut supprimer des utilisateurs dans `/admin/users`) |
| `alice@example.com`, `bob@example.com`, `carla@example.com` | utilisateurs |

Toutes les données de démo sont fictives (générées par `database/seeders/DatabaseSeeder.php` et les factories).

## Commandes utiles

```bash
docker compose exec app php artisan test        # tests PHPUnit (sqlite en mémoire, la base MySQL n'est pas touchée)
docker compose exec app php artisan migrate:fresh --seed   # repartir de zéro
docker compose logs -f app                      # journaux
docker compose down                             # arrêt (ajouter -v pour supprimer la base)
```

La base MySQL n'est pas publiée sur l'hôte. Les fichiers envoyés (photos, vidéos, profils) sont stockés
sur le disque `public` (`storage/app/public`, exposé via `public/storage`).

## Pages principales

`/`, `/login`, `/register`, `/home`, `/about` (mon profil), `/users`, `/messages`,
`/admin/mur` (fil d'actualité), `/admin/posts`, `/admin/photos/create`, `/admin/videos/create`,
`/admin/events`, `/admin/users`, `/admin/friends`.

## Notes de portage

- Authentification : `laravel/ui` (`Auth::routes()`), vues Blade d'origine conservées. La déconnexion se fait en POST.
- `laravelcollective/html` (abandonné) retiré : formulaires réécrits en HTML (`@csrf`, `@method`).
- `hootlex/laravel-friendships` (incompatible : appelle `Event::fire()`) remplacé par `App\Models\Friendship`
  et le trait `App\Models\Concerns\Friendable` (même table `friendships`, mêmes méthodes utilisées par l'app).
- Messagerie : `cmgmyr/messenger` 2.x (compatible Laravel 13), migrations du paquet conservées.
- Médias : plus d'écriture dans `public/img`, tout passe par le disque `public` (`storage:link`).
- `users.type` a désormais une valeur par défaut (0), ce qui corrige l'inscription (colonne non nulle sans défaut).
