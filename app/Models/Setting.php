<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'cle',
        'valeur',
        'groupe',
        'type',
        'description',
    ];

    public static function get(string $cle, $default = null)
    {
        $setting = self::where('cle', $cle)->first();
        return $setting ? $setting->valeur : $default;
    }

    public static function set(string $cle, $valeur): void
    {
        self::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
    }
}