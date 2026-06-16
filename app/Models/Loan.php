<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Loan extends Model
{
    use HasFactory;

    protected $table = 'loans';

    protected $fillable = [
        'kode_pinjam',
        'user_id',
        'tanggal_pinjam',
        'rencana_tanggal_kembali',
        'keperluan',
        'status'
    ];

    /**
     * Get the user/teacher who made the loan.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the details (items) of this loan.
     */
    public function details()
    {
        return $this->hasMany(LoanDetail::class);
    }

    /**
     * Get the return record associated with this loan.
     */
    public function equipmentReturn()
    {
        return $this->hasOne(EquipmentReturn::class, 'loan_id');
    }
}
