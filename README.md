# Lens Judge - Projet Laravel

## Description

Lens Judge est une plateforme de gestion de compétitions en ligne. Ce projet Laravel permet de gérer des utilisateurs, des compétitions, des soumissions, des classements et des équipes.

## Prérequis

- PHP >= 8.0
- Composer
- Node.js et NPM
- Laravel 10.x

## Installation

### Cloner le projet

Clonez ce repository sur votre machine locale en utilisant Git :

```bash
git clone https://gitlab.univ-artois.fr/clement_goustiaux/sae-s3-p2
cd portfolio-lens-judge
```

### Installation des dépendances

Installez les dépendances PHP via Composer :

```bash
composer install
```

Installez les dépendances front-end via NPM :

```bash
npm install
```

### Configuration de l'environnement

Copiez le fichier `.env.example` en `.env` :

```bash
cp .env.example .env
```

### Génération de la clé de l'application

Générez la clé d'application Laravel :

```bash
php artisan key:generate
```

### Configuration de la base de données

Ouvrez le fichier `.env` et configurez les paramètres de la base de données (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) en fonction de votre environnement.

### Migrations et Seeders

Exécutez les migrations pour créer les tables nécessaires dans la base de données :

```bash
php artisan migrate:fresh --seed
```

Vous pourrez vous connecter avec ces 3 comptes de test (ou en créer si vous le souhaitez, mais vous n'aurez pas els droits respectifs) :

- **rayane.god@example.com** : `admin`
- **rayane.dob@example.com** : `coach`
- **rayane.lol@example.com** : `contestant`
Mot de passe commun : "password"

De plus, 10 utilisateurs supplémentaires avec des rôles aléatoires seront créés.

### Dossier Exemples

Pour tester la soumission des programmes, vous devez ajouter le dossier **Exemples** disponible sur Moodle dans le dossier `public` de votre projet Laravel. Placez-y les fichiers nécessaires pour les tests.

### Lancer le serveur

Lancez le serveur de développement Laravel :

```bash
php artisan serve
```

Accédez à l'application en ouvrant votre navigateur à l'adresse `http://127.0.0.1:8000`.

## Fonctionnalités

- Gestion des utilisateurs avec différents rôles (`admin`, `coach`, `contestant`)
- Soumissions de programmes avec classement
- Pages d'accueil et de contact
- Gestion des compétitions et des équipes
- Fil de discussion pour les utilisateurs

## Commandes de développement

Pensez à compiler les assets front-end :

- **Compiler les assets front-end** : `npm run dev`

## Auteurs

- **Rayane** : [Portfolio](https://gitlab.univ-artois.fr/romain_hannoir/portfolio-lens-judge)
- **Théo** : [Portfolio](https://gitlab.univ-artois.fr/theo_delaude/portfolio)
- **Romain** : [Portfolio](https://gitlab.univ-artois.fr/romain_hannoir/portfolio-lens-judge)
- **Clément** : [Portfolio à ajouter]

# Informations supplémentaires

Nous avons utilisé l'IA pour augmenter notre productivité et corriger certaines erreurs, notamment sur GitLab et d'autres commandes.

# MCD

```plantuml
hide empty members

scale 1000 width
scale 700 height

@startuml
class "Challenge" {
+ id : Integer
--
+ name : String
+ difficulty_level : String
+ description : Text
+ statement : String
}

class Competition {
+ id : Integer
--
+ name : String
+ registration_start_date : Date
+ registration_end_date : Date
+ competition_date : Date
+ description : Text
+ visual : String
+ report : String
}

class DiscussionThread {
+ id : Integer
--
+ title : String
+ creation_date : Date
}

class User {
+ id : Integer
--
+ name : String
+ email : String
+ password : String
}

class Team {
+ id : Integer
--
+ name : String
+ creation_date : Date
+ description : Text
+ visual : String
}

class Test {
+ id : Integer
--
+ name : String
+ input_link : String
+ output_link : String
}

class Submission {
+ id : Integer
--
+ name : String
+ description : Text
+ date : Date
+ solution : String
+ is_correct: boolean
}

Entity Score{
    + value: integer
}

Entity Message{ 
    + content: Text
    + date: Date
}

Competition "1" <-- "0..*" Challenge : "proposes"
Competition "1" <-- "0..*" DiscussionThread : "includes"
Competition "1" <-- "0..*" Team : "registers"
Challenge "1" <-- "0..*" Test : "verifies"
Challenge "1" <-- "0..*" Submission : "receives"
Team "1" <-- "0..*" Submission : "submits"
Team "0..*" <-- "1" User : "has members"
Team  -- Score
Challenge  -- Score
User -- Message
Message -- DiscussionThread
@enduml
```

# MLD

```plantuml

@startuml
class "Challenge" {
+ id : Integer <PK>
--
+ name : String
+ difficulty_level : String
+ description : Text
+ statement : String
+ id_competition : integer <FK>
  }

class Competition {
+ id : Integer <PK>
--
+ name : String
+ registration_start_date : Date
+ registration_end_date : Date
+ competition_date : Date
+ description : Text
+ visual : String
+ report : String
  }

class DiscussionThread {
+ id : Integer <PK>
--
+ title : String
+ creation_date : Date
+ id_competition : integer <FK>
  }

class User {
+ id : Integer <PK>
--
+ name : String
+ email : String
+ password : String
+ id_team : integer <FK>
  }

class Team {
+ id : Integer <PK>
--
+ name : String
+ creation_date : Date
+ description : Text
+ visual : String
+ id_competition : integer <FK>
+ id_coach : integer <FK>
  }

class Test {
+ id : Integer <PK>
--
+ name : String
+ input_link : String
+ output_link : String
+ id_challenge : integer <FK>
  }

class Submission {
+ id : Integer <PK>
--
+ name : String
+ description : Text
+ date : Date
+ solution : String
+ is_correct: boolean
+ id_test : integer <FK>
+ id_team : integer <FK>
  }

class Score{
id_team : int <FK> <PK>
id_challenge : int <FK> <PK>
--
+ value: integer 
}

class Message{
id_user : int <FK> <PK>
id_thread : int <FK> <PK>
--
+ content: Text
+ date: Date
}

Competition "1" <-- "0..*" Challenge : "proposes"
Competition "1" <-- "0..*" DiscussionThread : "includes"
Competition "1" <-- "0..*" Team : "registers"
Challenge "1" <-- "0..*" Test : "verifies"
Challenge "1" <-- "0..*" Submission : "receives"
Team "1" <-- "0..*" Submission : "submits"
Team "0..*" <-- "1" User : "has members"
Score "1" --> "0..*" Challenge : "wrote on"
Score "1" --> "0..*" Team : "wrote"
Message "1" --> "0..*" DiscussionThread : "wrote on"
Message "1" --> "0..*" User : "wrote"
@enduml
```

# Projet

```plantuml

@startuml

!theme plain
top to bottom direction
skinparam linetype ortho

class AddColumnsToChallengesTable {
   up(): 
   down(): 
}
class AppServiceProvider {
   register(): 
   boot(): 
}
class AuthServiceProvider {
   policies: 
   boot(): 
}
class Challenge {
   fillable: 
   score(): 
   tests(): 
   competition(): 
}
class ChallengeController {
   show(competitionId, challengeId): 
}
class ChallengeFactory {
   model: 
   definition(): 
}
class ChallengePolicy {
   submitSolution(user, challenge): 
   view(user, challenge): 
}
class ChallengeSeeder {
   run(): 
}
class Competition {
   fillable: 
   challenges(): 
   teams(): 
   threads(): 
   submissions(): 
}
class CompetitionController {
   store(request): 
   edit(competition): 
   show(idCompetition): 
   create(): 
   update(request, competition): 
   destroy(competition): 
   index(request): 
}
class CompetitionFactory {
   model: 
   definition(): 
}
class CompetitionPolicy {
   viewReport(user, competition): 
   manageCompetition(user): 
   submitProgram(user, competition): 
   viewCompetition(user, competition): 
   view(user, competition): 
}
class CompetitionRepository {
   find(id): 
   all(): 
}
class CompetitionSeeder {
   run(): 
}
class ComposeSeeder {
   run(): 
}
class Controller
class CreateNewUser {
   create(input): 
}
class DashboardController {
   edit(): 
   update(request): 
   index(): 
}
class DatabaseSeeder {
   run(): 
}
class DiscussionThread {
   casts: 
   fillable: 
   messages(): 
   competition(): 
}
class DiscussionThreadController {
   index(id): 
}
class DiscussionThreadFactory {
   definition(): 
}
class DiscussionThreadSeeder {
   run(): 
}
class FortifyServiceProvider {
   register(): 
   boot(): 
}
class ICompetitionRepository {
   find(id): 
   all(): 
}
class ITeamRepository {
   getTeamById(id): 
   deleteTeam(id): 
   createTeam(data): 
   updateTeam(id, data): 
   getTeams(id): 
}
class LeaderboardSeeder {
   run(): 
}
class Message {
   timestamps: 
   keyType: 
   fillable: 
   incrementing: 
   primaryKey: 
   user(): 
   thread(): 
}
class MessageFactory {
   model: 
   definition(): 
}
class MessageSeeder {
   run(): 
}
class PasswordValidationRules {
   passwordRules(): 
}
class RankingController {
   calculateRanking(submissions): 
   index(competition): 
}
class ResetUserPassword {
   reset(user, input): 
}
class Role
class Score {
   casts: 
   fillable: 
   team(): 
   challenge(): 
}
class ScoreFactory {
   definition(): 
}
class ScoreSeeder {
   run(): 
}
class Seeder {
   container: 
   called: 
   command: 
   setContainer(container): 
   setCommand(command): 
   callOnce(class, silent, parameters): 
   callSilent(class, parameters): 
   __invoke(parameters): 
   call(class, silent, parameters): 
   resolve(class): 
   callWith(class, parameters): 
}
class Submission {
   fillable: 
   test(): 
   team(): 
   challenge(): 
}
class SubmissionController {
   store(request, competition, challenge): 
}
class SubmissionFactory {
   definition(): 
}
class SubmissionSeeder {
   run(): 
}
class Team {
   dates: 
   fillable: 
   table: 
   coach(): 
   challenges(): 
   submissions(): 
   getTotalScoreAttribute(): 
   scores(): 
   members(): 
   competition(): 
}
class TeamController {
   __construct(teamRepo): 
   teamRepo: 
   store(request): 
   edit(id): 
   show(id): 
   create(): 
   update(request, teamId): 
   destroy(teamId): 
   index(id): 
}
class TeamFactory {
   model: 
   definition(): 
}
class TeamPolicy {
   manageMembers(user, team): 
   updateVisual(user, team): 
   updateDescription(user, team): 
   view(user, team): 
}
class TeamRepository {
   getTeamById(id): 
   deleteTeam(id): 
   createTeam(data): 
   updateTeam(id, data): 
   getTeams(id): 
}
class TeamSeeder {
   run(): 
}
class Test {
   fillable: 
   challenge(): 
}
class TestController {
   store(request, challengeId): 
   create(challengeId): 
   destroy(id): 
   index(challengeId): 
}
class TestFactory {
   definition(): 
}
class TestSeeder {
   run(): 
}
class UpdateUserPassword {
   update(user, input): 
}
class UpdateUserProfileInformation {
   update(user, input): 
   updateVerifiedUser(user, input): 
}
class User {
   hidden: 
   casts: 
   fillable: 
   teams(): 
   isSpectator(): 
   messages(): 
   isCoach(): 
   isAdmin(): 
   isContestant(): 
}
class UserFactory {
   password: 
   unverified(): 
   definition(): 
}
class UserSeeder {
   run(): 
}

ChallengeController           -[#000082,plain]-^  Controller                   
ChallengeSeeder               -[#000082,plain]-^  Seeder                       
CompetitionController         -[#000082,plain]-^  Controller                   
CompetitionRepository         -[#008200,dashed]-^  ICompetitionRepository       
CompetitionSeeder             -[#000082,plain]-^  Seeder                       
ComposeSeeder                 -[#000082,plain]-^  Seeder                       
CreateNewUser                 -[#008200,dashed]-^  PasswordValidationRules      
DashboardController           -[#000082,plain]-^  Controller                   
DatabaseSeeder                -[#000082,plain]-^  Seeder                       
DiscussionThreadController    -[#000082,plain]-^  Controller                   
DiscussionThreadSeeder        -[#000082,plain]-^  Seeder                       
LeaderboardSeeder             -[#000082,plain]-^  Seeder                       
MessageSeeder                 -[#000082,plain]-^  Seeder                       
RankingController             -[#000082,plain]-^  Controller                   
ResetUserPassword             -[#008200,dashed]-^  PasswordValidationRules      
ScoreSeeder                   -[#000082,plain]-^  Seeder                       
SubmissionController          -[#000082,plain]-^  Controller                   
SubmissionSeeder              -[#000082,plain]-^  Seeder                       
TeamController                -[#000082,plain]-^  Controller                   
TeamRepository                -[#008200,dashed]-^  ITeamRepository              
TeamSeeder                    -[#000082,plain]-^  Seeder                       
TestController                -[#000082,plain]-^  Controller                   
TestSeeder                    -[#000082,plain]-^  Seeder                       
UpdateUserPassword            -[#008200,dashed]-^  PasswordValidationRules      
UserSeeder                    -[#000082,plain]-^  Seeder                       
@enduml

```
# Portfolio

Théo : https://gitlab.univ-artois.fr/theo_delaude/portfolio
Rayane : https://gitlab.univ-artois.fr/rayane_rousseau/portfolio-rayane-sae-s-3-a-01
Romain : https://gitlab.univ-artois.fr/romain_hannoir/portfolio-lens-judge
Clément : 


# Tableau des tâches

| Tâches                                                   | Prénoms                     | Fini |
|----------------------------------------------------------|-----------------------------|------| 
| Création du Gitlab                                       | Clément                     | oui  |
| Création du modèle challenge                             | Romain et Rayane            | oui  |
| Création d'un compte Utilisateur avec plus de droit      | Rayane                      | oui  |
| Création du modèle équipe                                | Romain et Rayane            | oui  |
| Création et maintenance de la BDD                        | Romain et Rayane            | oui  |
| Création modèle test                                     | Rayane et Théo              | oui  |
| Création modèle soumission                               | Clément et Théo et Rayane   | oui  |
| Création modèle page d'accueil                           | Rayane                      | oui  |
| Création modèle page contact                             | Rayane                      | oui  |
| Création de login et du register                         | Rayane                      | oui  |
| Création de la page pour gérer la liste des compétitions | Romain et Rayane            | oui  |
| Création du Style                                        | Théo                        | oui  |
| Mettre des droits d'accès avec Fortify                   | Clément                     | oui  |
| Faire le classement                                      | Rayane                      | oui  |
| Afficher et modifier le profil d'un utilisateur          | Clément                     | oui  |
| Faire les tests                                          | Rayane                      | non  |
| Diagramme de classe                                      | Romain                      | oui  |
| Le fil de discussion                                     | Romain                      | oui  |
| Correction de la BDD                                     | Romain et Clément et Rayane | oui  |
| ReadMe                                                   | Théo et Rayane                   | oui  |
| Création du Modèle de message                            | Clément                     | oui  |
