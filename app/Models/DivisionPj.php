<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DivisionPj extends Model
{
    protected $table = 'division_pjs';
    protected $fillable = ['name'];

    public function categories()
    {
        return $this->hasMany(Category::class, 'division_pj_id');
    }
}
