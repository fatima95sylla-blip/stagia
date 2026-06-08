# Diagramme UML - STAGIA

## Modele Entite-Relation

```mermaid
erDiagram
    USER ||--o| ETUDIANT : "a un profil"
    USER ||--o| ENTREPRISE : "a un profil"
    USER ||--o| ENCADREUR : "a un profil"
    
    UNIVERSITY ||--o{ FILIERE : "contient"
    UNIVERSITY ||--o{ ETUDIANT : "inscrit"
    UNIVERSITY ||--o{ ENCADREUR : "emploie"
    
    FILIERE ||--o{ ETUDIANT : "appartient"
    
    ENTREPRISE ||--o{ OFFRE : "publie"
    ENTREPRISE ||--o{ STAGE : "accueille"
    ENTREPRISE ||--o{ ENCADREUR : "emploie"
    
    ETUDIANT ||--o{ CANDIDATURE : "postule"
    ETUDIANT ||--o{ STAGE : "effectue"
    ETUDIANT ||--o{ CONVENTION : "signe"
    ETUDIANT ||--o{ EVALUATION : "evalue"
    
    OFFRE ||--o{ CANDIDATURE : "recoit"
    OFFRE ||--o{ STAGE : "genere"
    
    CANDIDATURE ||--o| STAGE : "devient"
    CANDIDATURE ||--o{ HISTORIQUE_CANDIDATURE : "a un historique"
    
    STAGE ||--o| CONVENTION : "a une"
    STAGE ||--o{ EVALUATION : "evalue"
    
    CONVENTION ||--o| BLOCKCHAIN_RECORD : "horodate"
    
    ENCADREUR ||--o{ STAGE : "encadre"
    
    EVALUATION ||--o{ EVALUATION_CRITERE : "contient"
    
    USER ||--o{ EVALUATION : "evalue comme"
    USER ||--o{ HISTORIQUE_CANDIDATURE : "effectue"
```

## Diagramme de Classes

```mermaid
classDiagram
    class User {
        +id: bigint
        +nom_complet: string
        +email: string
        +password: string
        +telephone: string
        +role: enum
        +avatar: string
        +adresse: string
        +bio: text
        +statut: enum
        +profil_complete: boolean
        +isAdmin() boolean
        +isEtudiant() boolean
        +isEntreprise() boolean
        +isEncadreur() boolean
    }
    
    class Etudiant {
        +id: bigint
        +user_id: bigint
        +matricule: string
        +university_id: bigint
        +filiere_id: bigint
        +niveau: enum
        +date_naissance: date
        +sexe: enum
        +cv: string
        +competences: text
    }
    
    class Entreprise {
        +id: bigint
        +user_id: bigint
        +nom: string
        +secteur: string
        +taille: string
        +description: text
        +ville: string
        +verifiee: boolean
        +getInitialsAttribute() string
    }
    
    class Offre {
        +id: bigint
        +entreprise_id: bigint
        +titre: string
        +description: text
        +lieu: string
        +type: enum
        +domaine: string
        +duree: int
        +remuneration: decimal
        +statut: enum
        +vues: int
        +getStatutBadgeAttribute() string
    }
    
    class Candidature {
        +id: bigint
        +etudiant_id: bigint
        +offre_id: bigint
        +statut: enum
        +etape_actuelle: int
        +date_entretien: datetime
        +getPipelineSteps() array
    }
    
    class Stage {
        +id: bigint
        +candidature_id: bigint
        +etudiant_id: bigint
        +entreprise_id: bigint
        +encadreur_id: bigint
        +titre: string
        +statut: enum
        +progression: int
        +getProgressionColorAttribute() string
    }
    
    class Convention {
        +id: bigint
        +stage_id: bigint
        +numero: string
        +signe_etudiant: boolean
        +signe_entreprise: boolean
        +signe_universite: boolean
        +hash_blockchain: string
        +statut: enum
        +getSignaturesProgressAttribute() int
    }
    
    class BlockchainRecord {
        +id: bigint
        +hash_sha256: string
        +hash_precedent: string
        +nonce: bigint
        +merkle_root: string
        +type: string
        +statut: enum
        +generateHash(data) string
        +generateNonce() int
    }
    
    class Evaluation {
        +id: bigint
        +stage_id: bigint
        +etudiant_id: bigint
        +evaluateur_id: bigint
        +note_finale: decimal
        +commentaire_general: text
        +getNoteSur20Attribute() float
    }
    
    class University {
        +id: bigint
        +nom: string
        +sigle: string
        +ville: string
    }
    
    class Filiere {
        +id: bigint
        +nom: string
        +code: string
        +niveau: enum
    }
    
    User "1" -- "0..1" Etudiant
    User "1" -- "0..1" Entreprise
    User "1" -- "0..1" Encadreur
    Entreprise "1" -- "*" Offre
    Offre "1" -- "*" Candidature
    Etudiant "1" -- "*" Candidature
    Candidature "1" -- "0..1" Stage
    Stage "1" -- "0..1" Convention
    Convention "1" -- "0..1" BlockchainRecord
    Stage "1" -- "*" Evaluation
    Etudiant "1" -- "*" Evaluation
    University "1" -- "*" Filiere
    University "1" -- "*" Etudiant
```

## Tables de la base de donnees

| Table | Description | Enregistrements (seed) |
|-------|-------------|----------------------|
| users | Utilisateurs (auth multi-role) | 9 |
| etudiants | Profils etudiants | 4 |
| entreprises | Profils entreprises | 5 |
| encadreurs | Profils encadreurs | 2 |
| universities | Universites | 4 |
| filieres | Filieres d'etude | 8 |
| offres | Offres de stage | 6 |
| candidatures | Candidatures | 6 |
| stages | Stages en cours | 2 |
| conventions | Conventions de stage | 1 |
| evaluations | Evaluations | 1 |
| evaluation_criteres | Criteres d'evaluation | 4 |
| evaluation_grilles | Grille de reference | 4 |
| blockchain_records | Enregistrements blockchain | 1 |
| historique_candidatures | Historique des actions | 6+ |
| notifications | Notifications systeme | 0 |
| settings | Parametres | 10 |
| documents | Fichiers joints | 0 |
| activity_log | Log d'activites | 0 |