<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;

class UniversitySeeder extends Seeder
{
    public function run(): void
    {
        $universities = [
            [
                'nom' => 'Universite Gamal Abdel Nasser de Conakry',
                'sigle' => 'UGANC',
                'ville' => 'Conakry',
                'pays' => 'Guinee',
                'adresse' => 'Campus de Sonfonia, Conakry',
                'telephone' => '+224 304 12 34 56',
                'email' => 'contact@uganc.edu.gn',
                'site_web' => 'https://www.uganc.edu.gn',
            ],
            [
                'nom' => 'Universite Kofi Annan de Guinee',
                'sigle' => 'UNIKAG',
                'ville' => 'Conakry',
                'pays' => 'Guinee',
                'adresse' => 'Kaporo, Conakry',
                'telephone' => '+224 304 56 78 90',
                'email' => 'contact@unikag.edu.gn',
                'site_web' => 'https://www.unikag.edu.gn',
            ],
            [
                'nom' => 'Universite General Lansana Conte de Sonfonia',
                'sigle' => 'UGLC',
                'ville' => 'Conakry',
                'pays' => 'Guinee',
                'adresse' => 'Sonfonia, Conakry',
                'telephone' => '+224 304 78 90 12',
                'email' => 'contact@uglc.edu.gn',
                'site_web' => 'https://www.uglc.edu.gn',
            ],
            [
                'nom' => 'Universite Nongo Conakry',
                'sigle' => 'UNC',
                'ville' => 'Conakry',
                'pays' => 'Guinee',
                'adresse' => 'Nongo, Conakry',
                'telephone' => '+224 304 90 12 34',
                'email' => 'contact@unc.edu.gn',
                'site_web' => 'https://www.unc.edu.gn',
            ],
        ];

        foreach ($universities as $uni) {
            University::create($uni);
        }
    }
}