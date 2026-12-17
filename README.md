# CardNBA

Système de login avec rôles (Guide 1 : savoir qui est connecté), architecture **MVC** en **POO**.
PHP 8.2 · Slim 4 · MySQL (PDO) · Docker.

## Démarrage

```bash
cp config/env/.env.conf .env
docker compose down -v
docker compose up -d --build
```

Ouvrir **http://localhost:8080**. `down -v` est nécessaire pour rejouer `config/db/init.sql` après une modification du schéma.

## Comptes de test

| Email | Mot de passe | Rôle | Équipe |
|---|---|---|---|
| admin@cardnba.ch | password123 | admin | aucune (`NULL`) |
| modo@cardnba.ch | password123 | moderateur | 2 (Los Angeles Lakers) |

Les comptes créés via `/signup` ont le rôle `utilisateur`.

## Routes

| URL | Méthode | Accès |
|---|---|---|
| `/signup` | GET, POST | public |
| `/login` | GET, POST | public |
| `/` | GET | public (accueil) |
| `/logout` | POST | public |
| `/equipes` | GET | connecté (`AuthMiddleware`) |
| `/equipes/{id}` | GET | connecté (`AuthMiddleware`) |
| `/admin` | GET | admin (`AuthMiddleware` + `RoleMiddleware`) |

## Middleware

`AuthMiddleware` est le gardien placé avant le contrôleur : si `$_SESSION['user_id']` est vide, redirection 302 vers `/login` et le contrôleur n'est pas exécuté ; sinon l'utilisateur est chargé (`User::findById`) et ajouté à la requête (`$request->getAttribute('user')`).
Il est branché sur le groupe de routes protégées avec `->add(AuthMiddleware::class)`.
`RoleMiddleware` fait le contrôle d'accès grossier par rôle (403 si le rôle n'est pas autorisé).
Filtrer ce que chacun voit (toutes les équipes ou seulement la sienne) se fera dans les contrôleurs et modèles.

## Architecture

```
public/index.php                    point d'entrée (.env, session, body parsing, Slim)
src/Routes/Routes.php               routes, groupes protégés, assemblage des objets
src/Middleware/AuthMiddleware       redirige vers /login si non connecté
src/Middleware/RoleMiddleware       autorise seulement certains rôles
src/Controllers/Controller          classe de base (render, redirect, e)
src/Controllers/AuthController      login, signup, logout
src/Controllers/HomeController      accueil public
src/Controllers/EquipesController   liste et détail des équipes (protégé)
src/Controllers/AdminController     liste des utilisateurs (admin)
src/Models/Database                 connexion PDO partagée
src/Models/Equipe                   entité équipe + accès à la table equipes
src/Models/User                     entité + accès à la table users (rôle, equipe_id)
src/Services/AuthService            inscription, connexion, session
src/Views/                          layout, auth, home, admin, equipes/
config/db/init.sql                  tables equipes et users + comptes de test
```

Flux : **Route → Middleware → Controller → Service → Model → View**.
