<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'account_number', 'balance', 'branch_id'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}