# Thème Motaphoto — Projet 11 OpenClassrooms

Base du thème personnalisé pour Nathalie Mota (Étape 1 du scénario).

## Structure créée

```
motaphoto-theme/
├── style.css              → en-tête du thème + styles de base (header, footer, modale)
├── functions.php          → setup du thème, enqueue CSS/JS, menus
├── index.php              → template de secours (obligatoire)
├── header.php             → logo + menu + bouton contact
├── footer.php             → footer + inclusion modale + inclusion lightbox
├── page.php               → template des pages (accueil, etc.)
├── single.php              → template des articles standards (futur blog)
├── template-parts/
│   └── modal-contact.php  → contenu de la modale (Contact Form 7)
├── js/
│   └── scripts.js         → JS modale + menu burger
├── Css/                   → dossier CSS du thème
└── assets/                → (à créer) placer ici le logo extrait de la maquette
```

## À faire avant de pousser sur GitHub

1. **Logo** : extraire le logo de la maquette Figma, le placer dans `/assets/logo.svg` (ou activer un logo personnalisé depuis Apparence > Personnaliser, déjà supporté dans `functions.php`).
2. **Polices** : la police Poppins est chargée depuis Google Fonts à titre d'exemple dans `functions.php` — remplacez par la police réelle de la maquette. Pour de meilleures performances (Green IT), pensez à terme à héberger les fichiers de police en local plutôt que d'appeler Google Fonts.
3. **Contact Form 7** : installer le plugin, créer le formulaire, remplacer `id="XX"` dans `template-parts/modal-contact.php` par l'ID réel du formulaire.
4. **Menu** : aller dans Apparence > Menus, créer un menu, l'assigner à l'emplacement "Menu principal" (et éventuellement "Menu footer").
5. **CSS** : le fichier `style.css` contient une base fonctionnelle (header, footer, modale, responsive) mais **doit être ajusté aux couleurs, espacements et polices exacts de la maquette Figma**.

## Commandes Git pour démarrer

```bash
cd wp-content/themes
git clone <url-de-votre-repo-vide> motaphoto-theme
# copier les fichiers de ce dossier dans le dossier cloné
cd motaphoto-theme
git add .
git commit -m "Étape 1 : thème de base, header, footer, modale de contact"
git push origin main
```

## Prochaine étape (Étape 2)

Installer CPT UI et SCF pour créer le CPT `photo`, les taxonomies `catégorie`/`format`, et les champs `type`/`référence`. Une zone est déjà prévue dans `functions.php` pour accueillir ce code si vous préférez tout gérer par code plutôt que par les plugins.
