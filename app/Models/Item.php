<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $fillable = [
        'name',
        'category',
        'description',
        'image_path',
        'status',
    ];

    // An item can have many borrow records
    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    // Get the current active borrow if any
    public function activeBorrow()
    {
        return $this->hasOne(Borrow::class)->where('status', 'active');
    }
}