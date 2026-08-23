<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'registration_date',
        'event_id',
        'user_id',
    ];

    public $casts = ['registration_date' => 'datetime'];

    public function event(){
        return $this->belongsTo(Event::class);
    }

    public function User(){
        return $this->belongsTo(User::class);
    }
}