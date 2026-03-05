# CRUD Angular + XAMPP (Posts)

Application CRUD **Posts** : frontend Angular et API PHP sur XAMPP (MySQL).

## Structure

- **frontend/** — Projet Angular (liste, création, modification, suppression des posts)
- **api/** — API PHP à déployer dans XAMPP (htdocs)
- **database/** — Script SQL pour créer la base et la table

---

## 1. XAMPP : base de données

1. Démarrer **XAMPP** et lancer **Apache** et **MySQL**.
2. Ouvrir dans le navigateur : **http://localhost/angular-crud-api/install.php**  
   → Crée la base `angular_crud` et la table `posts`.

Ou manuellement dans **phpMyAdmin** (http://localhost/phpmyadmin) : exécuter le contenu de `database/schema.sql`.

---

## 2. XAMPP : API PHP

1. Copier le dossier **api** du projet dans **htdocs** de XAMPP.
2. Renommer le dossier en : **angular-crud-api**

Vous devez avoir :

- `C:\xampp\htdocs\angular-crud-api\config.php`
- `C:\xampp\htdocs\angular-crud-api\api\posts.php`

3. Tester l’API : http://localhost/angular-crud-api/api/posts.php  
   → Réponse JSON (liste de posts ou `[]`).

---

## 3. Lancer le frontend Angular

```bash
cd frontend
npm install
ng serve
```

Ouvrir http://localhost:4200 (ou http://localhost:4201 si 4200 est utilisé).

L’API est appelée à : **http://localhost/angular-crud-api**. Pour changer l’URL : `frontend/src/app/services/post.service.ts` → constante `API_URL`.

---

## Résumé des URLs

| Élément   | URL |
|-----------|-----|
| Application | http://localhost:4200 ou 4201 |
| API posts | http://localhost/angular-crud-api/api/posts.php |
| Installation | http://localhost/angular-crud-api/install.php |
| phpMyAdmin | http://localhost/phpmyadmin |

---

## Fonctionnalités

- **Liste** des posts (tableau)
- **Créer** un post (titre, contenu, auteur)
- **Modifier** un post
- **Supprimer** un post (avec confirmation)

Champs : Titre, Contenu, Auteur.
