<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanDetail extends Model
{
    use HasFactory;

    protected $table = 'loan_details';

    protected $fillable = [
        'loan_id',
        'equipment_id',
        'jumlah'
    ];

    /**
     * Get the loan associated with this detail.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Get the equipment associated with this detail.
     */
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
