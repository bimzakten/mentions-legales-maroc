# Mentions légales Maroc pour factures

Extension WordPress qui affiche les mentions légales marocaines (raison sociale, ICE, IF, RC, patente, TVA) sur vos factures : un shortcode, plus l'affichage automatique dans WooCommerce.

Version 1.0.0. Licence GPL v2 ou ultérieure. PHP 7.4 minimum, WordPress 6.0 minimum.

## Ce que fait l'extension

- Page de réglages « Réglages > Mentions légales Maroc » : raison sociale, ICE, IF, RC, patente, numéro de TVA, adresse, ville, téléphone, email.
- Shortcode `[mentions_legales]` : affiche le bloc dans une page, un article ou un modèle d'email. Attributs : `titre`, `sans_titre`, `ice_client`, `classe`.
- WooCommerce (facultatif) : le bloc s'ajoute dans les emails de commande et sur la page de confirmation. Un champ facultatif « ICE du client » est enregistré avec la commande et affiché dans le bloc. Les deux options se désactivent dans les réglages.
- Sans WooCommerce, l'extension fonctionne normalement, sans erreur.
- Aucun appel réseau externe, aucune télémétrie, aucune fonction payante.

## Installation

1. Copiez le dossier `mentions-legales-maroc` dans `wp-content/plugins/`, ou téléversez le fichier ZIP depuis « Extensions > Ajouter une extension ».
2. Activez l'extension.
3. Renseignez vos informations dans « Réglages > Mentions légales Maroc ».
4. Placez `[mentions_legales]` là où le bloc doit apparaître.

## Base légale (Maroc)

- **CGI, article 145-III** : mentions obligatoires sur les factures.
- **CGI, article 145-III-4°** : ICE du client sur la facture (rédaction issue de l'article 8 de la loi de finances n° 68-17 pour 2018, applicable aux opérations des exercices ouverts à compter du 1er janvier 2019).
- **CGI, article 145-VIII** : ICE du vendeur sur les factures et les déclarations fiscales (ajouté par l'article 8 de la loi de finances n° 70-15 pour 2016 ; date d'effet au 1er juillet 2016 fixée par la note circulaire de la DGI du 14 janvier 2016).
- **CGI, article 198 ter** : amende de 100 dirhams par omission ou inexactitude sur la mention de l'ICE (article 145-VIII).
- **CGI, article 99-A** : taux normal de la TVA à 20 %.
- **Code de commerce (loi n° 15-95), article 49** : numéro et lieu d'immatriculation au registre du commerce sur les factures.

L'extension affiche ces informations, elle ne calcule pas la TVA et ne remplace pas un conseil fiscal.

## Structure

```
mentions-legales-maroc.php            Fichier principal, en-tête, chargement des classes
includes/class-mlm-settings.php       Réglages, option unique, assainissement, page d'administration
includes/class-mlm-renderer.php       Construction du bloc et shortcode [mentions_legales]
includes/class-mlm-woocommerce.php    Emails, page de confirmation, champ ICE du client
uninstall.php                         Nettoyage de l'option à la désinstallation
readme.txt                            Readme au format wordpress.org
languages/                            Fichier .pot pour les traductions
```

## Journal des versions

### 1.0.0
Première version publique.
