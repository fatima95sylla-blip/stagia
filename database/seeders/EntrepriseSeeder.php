<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Entreprise;

class EntrepriseSeeder extends Seeder
{
    public function run(): void
    {
        $entreprises = [
            [
                'nom_complet' => 'Mamadou Barry',
                'email' => 'contact@guineetech.gn',
                'password' => Hash::make('Entreprise@123'),
                'telephone' => '+224 644 44 44 44',
                'nom_entreprise' => 'Guinee Tech',
                'secteur' => 'Technologie',
                'taille' => '50-200',
                'description' => 'Startup technologique specialisee dans le developpement de solutions digitales',
                'site_web' => 'https://www.guineetech.gn',
                'ville' => 'Conakry',
                'rccm' => 'RCCM-GC-2019-A-12345',
                'nif' => 'NIF123456789',
            ],
            [
                'nom_complet' => 'Aissata Toure',
                'email' => 'contact@minieres.gn',
                'password' => Hash::make('Entreprise@123'),
                'telephone' => '+224 655 55 55 55',
                'nom_entreprise' => 'Societe Miniere de Guinee',
                'secteur' => 'Mines',
                'taille' => '500+',
                'description' => 'Societe miniere leader en Guinee, extraction de bauxite et or',
                'site_web' => 'https://www.smg.gn',
                'ville' => 'Boke',
                'rccm' => 'RCCM-GC-2015-B-67890',
                'nif' => 'NIF987654321',
            ],
            [
                'nom_complet' => 'Abdoulaye Diallo',
                'email' => 'contact@orangegn.gn',
                'password' => Hash::make('Entreprise@123'),
                'telephone' => '+224 666 66 66 66',
                'nom_entreprise' => 'Orange Guinee',
                'secteur' => 'Telecommunications',
                'taille' => '200-500',
                'description' => 'Operateur de telephonie mobile et fournisseur d\'acces internet',
                'site_web' => 'https://www.orange.gn',
                'ville' => 'Conakry',
                'rccm' => 'RCCM-GC-2008-C-11111',
                'nif' => 'NIF456789123',
            ],
            [
                'nom_complet' => 'Kadiatou Bah',
                'email' => 'contact@bng.gn',
                'password' => Hash::make('Entreprise@123'),
                'telephone' => '+224 677 77 77 77',
                'nom_entreprise' => 'Banque Nationale de Guinee',
                'secteur' => 'Finance',
                'taille' => '500+',
                'description' => 'Institution financiere publique, regulateur du systeme bancaire',
                'site_web' => 'https://www.bng.gn',
                'ville' => 'Conakry',
                'rccm' => 'RCCM-GC-2010-D-22222',
                'nif' => 'NIF789123456',
            ],
            [
                'nom_complet' => 'Sekou Camara',
                'email' => 'contact@agroguinee.gn',
                'password' => Hash::make('Entreprise@123'),
                'telephone' => '+224 688 88 88 88',
                'nom_entreprise' => 'AgroGuinee',
                'secteur' => 'Agriculture',
                'taille' => '50-200',
                'description' => 'Entreprise agro-industrielle, transformation et exportation',
                'site_web' => 'https://www.agroguinee.gn',
                'ville' => 'Kindia',
                'rccm' => 'RCCM-GC-2017-E-33333',
                'nif' => 'NIF321654987',
            ],
        ];

        foreach ($entreprises as $ent) {
            $user = User::create([
                'nom_complet' => $ent['nom_complet'],
                'email' => $ent['email'],
                'password' => $ent['password'],
                'telephone' => $ent['telephone'],
                'role' => 'entreprise',
                'profil_complete' => true,
            ]);
            Entreprise::create([
                'user_id' => $user->id,
                'nom' => $ent['nom_entreprise'],
                'secteur' => $ent['secteur'],
                'taille' => $ent['taille'],
                'description' => $ent['description'],
                'site_web' => $ent['site_web'],
                'ville' => $ent['ville'],
                'rccm' => $ent['rccm'],
                'nif' => $ent['nif'],
                'verifiee' => true,
            ]);
        }
    }
}