<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WaLog extends Model
{
    use HasFactory;

    protected $table = 'wa_logs';

    protected $fillable = [
        'nomor_wa',
        'pesan',
        'status',
        'error_message',
        'request_id',
        'process_status',
    ];
}
