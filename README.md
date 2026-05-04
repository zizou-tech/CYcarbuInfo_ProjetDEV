# CYCarbuInfo — Projet Web Prix des carburants

## Présentation générale

**CYCarbuInfo**, aussi appelé **CarbuScop**, est un projet web développé en **PHP** permettant de rechercher des **stations-service en France métropolitaine** et d’afficher les **prix des carburants disponibles**.

Le site propose plusieurs modes de recherche afin de rendre l’accès à l’information simple, progressif et adapté à différents usages :

- recherche rapide par **nom de ville** ;
- recherche progressive par **région → département → ville** ;
- recherche autour de la **position approximative de l’utilisateur** à partir de son adresse IP ;
- affichage des **stations-service proches** ;
- affichage des **prix des carburants disponibles** ;
- consultation de **statistiques d’utilisation** enregistrées dans un fichier CSV ;
- page technique montrant l’utilisation d’API externes en **JSON** et en **XML** ;
- interface bilingue **français / anglais** ;
- mémorisation de la langue et du thème grâce aux **cookies**.

Ce projet met en œuvre une architecture web simple, claire et pédagogique, fondée sur l’utilisation de PHP côté serveur, de fichiers CSV pour certaines données locales, et d’API externes pour enrichir les résultats affichés à l’utilisateur.

---

## Objectifs du projet

L’objectif principal du projet est de concevoir un site web dynamique respectant les principes fondamentaux du développement web côté serveur.

Le projet permet notamment de mettre en pratique :

- la structuration d’un site web en plusieurs pages ;
- l’utilisation de fichiers PHP réutilisables avec `include` et `require_once` ;
- la séparation entre la structure, le style, les scripts et les données ;
- la manipulation de fichiers **CSV** ;
- la récupération et le traitement de données **JSON** ;
- la récupération et le traitement de données **XML** ;
- l’appel à des **API externes** ;
- la gestion des **cookies** ;
- la création d’une interface bilingue ;
- l’utilisation de JavaScript pour améliorer l’interactivité ;
- la production de statistiques à partir des consultations ;
- la création d’une documentation technique avec **Doxygen**.

---

## Architecture générale

Le projet repose sur une architecture web classique en trois parties :

1. **Client web**
   - Navigateur de l’utilisateur ;
   - affichage HTML/CSS ;
   - interactions JavaScript ;
   - formulaire de recherche ;
   - carte cliquable ;
   - graphique statistique avec `<canvas>`.

2. **Serveur PHP**
   - traitement des requêtes ;
   - lecture des paramètres `GET` ;
   - gestion des cookies ;
   - récupération des données CSV ;
   - appel aux API externes ;
   - génération dynamique des pages HTML.

3. **Sources de données**
   - fichiers CSV locaux ;
   - API publique des prix des carburants ;
   - API de géolocalisation IP ;
   - API Studio Ghibli ;
   - données JSON et XML.

Cette organisation permet de séparer clairement les responsabilités du projet et de faciliter la maintenance du code.

---

## Fonctionnalités principales

## 1. Page d’accueil

La page d’accueil constitue le point d’entrée principal du site.

Elle permet à l’utilisateur :

- d’effectuer une recherche rapide par ville ;
- d’utiliser une recherche autour de sa position approximative ;
- de sélectionner une zone géographique grâce à une carte cliquable de la France ;
- de choisir progressivement une région, un département, puis une ville ;
- d’accéder aux principales rubriques du site.

Cette page a pour rôle de rendre la recherche intuitive, rapide et accessible.

---

## 2. Recherche par ville

La recherche par ville permet à l’utilisateur de saisir directement le nom d’une commune.

Le système effectue ensuite plusieurs traitements :

- nettoyage du texte saisi ;
- suppression ou normalisation des accents ;
- comparaison avec les villes disponibles dans le fichier CSV ;
- recherche d’une correspondance exacte ;
- recherche d’une correspondance partielle ;
- recherche approximative avec une logique de similarité.

Cette fonctionnalité permet de rendre la recherche plus tolérante aux petites erreurs de saisie.

---

## 3. Recherche par région, département et ville

Le site propose également une recherche progressive fondée sur une hiérarchie géographique :

```text
Région → Département → Ville