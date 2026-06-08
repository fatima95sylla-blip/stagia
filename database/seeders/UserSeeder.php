<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Encadreur;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'nom_complet' => 'Admin STAGIA',
            'email' => 'admin@stagia.gn',
            'password' => Hash::make('Admin@123'),
            'telephone' => '+224 611 11 11 11',
            'role' => 'admin',
            'adresse' => 'Conakry, Guinee',
            'bio' => 'Administrateur de la plateforme STAGIA',
            'profil_complete' => true,
        ]);

        // Etudiants
        $etudiants = [
            [
                'nom_complet' => 'Fatima-Khadija SYLLA',
                'email' => 'fatima95sylla@gmail.com',
                'password' => Hash::make('Fatima@123'),
                'telephone' => '+224626600095',
                'role' => 'etudiant',
                'adresse' => 'Petit Simbaya',
                'bio' => 'Etudiante a la recherche d\'un stage',
            ],
            [
                'nom_complet' => 'Fatou Camara',
                'email' => 'fatou@etudiant.gn',
                'password' => Hash::make('Fatou@123'),
                'telephone' => '+224 622 22 22 22',
                'role' => 'etudiant',
                'adresse' => 'Dixinn, Conakry',
                'bio' => 'Passionnee par la data science',
            ],
            [
                'nom_complet' => 'Amadou Diallo',
                'email' => 'amadou@etudiant.gn',
                'password' => Hash::make('Amadou@123'),
                'telephone' => '+224 633 33 33 33',
                'role' => 'etudiant',
                'adresse' => 'Kaloum, Conakry',
                'bio' => 'Ingenieur en devenir',
            ],
            [
                'nom_complet' => 'Mariam Sylla',
                'email' => 'mariam@etudiant.gn',
                'password' => Hash::make('Mariam@123'),
                'telephone' => '+224 677 77 77 77',
                'role' => 'etudiant',
                'adresse' => 'Ratoma, Conakry',
                'bio' => 'Developpeuse full stack',
            ],
        ];

        foreach ($etudiants as $i => $e) {
            $user = User::create(array_merge($e, ['profil_complete' => true, 'statut' => $i === 0 ? 'actif' : 'actif']));
            Etudiant::create([
                'user_id' => $user->id,
                'matricule' => 'UGANC2025' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'university_id' => [1, 1, 1, 2][$i],
                'filiere_id' => [1, 4, 6, 1][$i],
                'niveau' => ['Licence 3', 'Master 1', 'Licence 3', 'Licence 3'][$i],
                'date_naissance' => ['2000-05-15', '1999-03-20', '2001-08-10', '2000-12-01'][$i],
                'sexe' => ['F', 'F', 'M', 'F'][$i],
                'competences' => json_encode(['PHP', 'Laravel', 'JavaScript', 'Python']),
            ]);
        }

        // Encadreurs
        $encadreurs = [
            ['nom_complet' => 'Dr. Kaba Conde', 'email' => 'kaba@uganc.edu.gn', 'telephone' => '+224 644 44 44 44', 'titre' => 'Professeur', 'specialite' => 'Data Science'],
            ['nom_complet' => 'Dr. Fanta Keita', 'email' => 'fanta@uganc.edu.gn', 'telephone' => '+224 655 55 55 55', 'titre' => 'Docteur', 'specialite' => 'Genie Logiciel'],
        ];

        foreach ($encadreurs as $i => $enc) {
            $user = User::create([
                'nom_complet' => $enc['nom_complet'],
                'email' => $enc['email'],
                'password' => Hash::make('Encadreur@123'),
                'telephone' => $enc['telephone'],
                'role' => 'encadreur',
                'profil_complete' => true,
            ]);
            Encadreur::create([
                'user_id' => $user->id,
                'titre' => $enc['titre'],
                'specialite' => $enc['specialite'],
                'university_id' => 1,
            ]);
        }
    }
}