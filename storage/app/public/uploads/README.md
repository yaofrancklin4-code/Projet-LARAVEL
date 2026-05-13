# Dossier des photos des étudiants

Ce dossier contient toutes les photos uploadées des étudiants.

## 📁 Contenu

- Photos des étudiants au format JPG, PNG, GIF, WEBP
- Taille maximale : 2 Mo par image
- Nommage automatique par Laravel

## 🔄 Versionnement

Ce dossier est **versionné sur Git** pour conserver les images de démonstration.

Après un `git clone`, les images seront présentes et le site fonctionnera immédiatement.

## 🔗 Accès

Les images sont accessibles via le lien symbolique :
- Stockage : `storage/app/public/uploads/`
- Accès web : `public/storage/uploads/`
- URL : `http://localhost:8000/storage/uploads/nom_image.jpg`

## ⚙️ Configuration

Pour créer le lien symbolique après un clone :
```bash
php artisan storage:link
```

## 📝 Note

Les images sont conservées sur GitHub pour faciliter la démonstration du projet.
