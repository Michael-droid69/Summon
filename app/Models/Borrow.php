<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date'    => 'datetime',
        'returned_at' => 'datetime',
    ];

    // Borrow belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Borrow belongs to an item
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    // Borrow can have many extension requests
    public function extensionRequests()
    {
        return $this->hasMany(ExtensionRequest::class);
    }
}