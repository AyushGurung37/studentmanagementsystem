<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'class_id'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Accessor to combine title and message as content
    public function getContentAttribute()
    {
        return $this->title . ' - ' . $this->message;
    }

    // Accessor for sent_at (using created_at)
    public function getSentAtAttribute()
    {
        return $this->created_at;
    }

    // Relationship with SchoolClass
    public function schoolClass()
    {
        return $this->belongsTo(\App\Models\SchoolClass::class, 'class_id');
    }
}