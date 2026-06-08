<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['cle' => 'app_name', 'valeur' => 'STAGIA', 'groupe' => 'general', 'type' => 'string', 'description' => 'Nom de l\'application'],
            ['cle' => 'app_logo', 'valeur' => '/images/logo.png', 'groupe' => 'general', 'type' => 'string', 'description' => 'Logo de l\'application'],
            ['cle' => 'contact_email', 'valeur' => 'contact@stagia.gn', 'groupe' => 'general', 'type' => 'string', 'description' => 'Email de contact'],
            ['cle' => 'contact_phone', 'valeur' => '+224 600 00 00 00', 'groupe' => 'general', 'type' => 'string', 'description' => 'Telephone de contact'],
            ['cle' => 'max_file_size', 'valeur' => '10240', 'groupe' => 'uploads', 'type' => 'integer', 'description' => 'Taille max des fichiers (Ko)'],
            ['cle' => 'allowed_extensions', 'valeur' => 'pdf,doc,docx,jpg,png', 'groupe' => 'uploads', 'type' => 'string', 'description' => 'Extensions autorisees'],
            ['cle' => 'session_timeout', 'valeur' => '120', 'groupe' => 'security', 'type' => 'integer', 'description' => 'Timeout session (minutes)'],
            ['cle' => 'blockchain_enabled', 'valeur' => 'true', 'groupe' => 'blockchain', 'type' => 'boolean', 'description' => 'Activer la blockchain'],
            ['cle' => 'smtp_host', 'valeur' => 'sandbox.smtp.mailtrap.io', 'groupe' => 'email', 'type' => 'string', 'description' => 'Serveur SMTP'],
            ['cle' => 'maintenance_mode', 'valeur' => 'false', 'groupe' => 'general', 'type' => 'boolean', 'description' => 'Mode maintenance'],
        ];

        foreach ($settings as $s) {
            Setting::create($s);
        }
    }
}