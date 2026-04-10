<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'total',
        'repair_total',
        'available_total',
        'lending_total'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_details', 'item_id', 'categories_id');
    }

    public function lendings()
    {
        return $this->belongsToMany(Lending::class, 'lending_details')
            ->withPivot('total')
            ->withTimestamps();
    }

    
}