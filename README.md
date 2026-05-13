# ESATIC TWIN — Application Gestion des Étudiants

Application web de gestion des étudiants développée avec **Laravel 11** et **MySQL**.

## 🚀 Démarrage Rapide

### 1. Créer la base de données
```bash
Double-cliquez sur : create-database.bat
```

### 2. Installer le projet
```bash
Double-cliquez sur : install.bat
```

### 3. Démarrer le serveur
```bash
Double-cliquez sur : start.bat
```

Ouvrez : **http://localhost:8000**

---

## 📋 Fonctionnalités

- ✅ Gestion complète des étudiants (CRUD)
- ✅ Upload et affichage de photos
- ✅ Gestion des filières
- ✅ Validation des formulaires
- ✅ Interface responsive
- ✅ **Images conservées sur GitHub**

---

## 📸 Images et GitHub

Les photos des étudiants sont **versionnées sur Git** !

- Dossier : `storage/app/public/uploads/`
- Les images sont conservées après `git clone`
- Projet prêt à l'emploi avec données de démo

Pour plus d'infos : voir `IMAGES-GITHUB.txt`

---

## 🛠️ Technologies

- Laravel 11
- PHP 8.2+
- MySQL 8.3
- Eloquent ORM
- Blade Templates

---

## 📁 Structure

```
app/
├── Http/Controllers/
│   ├── EtudiantController.php
│   └── FiliereController.php
├── Models/
│   ├── Etudiant.php
│   └── Filiere.php
database/
├── migrations/
└── seeders/
resources/views/
├── etudiants/
├── filieres/
└── layouts/
storage/app/public/uploads/
└── (photos des étudiants - versionnées)
```

---

## 🗄️ Accès à la base de données

**phpMyAdmin :** http://localhost/phpmyadmin

Ou double-cliquez sur : `ouvrir-phpmyadmin.bat`

---

## 📝 Scripts disponibles

- `menu.bat` - Menu principal
- `start.bat` - Démarrer le serveur
- `install.bat` - Installer le projet
- `create-database.bat` - Créer la BDD
- `reset-database.bat` - Réinitialiser la BDD
- `clear-cache.bat` - Nettoyer le cache
- `ouvrir-phpmyadmin.bat` - Ouvrir phpMyAdmin
- `voir-donnees.bat` - Voir les données

---

## 📖 Documentation

- `README.md` - Ce fichier
- `INSTALLATION.md` - Guide d'installation détaillé
- `IMAGES-GITHUB.txt` - Guide pour les images sur GitHub

---

**Projet ESATIC TWIN - TP2 Laravel**
