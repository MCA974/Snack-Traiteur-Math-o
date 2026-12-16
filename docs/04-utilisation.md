# Besoins : application de commande pour « Le P'tit Payet »

**Documents sources :** [Compte rendu de réunion](02-compte-rendu.md) et [Analyse des utilisateurs](03-utilisateurs.md)  
**Statut :** les priorités MoSCoW sont des propositions à valider avec M. Payet.

## Sommaire

1. [Diagramme de cas d'utilisation](#1-diagramme-de-cas-dutilisation)
2. [Des cas d'utilisation aux user stories](#2-des-cas-dutilisation-aux-user-stories)
3. [Critères d'acceptation](#3-critères-dacceptation)
4. [Backlog](#4-backlog)
5. [Story map](#5-story-map)
6. [Règles de gestion](#6-règles-de-gestion)
7. [Points à confirmer avec M. Payet](#7-points-à-confirmer-avec-m-payet)
 
## 1. Diagramme de cas d'utilisation

Le diagramme présente les fonctionnalités accessibles aux deux acteurs du système.

> **Légende UML**
>
> - `include` : étape obligatoire nécessaire à la réalisation du cas d'utilisation.
> - `extend` : étape optionnelle qui complète un cas d'utilisation.
> - Le cadre représente les limites de l'application ; les acteurs restent à l'extérieur.

![Diagramme de cas d’utilisation de l’application de commande](04-diagramme-cas-utilisation.png)

*Version texte alternative, si l’image ne s’affiche pas :*
 
```text
              +- Application de commande du p'tit Payet --------------------------------------------------------------+
              |                                                                                                       |
        +-----+- ( Consulter la carte du jour )   - - «include» - - > ( Accéder à l'application (QR code ou lien) )   |
        |     |              ^                                                                                        |
        |     |              : «extend»                                                                               |
        |     |  ( Consulter la fiche d'un plat )                                                                     |
 O      |     |                                                                                                       |
/|\-----+-----+- ( Consulter les créneaux de commande )                                                               |
/ \     +-----+- ( Composer son panier )                                                                              |
Client  +-----+- ( Passer sa commande )           - - «include» - - > ( Saisir nom, prénom et téléphone )             |
              |                                                                                                       |
        +-----+- ( Gérer les fiches repas )       - - «include» - - .                                                 |
        +-----+- ( Choisir la carte du jour )     - - «include» - - :                                                 |
 O      +-----+- ( Bloquer un plat en rupture )   - - «include» - - :                                                 |
/|\-----+-----+- ( Consulter les commandes )      - - «include» - - +--> ( Se connecter )                             |
/ \     +-----+- ( Valider une commande )         - - «include» - - :                                                 |
M. Payet+-----+- ( Refuser une commande )         - - «include» - - :                                                 |
        +-----+- ( Obtenir le QR code )           - - «include» - - '                                                 |
              |                                                                                                       |
              +-------------------------------------------------------------------------------------------------------+
```
 
*Le sens des flèches est indiqué dans le cadre du diagramme. L’image `04-diagramme-cas-utilisation.png` doit rester dans le même dossier que ce document.*
 
## 2. Des cas d'utilisation aux user stories

### Acteur : client

| Cas d'utilisation | User stories |
|:---|:---|
| Accéder à l'application (QR code ou lien) | **US1** En tant que client, je veux scanner le QR code ou cliquer sur le lien afin d'accéder à la carte du jour sans rien installer |
| Consulter la carte du jour | **US2** En tant que client, je veux voir la carte du jour avec les photos afin de choisir mon repas |
| Consulter la fiche d'un plat | **US3** En tant que client, je veux voir les allergènes, le prix et la description d'un plat afin de commander en sécurité |
| Consulter les créneaux de commande | **US4** En tant que client, je veux connaître les créneaux de commande (9h-11h et 16h-19h) afin de ne pas commander hors horaires |
| Composer son panier | **US5** En tant que client, je veux ajouter des plats à mon panier et voir le total afin de préparer ma commande |
| | **US6** En tant que client, je veux voir qu'un plat n'est plus disponible afin de ne pas commander un plat épuisé |
| Passer sa commande | **US7** En tant que client, je veux laisser mon nom, mon prénom et mon téléphone afin que M. Payet sache qui vient |
| | **US8** En tant que client, je veux passer ma commande afin qu'elle soit enregistrée et ne soit pas oubliée |
| | **US18** En tant que client, je veux voir si ma commande est validée afin d'être sûr qu'elle est prise en compte |
 
### Acteur : M. Payet

| Cas d'utilisation | User stories |
|:---|:---|
| Se connecter | **US9** En tant que M. Payet, je veux me connecter afin que seul moi puisse accéder à la gestion |
| Consulter les commandes | **US10** En tant que M. Payet, je veux voir les commandes sur mon téléphone afin de ne plus répondre aux appels |
| | **US16** En tant que M. Payet, je veux être alerté d'une nouvelle commande afin de ne pas la manquer pendant le service |
| | **US17** En tant que M. Payet, je veux retrouver les commandes des jours précédents afin de suivre mon activité |
| Valider une commande | **US11** En tant que M. Payet, je veux valider moi-même une commande afin de confirmer que je peux la préparer |
| Refuser une commande | **US12** En tant que M. Payet, je veux refuser une commande afin de prévenir le client quand je ne peux pas la préparer |
| Gérer les fiches repas | **US13** En tant que M. Payet, je veux créer et modifier mes fiches repas (photo, allergènes, prix, description) afin de présenter mes plats |
| Choisir la carte du jour | **US14** En tant que M. Payet, je veux choisir les plats de la carte du jour afin que la carte change chaque jour |
| Bloquer un plat en rupture | **US15** En tant que M. Payet, je veux bloquer un plat quand il n'y en a plus afin que personne ne le commande |
| Obtenir le QR code | **US19** En tant que M. Payet, je veux obtenir le QR code et le lien de l'application afin de les publier sur Instagram |
 
## 3. Critères d'acceptation

Format Given / When / Then : une situation, une action, un résultat vérifiable. Ces critères deviendront le cahier de recette et les tests. Les critères des stories US12, US16, US17, US18 et US19 seront écrits quand elles entreront dans le périmètre.
 
**US1 : accéder à l'application**
 
```text
Étant donné le QR code publié sur le compte Instagram du snack
Quand le client le scanne avec son téléphone
Alors la carte du jour s'ouvre dans le navigateur, sans rien installer
```
 
```text
Étant donné un lien cliquable dans la bio du compte Instagram
Quand le client clique dessus
Alors la même carte du jour s'ouvre
```
 
**US2 : voir la carte du jour**
 
```text
Étant donné que M. Payet a choisi trois plats pour aujourd'hui
Quand le client ouvre la carte du jour
Alors la carte affiche ces trois plats, chacun avec sa photo et son nom
```
 
```text
Étant donné qu'un plat n'a pas été choisi pour aujourd'hui
Quand le client consulte la carte
Alors ce plat n'apparaît pas
```
 
**US3 : voir la fiche d'un plat**
 
```text
Étant donné un plat de la carte du jour
Quand le client ouvre sa fiche
Alors il voit les allergènes, le prix et la description du plat
```
 
**US4 : créneaux de commande**
 
```text
Étant donné la page de commande
Quand le client la consulte
Alors les créneaux sont affichés : 9 h à 11 h et 16 h à 19 h
```
 
```text
Étant donné qu'il est 14 h
Quand le client tente de valider une commande
Alors la commande est refusée
  Et un message rappelle les créneaux : 9 h à 11 h et 16 h à 19 h
```
 
```text
Étant donné qu'il est 10 h
Quand le client valide une commande complète
Alors la commande est acceptée
```
 
**US5 : composer son panier**
 
```text
Étant donné un panier vide
Quand le client ajoute deux portions d'un plat
Alors le panier contient deux portions de ce plat
  Et le total est égal à deux fois le prix du plat
```
 
```text
Étant donné un panier contenant un plat
Quand le client retire ce plat
Alors le panier est vide et le total est à zéro
```
 
**US6 : plat indisponible**
 
```text
Étant donné qu'un plat est bloqué par M. Payet
Quand le client consulte la carte
Alors le plat est indiqué comme indisponible
  Et le client ne peut pas l'ajouter au panier
```
 
**US7 : nom, prénom et téléphone**
 
```text
Étant donné un panier contenant au moins un plat
  Et un numéro de téléphone non rempli
Quand le client valide sa commande
Alors la commande est refusée
  Et un message indique quel champ est manquant
```
 
```text
Étant donné le formulaire de validation
Quand le client le consulte
Alors une mention d'information sur l'usage de ses données est affichée
```
 
**US8 : passer sa commande**
 
```text
Étant donné un panier non vide
  Et le nom, le prénom et le téléphone renseignés
  Et une validation faite pendant un créneau de commande
Quand le client passe sa commande
Alors la commande est enregistrée
  Et un message de confirmation s'affiche au client
  Et la commande apparaît dans la liste de M. Payet
```
 
**US9 : se connecter**
 
```text
Étant donné un visiteur non connecté
Quand il ouvre la page de gestion
Alors il est renvoyé vers la page de connexion
```
 
```text
Étant donné les identifiants corrects de M. Payet
Quand il se connecte
Alors il accède à la gestion
```
 
**US10 : consulter les commandes**
 
```text
Étant donné une commande enregistrée par un client
Quand M. Payet ouvre la liste des commandes sur son téléphone
Alors il voit le nom, le prénom, le téléphone, les plats et le total de la commande
```
 
**US11 : valider une commande**
 
```text
Étant donné une commande en attente de validation
Quand M. Payet la valide
Alors son état passe à « validée » dans la liste
```
 
**US13 : gérer les fiches repas**
 
```text
Étant donné la page de gestion
Quand M. Payet crée une fiche avec une photo, les allergènes, le prix et la description
Alors la fiche apparaît dans la liste de ses plats
```
 
```text
Étant donné une fiche existante
Quand M. Payet modifie le prix
Alors le nouveau prix est affiché aux clients
```
 
**US14 : choisir la carte du jour**
 
```text
Étant donné une fiche repas existante
Quand M. Payet l'ajoute à la carte du jour
Alors le plat apparaît tout de suite sur la carte vue par les clients
```
 
**US15 : bloquer un plat en rupture**
 
```text
Étant donné un plat de la carte du jour
Quand M. Payet le marque comme épuisé
Alors le plat devient indisponible pour les clients immédiatement
```
 
## 4. Backlog

Liste ordonnée de tout ce qu'il reste à faire, tenue par le Product Owner.

| Ordre | Élément | Priorité | État |
|---:|:---|:---|:---|
| 1 | Accéder à l'application par le QR code ou un lien (US1) | Must | Prêt |
| 2 | Consulter la carte du jour avec photos (US2) | Must | Prêt |
| 3 | Consulter les allergènes, le prix et la description d'un plat (US3) | Must | Prêt |
| 4 | Composer son panier (US5) | Must | Prêt |
| 5 | Saisir nom, prénom et téléphone, puis passer la commande (US7, US8) | Must | Prêt |
| 6 | Consulter les commandes sur le téléphone de M. Payet (US10) | Must | Prêt |
| 7 | Valider une commande (US11) | Must | Prêt |
| 8 | Gérer les fiches repas et la carte du jour (US13, US14) | Must | Prêt |
| 9 | Se connecter à la gestion (US9) | Must | Prêt |
| 10 | Afficher et respecter les créneaux de commande 9h-11h et 16h-19h (US4) | Must | À détailler |
| 11 | Bloquer un plat en rupture de stock (US15, US6) | Should | Prêt |
| 12 | Refuser une commande (US12) | Should | À détailler |
| 13 | Alerter M. Payet d'une nouvelle commande (US16) | Should | Idée |
| 14 | Obtenir le QR code et le lien depuis l'application (US19) | Could | Idée |
| 15 | Afficher au client si sa commande est validée (US18) | Could | Idée |
| 16 | Historique des commandes (US17) | Could | Idée |
| 17 | Paiement en ligne | Won't | Écarté |
| 18 | Compte client avec mot de passe | Won't | Écarté |
 
**Justification des choix**

- **Must** : sans ces éléments, le client ne peut pas commander et M. Payet ne peut pas recevoir la commande, donc il n'y a pas de MVP. L'accès par QR code ou lien est l'entrée de tout le parcours.
- **Should** : le blocage des plats est important, mais le MVP tient sans : M. Payet peut retirer le plat de la carte du jour à la main. Refuser une commande n'a pas été évoqué en réunion : c'est une question à lui poser.
- **Could** : obtenir le QR code depuis l'application est utile, mais la classe peut le générer une fois pour toutes et le lui remettre.
- **Won't** : le paiement en ligne est écarté car le paiement se fait uniquement en espèces. Le compte client est écarté car le nom, le prénom et le téléphone suffisent.
 
## 5. Story map

Les activités sont en haut, les user stories en dessous, et une ligne de coupe sépare le MVP du reste.
 
### MVP
 
| Choisir son repas (client) | Commander (client) | Recevoir et traiter (M. Payet) | Gérer l'offre (M. Payet) |
|:---|:---|:---|:---|
| US1 Accéder par QR code ou lien | US5 Composer son panier | US9 Se connecter | US13 Gérer les fiches repas |
| US2 Voir la carte du jour | US7 Saisir nom, prénom, téléphone | US10 Consulter les commandes | US14 Choisir la carte du jour |
| US3 Voir allergènes, prix, description | US8 Passer sa commande | US11 Valider une commande | |
| | US4 Respecter les créneaux | | |
 
> **✂ Ligne de coupe : tout ce qui est au-dessus fait partie du MVP**
 
### Après le MVP
 
| Choisir son repas (client) | Commander (client) | Recevoir et traiter (M. Payet) | Gérer l'offre (M. Payet) |
|:---|:---|:---|:---|
| US6 Plat indisponible | US18 Voir si la commande est validée | US12 Refuser une commande | US15 Bloquer un plat en rupture |
| | | US16 Alerte nouvelle commande | US19 Obtenir le QR code |
| | | US17 Historique | |
 
## 6. Règles de gestion

| N° | Règle |
|:---|:---|
| RG1 | La carte change tous les jours : seuls les plats choisis par M. Payet pour la journée sont proposés. |
| RG2 | Chaque plat a une fiche repas complète : photo, allergènes, prix, description. |
| RG3 | Une commande exige un nom, un prénom et un numéro de téléphone. |
| RG4 | Les commandes sont possibles uniquement le matin de 9h à 11h et l'après-midi de 16h à 19h. |
| RG5 | Un plat en rupture de stock est bloqué : il ne peut plus être commandé. |
| RG6 | Une commande est validée par M. Payet lui-même. |
| RG7 | Le paiement se fait uniquement en espèces : aucun paiement en ligne. |
| RG8 | La gestion (carte, stock, commandes) est réservée à M. Payet, après connexion. |
| RG9 | Les données des clients (nom, prénom, téléphone) ne sont conservées que le temps nécessaire (RGPD), avec une mention d'information. |
| RG10 | Le client accède à l'application par le QR code publié sur Instagram ou par un lien cliquable, sans rien installer. |
 
## 7. Points à confirmer avec M. Payet

- Les créneaux 9h-11h et 16h-19h sont-ils des horaires de **commande** ou de **retrait** ?
- Les priorités MoSCoW : le blocage des plats en rupture peut-il passer en Must ?
- Veut-il pouvoir **refuser** une commande, et comment le client en est-il informé ?
- Peut-il mettre un **lien cliquable** dans la bio Instagram, en plus du QR code ?
- Combien de temps garder les commandes et les coordonnées des clients ?
 