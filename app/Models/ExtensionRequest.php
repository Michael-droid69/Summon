<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtensionRequest extends Model
{
// Fixed days the user can choose from — never change this array
public const ALLOWED_DAYS = [3, 7, 14];

protected $casts = [
    'requested_days' => 'integer',
];
protected $fillable = [
    'borrow_id',
    'requested_days',
    'reason',
    'status',
    'admin_note',
];

// Extension request belongs to a borrow
public function borrow()
{
    return $this->belongsTo(Borrow::class);
}}
