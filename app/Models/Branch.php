<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['name', 'city'];

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }
}