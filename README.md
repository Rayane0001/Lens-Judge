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

@startuml
!theme plain
top to bottom direction
skinparam linetype ortho

class AppServiceProvider {
   register(): 
   boot(): 
}
class AuthServiceProvider {
   policies: 
   boot(): 
}
class BackedEnum {
   value: 
   from(value): 
   tryFrom(value): 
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
class ChallengePolicy {
   submitSolution(user, challenge): 
   view(user, challenge): 
}
class Competition {
   fillable: 
   challenges(): 
   teams(): 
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
class CompetitionPolicy {
   manage(user): 
   viewReport(user, competition): 
   viewCompetition(user, competition): 
   view(user, competition): 
}
class CompetitionRepository {
   find(id): 
   all(): 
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
class DiscussionThread {
   casts: 
   fillable: 
   messages(): 
   competition(): 
}
class DiscussionThreadController {
   index(id): 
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
class Message {
   timestamps: 
   keyType: 
   fillable: 
   incrementing: 
   primaryKey: 
   user(): 
   thread(): 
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
class StringBackedEnum {
   value: 
   from(value): 
   tryFrom(value): 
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
class Team {
   dates: 
   fillable: 
   table: 
   coach(): 
   submissions(): 
   scores(): 
   members(): 
   competition(): 
}
class TeamController {
   __construct(teamRepo): 
   __construct(): 
   teamRepo: 
   store(request): 
   edit(id): 
   show(id): 
   create(): 
   update(request, id): 
   update(request, competitionId, teamId): 
   destroy(id): 
   destroy(competitionId, teamId): 
   index(id): 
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
class Test {
   fillable: 
   challenge(): 
}
class UnitEnum {
   name: 
   cases(): 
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

BackedEnum                    -[#008200,plain]-^  UnitEnum                     
ChallengeController           -[#000082,plain]-^  Controller                   
CompetitionController         -[#000082,plain]-^  Controller                   
CompetitionRepository         -[#008200,dashed]-^  ICompetitionRepository       
CreateNewUser                 -[#008200,dashed]-^  PasswordValidationRules      
DashboardController           -[#000082,plain]-^  Controller                   
DiscussionThreadController    -[#000082,plain]-^  Controller                   
RankingController             -[#000082,plain]-^  Controller                   
ResetUserPassword             -[#008200,dashed]-^  PasswordValidationRules      
Role                          -[#008200,dashed]-^  BackedEnum                   
StringBackedEnum              -[#008200,plain]-^  BackedEnum                   
SubmissionController          -[#000082,plain]-^  Controller                   
TeamController                -[#000082,plain]-^  Controller                   
TeamRepository                -[#008200,dashed]-^  ITeamRepository              
UpdateUserPassword            -[#008200,dashed]-^  PasswordValidationRules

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
| ReadMe                                                   | Théo                        | oui  |
| Création du Modèle de message                            | Clément                     | oui  |
| Tâche                                                    | Prénom            | Fini |
|----------------------------------------------------------|-------------------|------| 
| Création du Gitlab                                       | Clément           | oui  |
| Création du modèle challenge                             | Romain            | oui  |
| Création d'un compte Utilisateur avec plus de droit      | Rayane            | oui  |
| Création du modèle équipe                                | Romain            | oui  |
| Création et maintenance de la BDD                        | Romain            | oui  |
| Création modèle test                                     | Rayane et Théo    | oui  |
| Création modèle soumission                               | Clément et Théo   | oui  |
| Création modèle page d'accueil                           | Rayane            | oui  |
| Création modèle page contact                             | Rayane            | oui  |
| Création de login et du register                         | Rayane            | oui  |
| Création de la page pour gérer la liste des compétitions | Romain            | oui  |
| Création du Style                                        | Théo              | oui  |
| Mettre des droits d'accès avec Fortify                   | Clément           | oui  |
| Faire le classement                                      | Rayane            | oui  |
| Afficher et modifier le profil d'un utilisateur          | Clément           | oui  |
| Faire les tests                                          | Rayane            | oui  |
| Diagramme de classe                                      | Romain            | oui  |
| Le fil de discussion                                     | Romain            | oui  |
| Correction de la BDD                                     | Romain et Clément | oui  |
| ReadMe                                                   | Théo et Rayane    | oui  |
| Création du Modèle de message                            | Clément           | oui  |




# Informations supplémentaires 

Nous avons utilisé l'IA pour améliorer notre vitesse de travail, et également pour nous aider à corriger certaines erreurs (notamment sur GitLab ou autres commandes)
