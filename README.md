# Eloria — thème WordPress

Thème block (Full Site Editing) pour **ELORIA**, marque de bijoux contemporains — *Jewelry for the moments that matter*.

Toute la page d'accueil est construite avec des blocs WordPress : textes, images, boutons, couleurs et polices se modifient directement dans l'éditeur de site.

![Aperçu du thème](screenshot.png)

## Installation

1. Télécharger le dépôt en ZIP (**Code → Download ZIP**).
2. Dans WordPress : **Apparence → Thèmes → Ajouter → Téléverser un thème**, choisir le ZIP, puis **Activer**.
3. Dans **Réglages → Lecture**, laisser « Vos derniers articles » : le modèle `front-page` est utilisé automatiquement pour l'accueil.

Prérequis : WordPress 6.5 ou plus, PHP 7.4 ou plus.

## Contenu

| Élément | Fichier |
| --- | --- |
| Couleurs, polices, tailles, espacements | `theme.json` |
| Modèles (accueil, page, article, blog, 404) | `templates/` |
| En-tête et pied de page | `parts/`, `patterns/header.php`, `patterns/footer.php` |
| Sections de l'accueil (compositions réutilisables) | `patterns/` |
| Styles des composants | `assets/css/eloria.css` |
| Interactions | `assets/js/eloria.js` |
| Images et polices auto-hébergées | `assets/images/`, `assets/fonts/` |

Les sections sont aussi disponibles dans l'inserteur de blocs, catégorie **Eloria** : Hero, Categories, New collection, Best sellers, Personalize, Brand story, Gifts, Promises, Newsletter.

## Fonctionnalités

- **Best-sellers filtrables** : les cartes catégories et les liens des sections appliquent le bon filtre.
- **Panier en tiroir** : dialogue accessible, sauvegardé dans le navigateur, seuil de livraison offerte, demande de commande par e-mail.
- **Newsletter intégrée à WordPress** : les inscriptions sont enregistrées dans le site (route REST `eloria/v1/subscribe`) et visibles dans **Outils → Eloria newsletter**, avec export CSV.
- **Accessibilité WCAG AA** : contrastes ≥ 4,5:1, focus visible, cibles de 44 px, lien d'évitement, `prefers-reduced-motion`.
- **Performance** : images WebP recadrées par format, polices locales, script chargé en `defer`.

## Personnalisation

- **Adresse des commandes** : par défaut l'e-mail d'administration du site. Pour la changer :

  ```php
  add_filter( 'eloria_shop_email', fn() => 'commandes@eloria.com' );
  ```

- **Seuil de livraison offerte** (150 par défaut) :

  ```php
  add_filter( 'eloria_free_shipping_threshold', fn() => 200 );
  ```

- **Nouvel abonné** : le hook `eloria_new_subscriber` reçoit l'adresse, pour l'envoyer vers Brevo, Mailchimp, etc.

- **Produits** : la grille est définie dans `patterns/bestsellers.php`. Pour une vraie boutique (stock, paiement), remplacer cette section par les blocs WooCommerce.

## Crédits

Photos : [Pexels](https://www.pexels.com) (licence Pexels). Polices : Italiana et DM Sans (SIL Open Font License). Icônes : [Lucide](https://lucide.dev) (ISC).

Licence du thème : GPL v2 ou ultérieure.
