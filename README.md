## Scrum PFA – PHP MVC Demo

### Prérequis
- PHP 8+
- MySQL (MariaDB) via XAMPP
- Composer non requis

### Installation
1. Crée la base `scrum_pfa` dans phpMyAdmin (utf8mb4).
2. Importe `sql/database.sql` (schéma + données de démo).
3. Vérifie `config.php` (host/user/pass).
4. Lance un serveur local : `php -S localhost:8000` depuis la racine.
5. Ouvre `http://localhost:8000/index.php?page=login`.

Comptes de test :  
- admin@scrum.com / password  
- po@scrum.com / password  
- dev1@scrum.com / password

### Structure
- `index.php` : front controller (routes `page=`).  
- `controllers/` : login, dashboard, projects, backlog (stories), sprints, tasks, retro, users, auth.  
- `models/` : PDO + CRUD (User, Project, Sprint, Story, Task, Retro).  
- `includes/` : fonctions utilitaires, auth, permissions, upload.  
- `views/` : placeholders + layouts.  
- `sql/` : `database.sql` (schéma + seed), `sample_data.sql` (réinjection seed).

### Notes
- Mot de passe hashé pour “password”.  
- Rôles : admin, product_owner, developer (droits basiques dans les contrôleurs).  
- Pas de composer, pas de framework ; c’est volontairement simple.
