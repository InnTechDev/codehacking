<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    //
    protected $fillable = [
        'post_id',
        'is_active',
        'author',
        'body',
        'email',
        'photo'
    ];


    public function replies() {
        return $this->hasMany(\App\Models\CommentReply::class);
    }
}
