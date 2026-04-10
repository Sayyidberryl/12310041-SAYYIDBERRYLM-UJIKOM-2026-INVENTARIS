<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = [
        'name',
        'description',
        'date_borrowed',
        'date_returned',
        'edited_by'
    ];

    public function items()
    {
        return $this->belongsToMany(Item::class, 'lending_details')
            ->withPivot('total')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}