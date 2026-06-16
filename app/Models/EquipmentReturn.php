<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EquipmentReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'loan_id',
        'tanggal_kembali_aktual',
        'foto_bukti',
        'catatan_kondisi',
        'status_verifikasi'
    ];

    /**
     * Get the loan associated with this return record.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    protected function casts(): array
    {
        return [
            'tanggal_kembali_aktual' => 'datetime',
        ];
    }
}
