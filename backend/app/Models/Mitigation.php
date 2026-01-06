<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitigation extends Model
{
    protected $fillable = [
        'type',
        'title',
        'category',
        'content',
        'video_url',
        'description',
        'thumbnail_url',
        'user_id'
    ];

    public function author()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
