<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    //
    protected $fillable = [
        'user_id',
        'category_id',
        'photo_id',
        'title',
        'body'
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function category() {
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function photo() {
        return $this->belongsTo(\App\Models\Photo::class);
    }
    
}
