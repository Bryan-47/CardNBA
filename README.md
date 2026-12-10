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
| `/` | GET | connecté (`AuthMiddleware`) |
| `/logout` | POST | connecté (`AuthMiddleware`) |
| `/admin` | GET | admin (`AuthMiddleware` + `RoleMiddleware`) |

## Middleware

`AuthMiddleware` répond à « est-ce que quelqu'un a le droit d'entrer ici ? » : sans session, redirection 302 vers `/login` ; sinon l'utilisateur est ajouté à la requête (`$request->getAttribute('user')`).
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
src/Controllers/HomeController      accueil protégé
src/Controllers/AdminController     liste des utilisateurs (admin)
src/Models/User                     entité + accès à la table users (rôle, equipe_id)
src/Services/AuthService            inscription, connexion, session
src/Views/                          layout, auth, home, admin
config/db/init.sql                  tables equipes et users + comptes de test
```

Flux : **Route → Middleware → Controller → Service → Model → View**.
