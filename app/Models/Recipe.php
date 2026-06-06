<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    public function chef()
    {
        return $this->belongsTo(Chef::class, 'chef_id');
    }
}
