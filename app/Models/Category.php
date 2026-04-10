<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'division_pj_id'];

    public function divisionPj()
    {
        return $this->belongsTo(DivisionPj::class, 'division_pj_id');
    }
}
