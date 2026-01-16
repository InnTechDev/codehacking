<?php

namespace App\Models;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\String\Slugger\SluggerInterface;

class Post extends Model
{
    use Sluggable;


    protected $fillable = [
        'user_id',
        'category_id',
        'photo_id',
        'title',
        'body'
    ];

    public function __toString() {
        return $this->title;
    }

    public function sluggable (): Array
    {
        return [
            'slug' => [
                'source' => 'title',
                'separator' => '-',
                'onUpdate' => true,
                'unique' => true,
                'firstUniqueSuffix' => 1
            ]
        ];

    }

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function category() {
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function photo() {
        return $this->belongsTo(\App\Models\Photo::class);
    }

    public function comments()  {
        return $this->hasMany(\App\Models\Comment::class);
    }
    
}
