<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'member_id',
        'amount',
    ];
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
