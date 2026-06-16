<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = [
        'nama',
        'kode',
        'kategori',
        'stok_total',
        'stok_tersedia',
        'kondisi',
        'gambar',
        'deskripsi'
    ];

    /**
     * Get details associated with this equipment.
     */
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class, 'equipment_id');
    }
}
