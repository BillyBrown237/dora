# Dora RH

Application de gestion des ressources humaines développée en PHP (MVC maison), sans framework externe. Interface entièrement en français.

---

## Fonctionnalités

### Employés
- Liste complète avec filtres (recherche par nom, département, statut)
- Ajout, modification, suppression d'un employé
- Champs : nom, prénom, email, téléphone, département, poste, type de contrat, date d'embauche, salaire, statut (Actif / Inactif), adresse
- Gestion des accès applicatifs par employé (rôle + mot de passe)
- Définition d'un code PIN (utilisé pour la pointeuse)

### Départements
- Liste avec nom, responsable, effectif, email, date de création
- Ajout et modification via modal
- Le responsable est lié à un employé existant (clé étrangère)

### Présences
- Enregistrement des présences par jour et par employé
- Statuts : Présent, Absent, Jour férié
- Heures d'entrée et de sortie, calcul automatique de la durée
- Filtres : recherche par nom, période (date début / fin), statut

### Congés
- Demande de congé avec type, dates, raison
- Statuts : En attente, Approuvé, Refusé
- Les RH peuvent approuver ou refuser les demandes
- Filtres par statut et type de congé

### Rapports de présence
- Génération à la demande sur une période et un département
- Statistiques : nombre d'employés, présences, absences, taux de présence
- Détail par employé : présences, absences, heures totales, taux

### Pointeuse (kiosk)
- Interface tactile dédiée accessible sans connexion au backoffice
- Identification par code PIN
- Pointage entrée / sortie en un clic

### Gestion des comptes
- Trois rôles : `admin`, `hr`, `employee`
- Les admins seuls peuvent créer de nouveaux comptes
- Connexion sécurisée par email + mot de passe (bcrypt)

---

## Stack technique

| Couche      | Technologie                        |
|-------------|-----------------------------------|
| Backend     | PHP 8+ (MVC maison, PDO, MySQL)   |
| Base de données | MySQL 5.7+ / MariaDB          |
| Frontend    | HTML, CSS, Vanilla JS (IIFE modules) |
| Serveur     | Apache (XAMPP / WAMP / Laragon)   |

---

## Installation avec XAMPP ou WAMP

> XAMPP et WAMP sont interchangeables pour ce projet. Les étapes sont identiques.

### 1. Prérequis

- [XAMPP](https://www.apachefriends.org/) ou [WAMP](https://www.wampserver.com/) installé
- PHP >= 8.0 et MySQL activés

### 2. Placer les fichiers

Copiez le dossier du projet dans le répertoire web de votre serveur :

- **XAMPP** → `C:\xampp\htdocs\dora\`
- **WAMP** → `C:\wamp64\www\dora\`

### 3. Créer la base de données

1. Démarrez Apache et MySQL depuis le panneau de contrôle XAMPP/WAMP
2. Ouvrez [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3. Cliquez sur **Importer** (ou **SQL** dans la barre du haut)
4. Importez le fichier `database/schema.sql`

Cela crée la base `dora_rh` avec toutes les tables et quelques données de départ (postes, types de congé).

### 4. Configurer la connexion

Ouvrez `config/database.php` et vérifiez les paramètres :

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'dora_rh',
    'username' => 'root',
    'password' => '',   // vide par défaut sur XAMPP/WAMP
];
```

Modifiez `password` si vous avez défini un mot de passe MySQL.

### 5. Créer le compte administrateur

Dans votre navigateur, ouvrez :

```
http://localhost/dora/setup.php
```

Cela crée automatiquement le premier compte admin :

| Champ          | Valeur            |
|----------------|-------------------|
| Email          | admin@dora.local  |
| Mot de passe   | Admin1234         |

> **Important :** supprimez `setup.php` après cette étape ou changez le mot de passe immédiatement après la première connexion.

### 6. Accéder à l'application

```
http://localhost/dora/
```

Connectez-vous avec les identifiants créés à l'étape 5.

---

## Structure du projet

```
dora/
├── app/
│   ├── Controllers/     # Un contrôleur par module
│   ├── Core/            # Router, BaseController, Request…
│   ├── Middleware/      # Auth, etc.
│   ├── Models/          # Accès base de données (PDO)
│   └── Views/           # Templates PHP par module
├── assets/
│   ├── css/             # Feuille de style principale (app.css)
│   └── js/              # Modules JS (un fichier par page)
├── config/
│   └── database.php     # Paramètres de connexion
├── database/
│   └── schema.sql       # Schéma complet + données de départ
├── index.php            # Point d'entrée unique (front controller)
└── setup.php            # Initialisation du compte admin (à supprimer après usage)
```

---

## Comptes par défaut

| Rôle  | Email             | Mot de passe |
|-------|-------------------|--------------|
| Admin | admin@dora.local  | Admin1234    |

Les comptes RH et employés sont créés depuis l'interface (menu **Créer un utilisateur**, accessible aux admins uniquement).
