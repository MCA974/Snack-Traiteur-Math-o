# 07 — Cahier de recette : Snack « Le p'tit Payet »

## 1. Informations générales
- **Application :** Commande de repas en ligne — Le p'tit Payet
- **Stack :** PHP 8.4 / CakePHP 5.4.5 / PostgreSQL
- **Environnement local :** `http://localhost:8765`
- **Environnement de production :** `https://<ton-url>.onrender.com`
- **Appareils testés :** PC (navigateur bureau) & Smartphone (responsive)
- **Date de recette :** 17/12/2026

---

## 2. Scénarios de test

| ID | US | Parcours | Action / Scénario | Résultat attendu | Statut | Observations |
| :--- | :--- | :--- | :--- | :--- | :---: | :--- |
| T01 | US2 | Client | Ouvrir la page d'accueil | La carte du jour s'affiche avec les plats disponibles, leurs prix et descriptions. | ⏳ | |
| T02 | US2 | Client | Vérifier l'affichage sur smartphone | L'interface est lisible et utilisable sans scroll horizontal. | ⏳ | |
| T03 | US4 | Client | Ajouter un plat au panier | Le plat apparaît dans le panier avec le bon prix et le total se met à jour. | ⏳ | |
| T04 | US7 | Client | Modifier la quantité / supprimer un plat | Le sous-total et le total général sont recalculés correctement. | ⏳ | |
| T05 | US8 | Client | Valider une commande valide (paiement espèces) | La commande est enregistrée en base PostgreSQL et un message de confirmation s'affiche. | ⏳ | |
| T06 | US8 | Client | Valider une commande avec champs invalides/vides | Les messages d'erreur CakePHP s'affichent et la commande n'est pas enregistrée. | ⏳ | |
| T07 | Auth | Sécurité | Accéder à une URL `/admin` sans être connecté | Redirection vers la page de connexion. | ⏳ | |
| T08 | Auth | Gérant | Se connecter avec de mauvais identifiants | Connexion refusée avec message d'erreur clair. | ⏳ | |
| T09 | Auth | Gérant | Se connecter avec le compte gérant valide | Accès autorisé au tableau de bord d'administration. | ⏳ | |
| T10 | Secu | Sécurité | Saisir `<script>alert('test')</script>` dans un champ texte | Le texte est affiché échappé (pas d'exécution JS). | ⏳ | |

---

## 3. Bilan
- **Total des tests :** 10
- **Validés (OK) :** ...
- **En échec (KO) :** ...
- **Conclusion :** Application prête pour démonstration / corrections restantes à effectuer.
