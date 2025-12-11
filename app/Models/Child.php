<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'umur',
        'jenis_kelamin',
        'tinggi_badan',
        'tanggal_ukur',
        'status',
    ];

    protected $casts = [
        'tanggal_ukur' => 'date',
        'tinggi_badan' => 'decimal:2',
    ];


    public function getColorStatusAttribute()
    {
        return match ($this->status_stunting) {
            'Normal' => 'success',
            'Stunting' => 'warning',
            'Stunting Berat' => 'danger',
            default => 'gray'
        };
    }

    private function findClosestAge($age, $availableAges)
    {
        $closest = null;
        foreach ($availableAges as $availableAge) {
            if ($closest === null || abs($age - $availableAge) < abs($age - $closest)) {
                $closest = $availableAge;
            }
        }
        return $closest;
    }
}
