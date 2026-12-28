# Affinités – Site de rencontres

## Présentation du projet

Affinités est une application web développée dans le cadre du cours de Programmation Web (L3 MIAGE).

Elle permet aux utilisateurs de découvrir des profils, de consulter leurs informations et d'exprimer leur intérêt en envoyant des cœurs. Lorsque deux utilisateurs s'envoient mutuellement un cœur, un match est créé.

## Fonctionnalités

- Gestion des profils : création, consultation et modification des profils.
- Recherche de profils selon la ville et le pseudo.
- Connexion de démonstration : sélection d'un profil pour simuler une connexion.
- Envoi et retrait de cœurs.
- Gestion des matchs : identification des intérêts réciproques.
- Découverte de profils selon différents critères, notamment la ville et l'âge.
- Statistiques : nombre de profils actifs, nombre de cœurs et profils les plus appréciés.

## Technologies utilisées

- PHP 8.3
- Symfony 6.4
- Doctrine ORM
- MySQL
- Twig
- HTML et CSS
- Docker et Docker Compose
- Git et GitHub

## Prérequis

Avant de lancer le projet, installer :

- Docker Desktop
- Git

## Installation et lancement

### 1. Récupérer le projet

```bash
git clone https://github.com/biaoumarsouk/Projet_Symfony.git
cd Projet_Symfony
```

### 2. Démarrer les conteneurs Docker

Depuis le dossier contenant le fichier `docker-compose.yml` :

```bash
docker compose up -d --build
```

### 3. Installer les dépendances

```bash
docker exec -it symfony_app composer install
```

### 4. Configurer la base de données

Vérifier la configuration de la connexion à MySQL dans le fichier `.env.local` de l'application Symfony, notamment le nom de la base de données, l'hôte et les identifiants.

Le fichier `.env.local` doit être créé et configuré localement. Il ne doit pas être publié sur GitHub.

### 5. Exécuter les migrations

```bash
docker exec -it symfony_app php bin/console doctrine:migrations:migrate
```

### 6. Charger les profils de démonstration

```bash
docker exec -it symfony_app php bin/console app:charger-profils
```

Cette commande charge les profils de démonstration. Si elle a déjà été exécutée, vérifier que la commande évite les doublons avant de la relancer.

## Accéder à l'application

Une fois les conteneurs démarrés, ouvrir l'adresse suivante dans un navigateur :

http://localhost:8000

## Structure du projet

```text
Projet_Symfony/
├── apptuteur/
│   ├── src/
│   │   ├── Controller/
│   │   ├── Entity/
│   │   └── Repository/
│   ├── templates/
│   ├── migrations/
│   ├── public/
│   ├── config/
│   └── composer.json
├── docker-compose.yml
├── Dockerfile
├── nginx.conf
└── README.md
```

## Auteurs

Samira SOUMAHORO && Marsouk BIAOU  
Licence 3 MIAGE – Université de Rennes

Projet réalisé dans le cadre de l'enseignement de Programmation Web.

## Dépôt GitHub

https://github.com/biaoumarsouk/Projet_Symfony
