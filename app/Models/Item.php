<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'category_id', 'quantity', 'condition'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public funvtion categoryDetails()
    {
        return $this->be
    }

}
