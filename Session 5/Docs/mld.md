MLD – CashDiary

- Présentation

Le Modèle Logique de Données (MLD) de CashDiary représente les données nécessaires au fonctionnement du site.
Il contient deux tables : UTILISATEUR et CARTE.

- Structure des tables

UTILISATEUR (
    #id_utilisateur,
    nom,
    email,
    mot_de_passe
)

CARTE (
    #id_carte,
    image,
    alt,
    titre,
    description
)
- Relations

Les tables UTILISATEUR et CARTE sont indépendantes. Aucune clé étrangère (FK) n'est nécessaire entre elles.

- Conclusion

Ce MLD permet de représenter les comptes utilisateurs et les informations des cartes affichées sur la page d'accueil de CashDiary