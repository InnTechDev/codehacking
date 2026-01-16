<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentReply extends Model
{
    protected $fillable = [
        'comment_id',
        'is_active',
        'email',
        'author',
        'body',
        'photo'
    ];

    public function comment()   {
        return $this->belongsTo(\App\Models\Comment::class);
    }
}
