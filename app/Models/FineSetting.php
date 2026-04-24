<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FineSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'fine_per_day',
        'max_fine',
    ];

    /**
     * Get the default fine setting
     */
    public static function getDefault()
    {
        return self::first() ?? self::create([
            'name' => 'Konfigurasi Denda',
            'fine_per_day' => 5000,
            'max_fine' => 100000,
        ]);
    }
}
