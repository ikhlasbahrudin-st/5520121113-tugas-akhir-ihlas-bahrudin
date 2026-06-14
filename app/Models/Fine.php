<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Loan;
class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'jumlah_denda',
        'status_bayar',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}