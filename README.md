# Seliweb-view

Thème WordPress d'accompagnement pour l'extension [**Seliweb-WP**](https://github.com/leduigou/seliweb) (gestion d'un S.E.L. — Système d'Échange Local).

Seliweb-WP fonctionne avec n'importe quel thème ; Seliweb-view fournit l'habillage graphique d'origine (bandeau, navigation, pied de page en trois colonnes (menus ou widgets), page FAQ en accordéon).

## Prérequis

- WordPress 6.0 ou supérieur
- PHP 7.4 ou supérieur
- L'extension [Seliweb-WP](https://github.com/leduigou/seliweb) installée et activée

## Installation

1. Téléchargez le zip de la [dernière release](https://github.com/leduigou/Seliweb-view/releases/latest) (`seliweb-view-X.Y.Z.zip`).
2. Dans l'administration WordPress : **Apparence → Thèmes → Ajouter un thème → Téléverser un thème**, sélectionnez le zip téléchargé, puis **Installer**.
3. Activez le thème.
4. Personnalisez-le dans **Apparence → Personnaliser** (identité du site, couleurs, image d'entête, pied de page) — voir le manuel utilisateur de Seliweb-WP pour le détail.

## Mises à jour

Les nouvelles versions sont publiées sur ce dépôt GitHub et détectées automatiquement par WordPress (Apparence → Thèmes), comme pour un thème classique du répertoire officiel.

## Changelog

### 0.9.4
- Pied de page : trois emplacements de menu « Pied de page 1, 2, 3 », à choisir dans Apparence → Menus → Gérer les emplacements (ou Personnaliser → Menus), au même endroit que le menu principal. Une zone de widgets « Pied de page N » non vide reste prioritaire sur l'emplacement N.
- Première activation du thème : les widgets que WordPress range par défaut dans le pied de page (Rechercher, Articles et commentaires récents, Archives, Catégories, Méta) sont déplacés dans les widgets inactifs.

### 0.9.3
- Personnalisation → Couleurs : deux nouveaux réglages, « Couleur du bouton Connexion » et « Couleur du texte du bouton Connexion » (texte du bouton + liens Déconnexion/S'inscrire), pour garder le bouton visible quand une photo d'entête fait disparaître le blanc par défaut.

### 0.9.2
- Pages de texte : les listes à puces/numéros sont désormais nichées dans le retrait du texte (le reset global supprimait leur indentation native) ; marge de gauche du bloc de texte légèrement augmentée.

### 0.9.1
- Liens « S'inscrire » et « Déconnexion » de l'en-tête à la même typographie que le bouton Connexion.

### 0.9.0
- Version stable, alignée sur la sortie 1.0.0 de l'extension Seliweb-WP.
- Bandeau, navigation (avec sous-menus déroulants), pied de page en zones de widgets, page FAQ en accordéon.
- Prérequis WordPress/PHP annoncés à l'activation.
